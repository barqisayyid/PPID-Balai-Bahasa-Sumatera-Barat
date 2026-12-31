<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BukuController extends Controller
{
    public function index()
    {
        $bukus = Buku::orderByDesc('tahun')
            ->orderByDesc('id')
            ->get();

        return view('admin.buku.index', compact('bukus'));
    }

    public function create()
    {
        $buku = new Buku([
            'tahun' => date('Y'),
            'penerbit' => 'Balai Bahasa Provinsi Sumatera Barat',
            'dikeluarkan_oleh' => 'Balai Bahasa Provinsi Sumatera Barat',
            'tampil' => true,
        ]);

        return view('admin.buku.form', compact('buku'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateBuku($request);
        $slug = Buku::buatSlugUnik($validated['judul']);

        $data = collect($validated)->except(['sampul', 'file_pdf'])->all();
        $data['slug'] = $slug;
        $data['tampil'] = $request->boolean('tampil');
        $data['dikeluarkan_oleh'] = $data['dikeluarkan_oleh'] ?: 'Balai Bahasa Provinsi Sumatera Barat';

        if ($request->hasFile('sampul')) {
            $data['sampul'] = $this->simpanSampul($request, $slug);
        }

        if ($request->hasFile('file_pdf')) {
            $data['file_pdf'] = $this->simpanPdf($request, $slug);
        }

        $buku = Buku::create($data);

        ActivityLog::catat(
            aksi: 'create',
            model: $buku,
            keterangan: "Produk buku baru ditambahkan: {$buku->judul}",
        );

        return redirect()->route('admin.buku.index')
            ->with('success', 'Buku berhasil ditambahkan ke katalog.');
    }

    public function edit(Buku $buku)
    {
        return view('admin.buku.form', compact('buku'));
    }

    public function update(Request $request, Buku $buku)
    {
        $validated = $this->validateBuku($request);

        $data = collect($validated)->except(['sampul', 'file_pdf'])->all();
        $data['tampil'] = $request->boolean('tampil');
        $data['dikeluarkan_oleh'] = $data['dikeluarkan_oleh'] ?: 'Balai Bahasa Provinsi Sumatera Barat';

        if ($buku->judul !== $validated['judul']) {
            $data['slug'] = Buku::buatSlugUnik($validated['judul'], $buku->id);
        }

        $slugForFile = $data['slug'] ?? $buku->slug;

        if ($request->hasFile('sampul')) {
            $sampulLama = $buku->sampul;
            $data['sampul'] = $this->simpanSampul($request, $slugForFile);
            $this->hapusFileJikaTidakDipakai($sampulLama, 'sampul', $buku->id);
        }

        if ($request->hasFile('file_pdf')) {
            $pdfLama = $buku->file_pdf;
            $data['file_pdf'] = $this->simpanPdf($request, $slugForFile);
            $this->hapusFileJikaTidakDipakai($pdfLama, 'file_pdf', $buku->id);
        }

        $buku->update($data);

        ActivityLog::catat(
            aksi: 'update',
            model: $buku,
            keterangan: "Produk buku diperbarui: {$buku->judul}",
        );

        return redirect()->route('admin.buku.index')
            ->with('success', 'Data buku berhasil diperbarui.');
    }

    public function destroy(Buku $buku)
    {
        $judul = $buku->judul;
        $sampul = $buku->sampul;
        $filePdf = $buku->file_pdf;
        $id = $buku->id;

        ActivityLog::catat(
            aksi: 'delete',
            model: $buku,
            keterangan: "Produk buku dihapus: {$judul}",
        );

        $buku->delete();

        $this->hapusFileJikaTidakDipakai($sampul, 'sampul', $id);
        $this->hapusFileJikaTidakDipakai($filePdf, 'file_pdf', $id);

        return redirect()->route('admin.buku.index')
            ->with('success', 'Buku berhasil dihapus dari katalog.');
    }

    public function toggle(Buku $buku)
    {
        $buku->update(['tampil' => ! $buku->tampil]);

        ActivityLog::catat(
            aksi: 'toggle_tampil',
            model: $buku,
            keterangan: ($buku->tampil ? 'Produk buku ditampilkan: ' : 'Produk buku disembunyikan: ') . $buku->judul,
        );

        return redirect()->route('admin.buku.index')->with(
            'success',
            $buku->tampil ? 'Buku kini ditampilkan di situs publik.' : 'Buku disembunyikan dari situs publik.'
        );
    }

    private function validateBuku(Request $request): array
    {
        return $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'penulis' => ['nullable', 'string', 'max:255'],
            'ilustrator' => ['nullable', 'string', 'max:255'],
            'penerbit' => ['required', 'string', 'max:255'],
            'dikeluarkan_oleh' => ['nullable', 'string', 'max:255'],
            'tahun' => ['required', 'string', 'max:10'],
            'isbn' => ['nullable', 'string', 'max:50'],
            'sinopsis' => ['nullable', 'string', 'max:5000'],
            'sampul' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg', 'max:4096'],
            'file_pdf' => ['nullable', 'file', 'mimes:pdf', 'max:30720'],
            'tautan_eksternal' => ['nullable', 'url', 'max:500'],
        ], [
            'judul.required' => 'Judul buku wajib diisi.',
            'penerbit.required' => 'Nama penerbit wajib diisi.',
            'tahun.required' => 'Tahun terbit wajib diisi.',
            'sampul.mimes' => 'Format gambar sampul harus JPG, PNG, WEBP, atau SVG.',
            'sampul.max' => 'Ukuran sampul maksimal 4 MB.',
            'file_pdf.mimes' => 'Berkas buku harus berformat PDF.',
            'file_pdf.max' => 'Ukuran berkas PDF maksimal 30 MB.',
            'tautan_eksternal.url' => 'Tautan eksternal harus berupa URL yang valid.',
        ]);
    }

    private function simpanSampul(Request $request, string $slug): string
    {
        $file = $request->file('sampul');
        $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $filename = $slug . '-' . Str::random(6) . '.' . $ext;

        return $file->storeAs('buku/sampul', $filename, 'public');
    }

    private function simpanPdf(Request $request, string $slug): string
    {
        $file = $request->file('file_pdf');
        $filename = $slug . '-' . Str::random(6) . '.pdf';

        return $file->storeAs('buku/pdf', $filename, 'public');
    }

    private function hapusFileJikaTidakDipakai(?string $path, string $kolom, int $ignoreId): void
    {
        if (! $path || Str::startsWith($path, ['http://', 'https://', '/'])) {
            return;
        }

        $masihDipakai = Buku::where($kolom, $path)
            ->where('id', '!=', $ignoreId)
            ->exists();

        if (! $masihDipakai && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}

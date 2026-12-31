<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdukBukuController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $tahun = trim((string) $request->query('tahun', ''));

        $query = Buku::tampil();

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('judul', 'like', "%{$q}%")
                    ->orWhere('penulis', 'like', "%{$q}%")
                    ->orWhere('ilustrator', 'like', "%{$q}%")
                    ->orWhere('penerbit', 'like', "%{$q}%")
                    ->orWhere('sinopsis', 'like', "%{$q}%");
            });
        }

        if ($tahun !== '') {
            $query->where('tahun', $tahun);
        }

        $bukus = $query
            ->orderByDesc('tahun')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        $daftarTahun = Buku::tampil()
            ->select('tahun')
            ->distinct()
            ->orderByDesc('tahun')
            ->pluck('tahun');

        return view('pages.produk-buku', compact('bukus', 'daftarTahun', 'q', 'tahun'));
    }

    public function show(Buku $buku)
    {
        if (! $buku->tampil && ! auth()->check()) {
            abort(404);
        }

        $buku->increment('jumlah_dibaca');
        $buku->refresh();

        $bukuLainnya = Buku::tampil()
            ->where('id', '!=', $buku->id)
            ->orderByDesc('tahun')
            ->orderByDesc('id')
            ->take(4)
            ->get();

        return view('pages.produk-buku-detail', compact('buku', 'bukuLainnya'));
    }

    public function bacaPdf(Buku $buku)
    {
        if ((! $buku->tampil && ! auth()->check()) || ! $buku->hasLocalPdf()) {
            abort(404, 'Berkas PDF buku tidak ditemukan.');
        }

        $path = Storage::disk('public')->path($buku->file_pdf);
        $downloadName = $buku->slug . '.pdf';

        return response()->file($path, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $downloadName . '"',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }
}

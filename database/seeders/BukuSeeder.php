<?php

namespace Database\Seeders;

use App\Models\Buku;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class BukuSeeder extends Seeder
{
    public function run(): void
    {
        $disk = Storage::disk('public');

        // Buat berkas PDF contoh multi-halaman agar fitur pembaca daring langsung bisa diuji
        $samplePdfPath = 'buku/pdf/contoh-buku-bbpsumbar.pdf';
        if (! $disk->exists($samplePdfPath)) {
            $disk->put($samplePdfPath, $this->generateSamplePdf());
        }

        $daftarBuku = [
            [
                'judul' => 'Jejak Langkah di Ranah Minang',
                'penulis' => 'Tim Penyusun Balai Bahasa Provinsi Sumatera Barat',
                'ilustrator' => 'Rahmad Hidayat',
                'penerbit' => 'Kementerian Pendidikan Dasar dan Menengah',
                'dikeluarkan_oleh' => 'Balai Bahasa Provinsi Sumatera Barat',
                'tahun' => '2025',
                'isbn' => '978-623-00-1401-2',
                'sinopsis' => 'Kumpulan cerita anak dwibahasa Minangkabau–Indonesia yang memperkenalkan kearifan lokal, nilai gotong royong, serta keindahan alam dan budaya Sumatera Barat kepada pembaca muda.',
                'jumlah_dibaca' => 128,
                'palette' => ['#0F2A4A', '#1E4E79', '#FBBF24'],
            ],
            [
                'judul' => 'Dendang Saluang dari Lembah Harau',
                'penulis' => 'Siti Aisyah, Hendra Putra',
                'ilustrator' => 'Fajar Pratama',
                'penerbit' => 'Kementerian Pendidikan Dasar dan Menengah',
                'dikeluarkan_oleh' => 'Balai Bahasa Provinsi Sumatera Barat',
                'tahun' => '2025',
                'isbn' => '978-623-00-1402-9',
                'sinopsis' => 'Kisah persahabatan dua anak di Lembah Harau yang belajar mengenal alat musik tradisional saluang serta menjaga kelestarian bahasa daerah di tengah kehidupan modern.',
                'jumlah_dibaca' => 94,
                'palette' => ['#1A365D', '#7C2D12', '#F59E0B'],
            ],
            [
                'judul' => 'Kamus Dwibahasa Minangkabau - Indonesia Edisi Revisi',
                'penulis' => 'Tim Leksikografi Balai Bahasa Provinsi Sumatera Barat',
                'ilustrator' => null,
                'penerbit' => 'Badan Pengembangan dan Pembinaan Bahasa',
                'dikeluarkan_oleh' => 'Balai Bahasa Provinsi Sumatera Barat',
                'tahun' => '2025',
                'isbn' => '978-623-00-1403-6',
                'sinopsis' => 'Referensi kosakata bahasa Minangkabau dan padanannya dalam bahasa Indonesia yang dilengkapi contoh penggunaan kalimat dalam percakapan sehari-hari dan tradisi lisan.',
                'jumlah_dibaca' => 315,
                'palette' => ['#0F2A4A', '#065F46', '#FBBF24'],
            ],
            [
                'judul' => 'Rahasia Resep Rendang Nenek',
                'penulis' => 'Nadia Kartika',
                'ilustrator' => 'Dina Marlina',
                'penerbit' => 'Kementerian Pendidikan Dasar dan Menengah',
                'dikeluarkan_oleh' => 'Balai Bahasa Provinsi Sumatera Barat',
                'tahun' => '2025',
                'isbn' => '978-623-00-1404-3',
                'sinopsis' => 'Cerita bergambar tentang perjalanan Maliq mengenal rempah Nusantara dan filosofi kesabaran dalam memasak rendang bersama neneknya di Padang Panjang.',
                'jumlah_dibaca' => 167,
                'palette' => ['#7F1D1D', '#B45309', '#FDE68A'],
            ],
            [
                'judul' => 'Antologi Puisi dan Pantun Pelajar Sumatera Barat',
                'penulis' => 'Pelajar Terpilih Provinsi Sumatera Barat',
                'ilustrator' => 'Rizki Ramadhan',
                'penerbit' => 'Balai Bahasa Provinsi Sumatera Barat',
                'dikeluarkan_oleh' => 'Balai Bahasa Provinsi Sumatera Barat',
                'tahun' => '2024',
                'isbn' => '978-623-00-1288-9',
                'sinopsis' => 'Himpunan karya sastra terbaik peserta Festival Tunas Bahasa Ibu dan apresiasi sastra pelajar se-Sumatera Barat yang merayakan kekayaan bahasa ibu dan bahasa Indonesia.',
                'jumlah_dibaca' => 82,
                'palette' => ['#1E3A5F', '#4C1D95', '#FBBF24'],
            ],
            [
                'judul' => 'Pedoman Praktis Pengutamaan Bahasa Negara di Ruang Publik',
                'penulis' => 'Kelompok Kepakaran dan Layanan Profesional Pembinaan Bahasa',
                'ilustrator' => null,
                'penerbit' => 'Balai Bahasa Provinsi Sumatera Barat',
                'dikeluarkan_oleh' => 'Balai Bahasa Provinsi Sumatera Barat',
                'tahun' => '2024',
                'isbn' => '978-623-00-1290-2',
                'sinopsis' => 'Buku panduan praktis bagi instansi pemerintah, lembaga pendidikan, dan pelaku usaha dalam menerapkan kaidah bahasa Indonesia yang baik dan benar pada papan nama, rambu, dan naskah dinas.',
                'jumlah_dibaca' => 241,
                'palette' => ['#0F2A4A', '#1D4ED8', '#FCD34D'],
            ],
            [
                'judul' => 'Sastra Lisan Kaba: Pewarisan Nilai Adat Basandi Syarak',
                'penulis' => 'Dr. Yuliana Sari, M.Hum.',
                'ilustrator' => null,
                'penerbit' => 'Balai Bahasa Provinsi Sumatera Barat',
                'dikeluarkan_oleh' => 'Balai Bahasa Provinsi Sumatera Barat',
                'tahun' => '2024',
                'isbn' => '978-623-00-1295-7',
                'sinopsis' => 'Kajian mendalam mengenai struktur naratif, fungsi sosial, dan upaya revitalisasi tradisi lisan Kaba sebagai warisan budaya takbenda masyarakat Minangkabau.',
                'jumlah_dibaca' => 76,
                'palette' => ['#111827', '#0F2A4A', '#C89B3C'],
            ],
            [
                'judul' => 'Petualangan di Danau Maninjau',
                'penulis' => 'Arif Budiman',
                'ilustrator' => 'Larasati Dewi',
                'penerbit' => 'Kementerian Pendidikan Dasar dan Menengah',
                'dikeluarkan_oleh' => 'Balai Bahasa Provinsi Sumatera Barat',
                'tahun' => '2023',
                'isbn' => '978-623-00-1120-2',
                'sinopsis' => 'Kisah edukatif anak yang mengajak pembaca menyusuri kelok empat puluh empat menuju Danau Maninjau sambil belajar kosakata lingkungan dan konservasi perairan.',
                'jumlah_dibaca' => 113,
                'palette' => ['#0C4A6E', '#0F766E', '#FBBF24'],
            ],
        ];

        foreach ($daftarBuku as $index => $item) {
            $slug = Buku::buatSlugUnik($item['judul']);

            if (Buku::where('slug', $slug)->exists()) {
                continue;
            }

            $coverPath = "buku/sampul/{$slug}.svg";
            $disk->put(
                $coverPath,
                $this->generateCoverSvg(
                    $item['judul'],
                    $item['penulis'] ?? 'Balai Bahasa Sumbar',
                    $item['tahun'],
                    $item['palette']
                )
            );

            Buku::create([
                'judul' => $item['judul'],
                'slug' => $slug,
                'penulis' => $item['penulis'],
                'ilustrator' => $item['ilustrator'],
                'penerbit' => $item['penerbit'],
                'dikeluarkan_oleh' => $item['dikeluarkan_oleh'],
                'tahun' => $item['tahun'],
                'isbn' => $item['isbn'],
                'sinopsis' => $item['sinopsis'],
                'sampul' => $coverPath,
                'file_pdf' => $samplePdfPath,
                'jumlah_dibaca' => $item['jumlah_dibaca'],
                'tampil' => true,
            ]);
        }
    }

    private function generateCoverSvg(string $judul, string $penulis, string $tahun, array $palette): string
    {
        [$c1, $c2, $accent] = $palette;
        $lines = explode("\n", wordwrap($judul, 18, "\n"));
        $lines = array_slice($lines, 0, 4);

        $titleSvg = '';
        $startY = 175;
        $maxLineLen = max(array_map('mb_strlen', $lines));
        $fontSize = $maxLineLen > 17 ? 21 : 25;
        foreach ($lines as $i => $line) {
            $escaped = htmlspecialchars($line, ENT_XML1 | ENT_QUOTES, 'UTF-8');
            $y = $startY + ($i * 32);
            $titleSvg .= "<text x=\"36\" y=\"{$y}\" fill=\"#FFFFFF\" font-family=\"Georgia, serif\" font-size=\"{$fontSize}\" font-weight=\"700\">{$escaped}</text>\n";
        }

        $penulisShort = mb_strlen($penulis) > 36 ? mb_substr($penulis, 0, 35) . '...' : $penulis;
        $penulisEsc = htmlspecialchars($penulisShort, ENT_XML1 | ENT_QUOTES, 'UTF-8');
        $tahunEsc = htmlspecialchars($tahun, ENT_XML1 | ENT_QUOTES, 'UTF-8');

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 360 480" width="360" height="480">
  <defs>
    <linearGradient id="bg" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0%" stop-color="{$c1}"/>
      <stop offset="100%" stop-color="{$c2}"/>
    </linearGradient>
    <pattern id="motif" width="40" height="40" patternUnits="userSpaceOnUse">
      <path d="M20 0 L40 20 L20 40 L0 20 Z" fill="none" stroke="{$accent}" stroke-width="0.9" opacity="0.16"/>
      <circle cx="20" cy="20" r="2.2" fill="{$accent}" opacity="0.22"/>
    </pattern>
  </defs>
  <rect width="360" height="480" fill="url(#bg)"/>
  <rect width="360" height="480" fill="url(#motif)"/>
  <rect x="0" y="0" width="14" height="480" fill="#000000" opacity="0.22"/>
  <rect x="24" y="24" width="312" height="432" rx="10" fill="none" stroke="{$accent}" stroke-width="1.5" opacity="0.45"/>

  <!-- Header Instansi -->
  <rect x="36" y="42" width="196" height="26" rx="13" fill="{$accent}" opacity="0.18"/>
  <text x="48" y="59" fill="{$accent}" font-family="Arial, sans-serif" font-size="10.5" font-weight="700" letter-spacing="1.2">BALAI BAHASA SUMBAR</text>
  <text x="322" y="59" text-anchor="end" fill="{$accent}" font-family="Arial, sans-serif" font-size="12" font-weight="700">{$tahunEsc}</text>

  <!-- Garis aksen -->
  <rect x="36" y="132" width="58" height="4" rx="2" fill="{$accent}"/>

  <!-- Judul Buku -->
  {$titleSvg}

  <!-- Siluet Rumah Gadang di bawah -->
  <g transform="translate(0, 320)" opacity="0.18" fill="{$accent}">
    <path d="M180 68 Q115 10 35 35 L35 160 L325 160 L325 35 Q245 10 180 68 Z"/>
    <path d="M180 42 Q135 5 65 28 L65 160 L295 160 L295 28 Q225 5 180 42 Z"/>
  </g>

  <!-- Penulis & Footer -->
  <line x1="36" y1="398" x2="324" y2="398" stroke="{$accent}" stroke-width="1" opacity="0.4"/>
  <text x="36" y="420" fill="#E2E8F0" font-family="Arial, sans-serif" font-size="11.5" font-weight="600">{$penulisEsc}</text>
  <text x="36" y="440" fill="{$accent}" font-family="Arial, sans-serif" font-size="10" letter-spacing="0.6">KEMENDIKDASMEN • BADAN BAHASA</text>
</svg>
SVG;
    }

    /**
     * Membuat file PDF 4 halaman sederhana yang valid (PDF 1.4) tanpa dependensi eksternal.
     */
    private function generateSamplePdf(): string
    {
        $pagesContent = [
            "BT /F1 20 Tf 60 720 Td (BALAI BAHASA PROVINSI SUMATERA BARAT) Tj 0 -32 Td /F1 14 Tf (Katalog Produk Penerbitan Buku Digital PPID) Tj 0 -48 Td /F1 12 Tf (Halaman 1 - Sampul Pratinjau) Tj 0 -24 Td (Dokumen ini adalah contoh buku bacaan daring.) Tj 0 -20 Td (Admin dapat mengunggah berkas PDF buku asli melalui Panel Admin.) Tj ET",
            "BT /F1 16 Tf 60 720 Td (Kata Pengantar) Tj 0 -32 Td /F1 12 Tf (Halaman 2) Tj 0 -28 Td (Balai Bahasa Provinsi Sumatera Barat berkomitmen mendukung) Tj 0 -20 Td (keterbukaan informasi publik dan literasi kebahasaan serta) Tj 0 -20 Td (kesastraan bagi seluruh masyarakat Sumatera Barat.) Tj ET",
            "BT /F1 16 Tf 60 720 Td (Bab I - Kebahasaan dan Sastra Daerah) Tj 0 -32 Td /F1 12 Tf (Halaman 3) Tj 0 -28 Td (Pelindungan dan pemasyarakatan bahasa Indonesia serta) Tj 0 -20 Td (revitalisasi bahasa daerah merupakan wujud nyata pelestarian) Tj 0 -20 Td (warisan budaya bangsa menuju generasi emas.) Tj ET",
            "BT /F1 16 Tf 60 720 Td (Penutup dan Informasi Penerbitan) Tj 0 -32 Td /F1 12 Tf (Halaman 4) Tj 0 -28 Td (Diterbitkan oleh Balai Bahasa Provinsi Sumatera Barat,) Tj 0 -20 Td (Badan Pengembangan dan Pembinaan Bahasa,) Tj 0 -20 Td (Kementerian Pendidikan Dasar dan Menengah.) Tj ET",
        ];

        $objects = [];
        $objects[1] = "<< /Type /Catalog /Pages 2 0 R >>";
        $pageRefs = [];
        $nextObj = 4; // 3 is font

        foreach ($pagesContent as $content) {
            $pageObjNum = $nextObj++;
            $contentObjNum = $nextObj++;
            $pageRefs[] = "{$pageObjNum} 0 R";
            $len = strlen($content);
            $objects[$pageObjNum] = "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 3 0 R >> >> /Contents {$contentObjNum} 0 R >>";
            $objects[$contentObjNum] = "<< /Length {$len} >>\nstream\n{$content}\nendstream";
        }

        $objects[2] = "<< /Type /Pages /Kids [" . implode(' ', $pageRefs) . "] /Count " . count($pageRefs) . " >>";
        $objects[3] = "<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>";

        ksort($objects);

        $pdf = "%PDF-1.4\n";
        $offsets = [0];

        foreach ($objects as $num => $body) {
            $offsets[$num] = strlen($pdf);
            $pdf .= "{$num} 0 obj\n{$body}\nendobj\n";
        }

        $xrefOffset = strlen($pdf);
        $count = count($objects) + 1;
        $pdf .= "xref\n0 {$count}\n0000000000 65535 f \n";
        for ($i = 1; $i < $count; $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }

        $pdf .= "trailer\n<< /Size {$count} /Root 1 0 R >>\nstartxref\n{$xrefOffset}\n%%EOF";

        return $pdf;
    }
}

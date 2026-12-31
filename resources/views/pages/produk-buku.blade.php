@extends('main.app')

@section('content')
<section id="produk-buku" class="mb-12">

    <!-- Hero Banner dengan Motif Minangkabau (identitas PPID Balai Bahasa Sumbar) -->
    <div class="w-screen relative left-1/2 -translate-x-1/2 bg-[#0F2A4A] overflow-hidden pt-16 pb-36 px-6 md:px-8 mt-[-2rem]">
        <!-- Motif Geometris Minangkabau -->
        <div class="absolute inset-0 opacity-10 pointer-events-none" aria-hidden="true">
            <svg width="100%" height="100%" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <pattern id="minang-pattern-buku" x="0" y="0" width="60" height="60" patternUnits="userSpaceOnUse">
                        <path d="M30 0 L60 30 L30 60 L0 30 Z" fill="none" stroke="#FBBF24" stroke-width="1.5"/>
                        <path d="M30 10 L50 30 L30 50 L10 30 Z" fill="none" stroke="#FBBF24" stroke-width="1"/>
                        <path d="M30 20 L40 30 L30 40 L20 30 Z" fill="#FBBF24"/>
                        <circle cx="30" cy="0" r="3" fill="#FBBF24"/>
                        <circle cx="30" cy="60" r="3" fill="#FBBF24"/>
                        <circle cx="0" cy="30" r="3" fill="#FBBF24"/>
                        <circle cx="60" cy="30" r="3" fill="#FBBF24"/>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#minang-pattern-buku)" />
            </svg>
        </div>

        <!-- Siluet Rumah Gadang -->
        <div class="absolute bottom-0 right-0 left-0 flex justify-center opacity-10 pointer-events-none translate-y-8" aria-hidden="true">
            <svg viewBox="0 0 800 150" class="w-full max-w-5xl text-amber-400" fill="currentColor" preserveAspectRatio="xMidYMax meet">
                <path d="M 400 100 Q 250 10 100 50 L 100 150 L 700 150 L 700 50 Q 550 10 400 100 Z" />
                <path d="M 400 60 Q 300 0 150 40 L 150 150 L 650 150 L 650 40 Q 500 0 400 60 Z" />
                <path d="M 400 20 Q 350 -10 250 20 L 250 150 L 550 150 L 550 20 Q 450 -10 400 20 Z" />
            </svg>
        </div>

        <div class="relative z-10 max-w-4xl mx-auto text-center">
            <!-- Breadcrumb -->
            <nav aria-label="Breadcrumb" class="flex justify-center mb-5">
                <ol class="inline-flex items-center gap-2 text-xs font-semibold text-blue-200/90">
                    <li><a href="{{ url('/') }}" class="hover:text-amber-300 transition-colors">Beranda</a></li>
                    <li aria-hidden="true" class="text-blue-300/60">/</li>
                    <li><span class="text-blue-200">Produk</span></li>
                    <li aria-hidden="true" class="text-blue-300/60">/</li>
                    <li aria-current="page" class="text-amber-300">Buku</li>
                </ol>
            </nav>

            <span class="inline-block text-amber-400 font-extrabold tracking-widest uppercase text-xs mb-4 border border-amber-400/50 px-4 py-1 rounded-full bg-amber-400/10 backdrop-blur-sm">
                Produk &amp; Penerbitan Buku
            </span>
            <h1 class="text-3xl sm:text-4xl md:text-5xl font-black text-white mb-4 tracking-tight drop-shadow-lg">
                Katalog Buku Balai Bahasa Sumbar
            </h1>
            <p class="text-blue-100 text-base md:text-lg font-medium opacity-90 max-w-2xl mx-auto leading-relaxed">
                Kumpulan buku terbitan dan pustaka digital Balai Bahasa Provinsi Sumatera Barat di bidang kebahasaan, kesastraan, dan literasi daerah.
            </p>
        </div>
    </div>

    <!-- Area Konten Utama -->
    <div class="w-full max-w-7xl mx-auto px-2 sm:px-4 lg:px-6 -mt-20 relative z-20">
        <div class="bg-white rounded-3xl shadow-xl shadow-[#0F2A4A]/10 border border-slate-100 p-5 sm:p-6 md:p-8">

            <!-- Toolbar Pencarian & Filter Tahun -->
            <search class="block mb-8">
                <form action="{{ route('produk.buku.index') }}" method="GET"
                      class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 bg-[#F7F4ED] border border-amber-900/10 rounded-2xl p-4">

                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 flex-1">
                        <!-- Input Pencarian -->
                        <div class="relative flex-1 max-w-md">
                            <label for="cari-buku" class="sr-only">Cari judul, penulis, atau penerbit</label>
                            <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            <input
                                type="search"
                                id="cari-buku"
                                name="q"
                                value="{{ $q }}"
                                placeholder="Cari judul atau penulis..."
                                autocorrect="off"
                                autocapitalize="none"
                                spellcheck="false"
                                enterkeyhint="search"
                                class="w-full pl-10 pr-4 py-2.5 min-h-[44px] bg-white border border-slate-300 rounded-xl text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-[#0F2A4A] transition-all"
                            >
                        </div>

                        <!-- Filter Tahun Terbit -->
                        <div class="sm:w-48">
                            <label for="filter-tahun" class="sr-only">Tahun Terbit</label>
                            <select
                                id="filter-tahun"
                                name="tahun"
                                class="w-full px-3.5 py-2.5 min-h-[44px] bg-white border border-slate-300 rounded-xl text-sm text-slate-700 font-medium focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-[#0F2A4A] transition-all"
                            >
                                <option value="">-- Tahun Terbit --</option>
                                @foreach($daftarTahun as $thn)
                                    <option value="{{ $thn }}" @selected($tahun === (string) $thn)>{{ $thn }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Tombol Cari & Reset -->
                        <div class="flex items-center gap-2">
                            <button
                                type="submit"
                                class="inline-flex items-center justify-center gap-2 bg-[#0F2A4A] hover:bg-[#193d66] text-white font-bold text-sm px-5 py-2.5 min-h-[44px] rounded-xl shadow-sm transition-colors cursor-pointer"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                                Cari
                            </button>

                            @if($q !== '' || $tahun !== '')
                                <a href="{{ route('produk.buku.index') }}"
                                   class="inline-flex items-center justify-center gap-1.5 border border-red-200 bg-red-50 hover:bg-red-100 text-red-700 font-semibold text-sm px-4 py-2.5 min-h-[44px] rounded-xl transition-colors">
                                    Reset
                                </a>
                            @endif
                        </div>
                    </div>

                    <!-- Penghitung Hasil -->
                    <div class="text-xs sm:text-sm font-semibold text-slate-600 lg:text-right shrink-0">
                        @if($bukus->total() > 0)
                            Menampilkan <span class="text-[#0F2A4A] font-bold">{{ $bukus->firstItem() }}&ndash;{{ $bukus->lastItem() }}</span> dari <span class="text-[#0F2A4A] font-bold">{{ $bukus->total() }}</span> buku
                        @else
                            Menampilkan <span class="text-[#0F2A4A] font-bold">0</span> buku
                        @endif
                    </div>
                </form>
            </search>

            <!-- Grid Katalog Buku -->
            @if($bukus->count() > 0)
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-5 md:gap-6">
                    @foreach($bukus as $buku)
                        <article class="buku-card group bg-white rounded-2xl border border-slate-200/90 hover:border-amber-400/90 shadow-sm hover:shadow-xl hover:shadow-[#0F2A4A]/10 hover:-translate-y-1 transition-all duration-300 flex flex-col overflow-hidden">

                            <!-- Sampul Buku -->
                            <a href="{{ route('produk.buku.show', $buku->slug) }}"
                               class="buku-cover relative block aspect-[3/4] bg-[#0F2A4A]/5 overflow-hidden">
                                @if($buku->sampul_url)
                                    <img
                                        src="{{ $buku->sampul_url }}"
                                        alt="Sampul buku {{ $buku->judul }}"
                                        @if($loop->first)
                                            fetchpriority="high"
                                        @elseif($loop->index >= 4)
                                            loading="lazy"
                                        @endif
                                        decoding="async"
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                    >
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-[#0F2A4A] to-[#1d4472] p-5 flex flex-col justify-between text-white">
                                        <span class="text-[10px] font-bold uppercase tracking-widest text-amber-300">Balai Bahasa Sumbar</span>
                                        <p class="font-heading text-lg font-bold leading-snug line-clamp-4">{{ $buku->judul }}</p>
                                        <span class="text-xs text-blue-200">{{ $buku->tahun }}</span>
                                    </div>
                                @endif
                            </a>

                            <!-- Informasi Kartu -->
                            <div class="p-3.5 sm:p-4 flex flex-col flex-1">
                                <h2 class="font-heading text-sm sm:text-base font-bold text-[#0F2A4A] group-hover:text-[#C89B3C] transition-colors leading-snug line-clamp-2 mb-2">
                                    <a href="{{ route('produk.buku.show', $buku->slug) }}" class="focus:outline-none focus-visible:underline">
                                        {{ $buku->judul }}
                                    </a>
                                </h2>

                                <div class="space-y-1 text-xs text-slate-600 mb-3">
                                    @if($buku->penulis)
                                        <p class="line-clamp-1" title="{{ $buku->penulis }}">
                                            <span class="font-semibold text-slate-700">Penulis:</span> {{ $buku->penulis }}
                                        </p>
                                    @endif
                                    <p class="line-clamp-2" title="{{ $buku->penerbit }}">
                                        <span class="font-semibold text-slate-700">Penerbit:</span> {{ $buku->penerbit }}
                                    </p>
                                </div>

                                <!-- Badge Tahun -->
                                <div class="mb-4">
                                    <span class="inline-flex items-center gap-1 bg-gradient-to-r from-[#0F2A4A] to-[#1d497a] text-amber-300 text-[11px] font-bold px-2.5 py-1 rounded-full shadow-xs">
                                        Tahun: {{ $buku->tahun }}
                                    </span>
                                </div>

                                <!-- Tombol Aksi & Jumlah Pembaca -->
                                <div class="mt-auto pt-3 border-t border-slate-100 flex items-center justify-between gap-2">
                                    <a href="{{ route('produk.buku.show', $buku->slug) }}"
                                       class="inline-flex items-center gap-1 border border-[#0F2A4A] text-[#0F2A4A] hover:bg-[#0F2A4A] hover:text-white text-xs font-bold px-3 py-1.5 rounded-lg transition-colors">
                                        <span>Selengkapnya</span>
                                        <span aria-hidden="true">&rarr;</span>
                                    </a>

                                    <span class="inline-flex items-center gap-1 text-xs font-semibold text-slate-500" title="Jumlah dibaca">
                                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        {{ number_format($buku->jumlah_dibaca, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <!-- Pagination -->
                @if($bukus->hasPages())
                    <nav aria-label="Navigasi halaman katalog buku" class="mt-10 flex justify-center">
                        <div class="inline-flex flex-wrap items-center justify-center gap-1.5">
                            {{-- Previous --}}
                            @if($bukus->onFirstPage())
                                <span class="w-9 h-9 inline-flex items-center justify-center rounded-lg border border-slate-200 text-slate-300 text-sm cursor-not-allowed" aria-disabled="true">&lsaquo;</span>
                            @else
                                <a href="{{ $bukus->previousPageUrl() }}" rel="prev" aria-label="Halaman sebelumnya"
                                   class="w-9 h-9 inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white text-[#0F2A4A] hover:bg-[#0F2A4A] hover:text-white text-sm font-bold transition-colors">&lsaquo;</a>
                            @endif

                            {{-- Page Numbers --}}
                            @foreach($bukus->getUrlRange(1, $bukus->lastPage()) as $page => $url)
                                @if($page == $bukus->currentPage())
                                    <span aria-current="page"
                                          class="w-9 h-9 inline-flex items-center justify-center rounded-lg bg-[#0F2A4A] text-amber-300 text-sm font-bold shadow-sm">
                                        {{ $page }}
                                    </span>
                                @else
                                    <a href="{{ $url }}"
                                       class="w-9 h-9 inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-700 hover:border-amber-400 hover:text-[#0F2A4A] text-sm font-semibold transition-colors">
                                        {{ $page }}
                                    </a>
                                @endif
                            @endforeach

                            {{-- Next --}}
                            @if($bukus->hasMorePages())
                                <a href="{{ $bukus->nextPageUrl() }}" rel="next" aria-label="Halaman berikutnya"
                                   class="w-9 h-9 inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white text-[#0F2A4A] hover:bg-[#0F2A4A] hover:text-white text-sm font-bold transition-colors">&rsaquo;</a>
                            @else
                                <span class="w-9 h-9 inline-flex items-center justify-center rounded-lg border border-slate-200 text-slate-300 text-sm cursor-not-allowed" aria-disabled="true">&rsaquo;</span>
                            @endif
                        </div>
                    </nav>
                @endif
            @else
                <!-- Empty State -->
                <div class="text-center py-16 px-4 bg-[#F7F4ED]/60 rounded-2xl border-2 border-dashed border-amber-900/15">
                    <div class="w-16 h-16 rounded-2xl bg-[#0F2A4A]/10 text-[#0F2A4A] flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </div>
                    <h2 class="font-heading text-xl font-bold text-[#0F2A4A] mb-2">Buku Tidak Ditemukan</h2>
                    <p class="text-sm text-slate-600 max-w-md mx-auto mb-5">
                        @if($q !== '' || $tahun !== '')
                            Tidak ada buku yang cocok dengan pencarian atau filter tahun yang Anda pilih.
                        @else
                            Belum ada buku yang dipublikasikan di katalog saat ini.
                        @endif
                    </p>
                    @if($q !== '' || $tahun !== '')
                        <a href="{{ route('produk.buku.index') }}"
                           class="inline-flex items-center gap-2 bg-[#0F2A4A] hover:bg-[#193d66] text-white text-sm font-bold px-5 py-2.5 rounded-xl transition-colors">
                            Tampilkan Semua Buku
                        </a>
                    @endif
                </div>
            @endif
        </div>
    </div>
</section>

<style>
    /* Efek kilau halus sekali melintas pada sampul buku saat disentuh */
    .buku-cover::after {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(120deg, transparent 30%, rgba(255, 255, 255, 0.35) 50%, transparent 70%);
        transform: translateX(-130%);
        pointer-events: none;
    }
    .buku-card:hover .buku-cover::after {
        animation: kilauSampul 0.75s ease forwards;
    }
    @keyframes kilauSampul {
        from { transform: translateX(-130%); }
        to   { transform: translateX(130%); }
    }
    @media (prefers-reduced-motion: reduce) {
        .buku-card:hover .buku-cover::after {
            animation: none;
        }
    }
</style>
@endsection

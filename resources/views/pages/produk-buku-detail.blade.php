@extends('main.app')

@section('content')
@php
    $punyaPdf = $buku->hasLocalPdf();
    $pdfRoute = $punyaPdf ? route('produk.buku.baca', $buku->slug) : null;

    // Deteksi tautan Google Drive agar bisa disematkan sebagai preview jika dipakai
    $embedExternal = null;
    if (! $punyaPdf && filled($buku->tautan_eksternal)) {
        if (preg_match('/drive\.google\.com\/file\/d\/([^\/]+)/', $buku->tautan_eksternal, $m)) {
            $embedExternal = 'https://drive.google.com/file/d/' . $m[1] . '/preview';
        }
    }
@endphp

<section id="detail-buku" class="mb-14">

    <!-- Hero Banner dengan Motif Minangkabau -->
    <div class="w-screen relative left-1/2 -translate-x-1/2 bg-[#0F2A4A] overflow-hidden pt-14 pb-32 px-6 md:px-8 mt-[-2rem]">
        <div class="absolute inset-0 opacity-10 pointer-events-none" aria-hidden="true">
            <svg width="100%" height="100%" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <pattern id="minang-pattern-buku-detail" x="0" y="0" width="60" height="60" patternUnits="userSpaceOnUse">
                        <path d="M30 0 L60 30 L30 60 L0 30 Z" fill="none" stroke="#FBBF24" stroke-width="1.5"/>
                        <path d="M30 10 L50 30 L30 50 L10 30 Z" fill="none" stroke="#FBBF24" stroke-width="1"/>
                        <path d="M30 20 L40 30 L30 40 L20 30 Z" fill="#FBBF24"/>
                        <circle cx="30" cy="0" r="3" fill="#FBBF24"/>
                        <circle cx="30" cy="60" r="3" fill="#FBBF24"/>
                        <circle cx="0" cy="30" r="3" fill="#FBBF24"/>
                        <circle cx="60" cy="30" r="3" fill="#FBBF24"/>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#minang-pattern-buku-detail)" />
            </svg>
        </div>

        <div class="relative z-10 max-w-5xl mx-auto">
            <!-- Breadcrumb -->
            <nav aria-label="Breadcrumb" class="mb-5">
                <ol class="flex flex-wrap items-center gap-2 text-xs font-semibold text-blue-200/90">
                    <li><a href="{{ url('/') }}" class="hover:text-amber-300 transition-colors">Beranda</a></li>
                    <li aria-hidden="true" class="text-blue-300/60">/</li>
                    <li><a href="{{ route('produk.buku.index') }}" class="hover:text-amber-300 transition-colors">Produk</a></li>
                    <li aria-hidden="true" class="text-blue-300/60">/</li>
                    <li><a href="{{ route('produk.buku.index') }}" class="hover:text-amber-300 transition-colors">Buku</a></li>
                    <li aria-hidden="true" class="text-blue-300/60">/</li>
                    <li aria-current="page" class="text-amber-300 line-clamp-1">{{ $buku->judul }}</li>
                </ol>
            </nav>

            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div>
                    <span class="inline-block text-amber-400 font-extrabold tracking-widest uppercase text-xs mb-3 border border-amber-400/50 px-3.5 py-1 rounded-full bg-amber-400/10">
                        Terbitan Tahun {{ $buku->tahun }}
                    </span>
                    <h1 class="text-2xl sm:text-3xl md:text-4xl font-black text-white tracking-tight leading-tight drop-shadow">
                        {{ $buku->judul }}
                    </h1>
                </div>

                <a href="{{ route('produk.buku.index') }}"
                   class="inline-flex items-center gap-2 self-start md:self-auto shrink-0 bg-white/10 hover:bg-white/20 text-white border border-white/20 backdrop-blur-sm px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Kembali ke Katalog
                </a>
            </div>
        </div>
    </div>

    <div class="w-full max-w-6xl mx-auto px-2 sm:px-4 -mt-20 relative z-20 space-y-8">

        <!-- KARTU 1: Pembaca Buku Daring (Flipbook / PDF Reader) -->
        <div class="bg-white rounded-3xl shadow-xl shadow-[#0F2A4A]/10 border border-slate-100 p-5 sm:p-7">
            <div class="flex flex-wrap items-center justify-between gap-3 pb-4 mb-5 border-b-2 border-[#0F2A4A]">
                <div class="flex items-center gap-2.5">
                    <span class="w-9 h-9 rounded-xl bg-[#0F2A4A] text-amber-400 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </span>
                    <h2 class="font-heading text-xl sm:text-2xl font-bold text-[#0F2A4A]">Buku Bacaan Daring</h2>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    @if($punyaPdf)
                        <button type="button" id="btnToggleSpread"
                                class="hidden md:inline-flex items-center gap-1.5 border border-slate-300 bg-slate-50 hover:bg-slate-100 text-slate-700 text-xs font-bold px-3 py-2 rounded-lg transition-colors cursor-pointer">
                            Mode: <span id="labelSpreadMode">2 Halaman</span>
                        </button>
                        <button type="button" id="btnFullscreen"
                                class="inline-flex items-center gap-1.5 border border-slate-300 bg-slate-50 hover:bg-slate-100 text-slate-700 text-xs font-bold px-3 py-2 rounded-lg transition-colors cursor-pointer"
                                title="Tampilan layar penuh">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/>
                            </svg>
                            Layar Penuh
                        </button>
                        <a href="{{ $pdfRoute }}" target="_blank" rel="noopener"
                           class="inline-flex items-center gap-1.5 bg-[#0F2A4A] hover:bg-[#193d66] text-amber-300 text-xs font-bold px-3.5 py-2 rounded-lg transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                            </svg>
                            Buka / Unduh PDF
                        </a>
                    @elseif(filled($buku->tautan_eksternal))
                        <a href="{{ $buku->tautan_eksternal }}" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-1.5 bg-[#0F2A4A] hover:bg-[#193d66] text-amber-300 text-xs font-bold px-3.5 py-2 rounded-lg transition-colors">
                            Buka Tautan Buku &nearr;
                        </a>
                    @endif
                </div>
            </div>

            @if($punyaPdf)
                <!-- Stage Flipbook Interaktif -->
                <div id="flipbookWrapper" class="rounded-2xl bg-slate-100 border border-slate-200 overflow-hidden flex flex-col">
                    <!-- Area Halaman -->
                    <div id="flipbookStage" class="relative min-h-[420px] sm:min-h-[540px] flex items-center justify-center p-4 sm:p-6 overflow-auto bg-gradient-to-b from-slate-200/70 to-slate-100">
                        <!-- Status Memuat -->
                        <div id="readerStatus" class="text-center py-12">
                            <div class="w-10 h-10 border-4 border-[#0F2A4A]/20 border-t-[#0F2A4A] rounded-full animate-spin mx-auto mb-3"></div>
                            <p id="readerStatusText" class="text-sm font-semibold text-slate-600">Memuat halaman buku...</p>
                        </div>

                        <!-- Spread Buku (Canvas Kiri & Kanan) -->
                        <div id="bookSpread" class="hidden items-center justify-center gap-1 sm:gap-2 transition-opacity duration-200">
                            <div id="pageSlotLeft" class="hidden bg-white shadow-xl rounded-l-md overflow-hidden border border-slate-300/70">
                                <canvas id="canvasLeft" class="block max-w-full h-auto"></canvas>
                            </div>
                            <div id="pageSlotRight" class="bg-white shadow-xl rounded-r-md overflow-hidden border border-slate-300/70">
                                <canvas id="canvasRight" class="block max-w-full h-auto"></canvas>
                            </div>
                        </div>

                        <!-- Fallback Native PDF Iframe (jika PDF.js tidak tersedia / offline) -->
                        <iframe id="pdfFallbackFrame" title="Pembaca PDF {{ $buku->judul }}"
                                class="hidden w-full h-[640px] rounded-xl border border-slate-300 bg-white"></iframe>
                    </div>

                    <!-- Toolbar Navigasi Halaman -->
                    <div id="flipbookToolbar" class="bg-[#0F2A4A] text-white px-4 py-3 flex flex-wrap items-center justify-between gap-3">
                        <div class="flex items-center gap-1.5">
                            <button type="button" id="btnFirstPage" disabled
                                    class="px-3 py-1.5 rounded-lg bg-white/10 hover:bg-white/20 disabled:opacity-40 disabled:cursor-not-allowed text-xs font-bold transition-colors cursor-pointer">
                                &laquo; Hal. 1
                            </button>
                            <button type="button" id="btnPrevPage" disabled
                                    class="px-3 py-1.5 rounded-lg bg-white/10 hover:bg-white/20 disabled:opacity-40 disabled:cursor-not-allowed text-xs font-bold transition-colors cursor-pointer">
                                &lsaquo; Sebelumnya
                            </button>
                        </div>

                        <div id="flipPageInfo" class="text-xs sm:text-sm font-bold text-amber-300 tracking-wide" aria-live="polite">
                            Halaman - / -
                        </div>

                        <div class="flex items-center gap-1.5">
                            <button type="button" id="btnNextPage" disabled
                                    class="px-3 py-1.5 rounded-lg bg-white/10 hover:bg-white/20 disabled:opacity-40 disabled:cursor-not-allowed text-xs font-bold transition-colors cursor-pointer">
                                Berikutnya &rsaquo;
                            </button>
                            <button type="button" id="btnLastPage" disabled
                                    class="px-3 py-1.5 rounded-lg bg-white/10 hover:bg-white/20 disabled:opacity-40 disabled:cursor-not-allowed text-xs font-bold transition-colors cursor-pointer">
                                Akhir &raquo;
                            </button>
                        </div>
                    </div>
                </div>
            @elseif($embedExternal)
                <div class="rounded-2xl overflow-hidden border border-slate-200 bg-slate-100">
                    <iframe src="{{ $embedExternal }}" title="Pratinjau {{ $buku->judul }}"
                            class="w-full h-[640px]" allow="autoplay"></iframe>
                </div>
            @else
                <div class="text-center py-14 px-4 rounded-2xl bg-[#F7F4ED] border border-amber-900/10">
                    <p class="font-heading text-lg font-bold text-[#0F2A4A] mb-1">Berkas Bacaan Daring Belum Tersedia</p>
                    <p class="text-sm text-slate-600 max-w-md mx-auto">
                        @if(filled($buku->tautan_eksternal))
                            Silakan klik tombol <strong>Buka Tautan Buku</strong> di kanan atas untuk membaca buku ini di sumber eksternal.
                        @else
                            Versi digital (PDF) untuk buku ini sedang dalam proses unggah oleh pengelola PPID.
                        @endif
                    </p>
                </div>
            @endif
        </div>

        <!-- KARTU 2: Informasi & Sinopsis Buku -->
        <div class="bg-white rounded-3xl shadow-xl shadow-[#0F2A4A]/10 border border-slate-100 p-5 sm:p-7 md:p-8">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-6 md:gap-8 items-start">

                <!-- Sampul Buku -->
                <div class="md:col-span-4 lg:col-span-3">
                    <div class="aspect-[3/4] rounded-2xl overflow-hidden shadow-lg border border-slate-200 bg-[#0F2A4A]/5 max-w-[260px] mx-auto md:max-w-none">
                        @if($buku->sampul_url)
                            <img src="{{ $buku->sampul_url }}"
                                 alt="Sampul buku {{ $buku->judul }}"
                                 fetchpriority="high"
                                 class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-[#0F2A4A] to-[#1d4472] p-6 flex flex-col justify-between text-white">
                                <span class="text-xs font-bold uppercase tracking-widest text-amber-300">Balai Bahasa Sumbar</span>
                                <p class="font-heading text-xl font-bold leading-snug">{{ $buku->judul }}</p>
                                <span class="text-xs text-blue-200">{{ $buku->tahun }}</span>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Detail & Metadata -->
                <div class="md:col-span-8 lg:col-span-9 space-y-6">
                    <div>
                        <span class="eyebrow uppercase tracking-widest block mb-1">Informasi Buku</span>
                        <h2 class="font-heading text-2xl sm:text-3xl font-bold text-[#0F2A4A] leading-snug">
                            {{ $buku->judul }}
                        </h2>
                    </div>

                    @if(filled($buku->sinopsis))
                        <div class="bg-[#F7F4ED] border-l-4 border-[#C89B3C] rounded-r-2xl p-5">
                            <h3 class="text-xs font-extrabold uppercase tracking-widest text-[#0F2A4A] mb-2">Sinopsis</h3>
                            <p class="text-sm sm:text-base text-slate-700 leading-relaxed whitespace-pre-line">{{ $buku->sinopsis }}</p>
                        </div>
                    @endif

                    <!-- Tabel Metadata Bibliografi -->
                    <div class="overflow-hidden rounded-2xl border border-slate-200">
                        <table class="w-full text-sm">
                            <tbody class="divide-y divide-slate-100">
                                <tr class="bg-white">
                                    <th scope="row" class="w-40 sm:w-48 px-4 py-3 text-left font-bold text-[#0F2A4A] bg-slate-50/70">Penulis</th>
                                    <td class="px-4 py-3 text-slate-700">{{ $buku->penulis ?: '-' }}</td>
                                </tr>
                                @if(filled($buku->ilustrator))
                                    <tr class="bg-white">
                                        <th scope="row" class="px-4 py-3 text-left font-bold text-[#0F2A4A] bg-slate-50/70">Ilustrator</th>
                                        <td class="px-4 py-3 text-slate-700">{{ $buku->ilustrator }}</td>
                                    </tr>
                                @endif
                                <tr class="bg-white">
                                    <th scope="row" class="px-4 py-3 text-left font-bold text-[#0F2A4A] bg-slate-50/70">Penerbit</th>
                                    <td class="px-4 py-3 text-slate-700">{{ $buku->penerbit }}</td>
                                </tr>
                                <tr class="bg-white">
                                    <th scope="row" class="px-4 py-3 text-left font-bold text-[#0F2A4A] bg-slate-50/70">Tahun Terbit</th>
                                    <td class="px-4 py-3 text-slate-700 font-semibold">{{ $buku->tahun }}</td>
                                </tr>
                                @if(filled($buku->isbn))
                                    <tr class="bg-white">
                                        <th scope="row" class="px-4 py-3 text-left font-bold text-[#0F2A4A] bg-slate-50/70">ISBN</th>
                                        <td class="px-4 py-3 text-slate-700 font-mono text-xs sm:text-sm">{{ $buku->isbn }}</td>
                                    </tr>
                                @endif
                                <tr class="bg-white">
                                    <th scope="row" class="px-4 py-3 text-left font-bold text-[#0F2A4A] bg-slate-50/70">Dikeluarkan oleh</th>
                                    <td class="px-4 py-3 text-slate-700">{{ $buku->dikeluarkan_oleh ?: 'Balai Bahasa Provinsi Sumatera Barat' }}</td>
                                </tr>
                                <tr class="bg-white">
                                    <th scope="row" class="px-4 py-3 text-left font-bold text-[#0F2A4A] bg-slate-50/70">Jumlah Dibaca</th>
                                    <td class="px-4 py-3 text-slate-700 font-semibold">{{ number_format($buku->jumlah_dibaca, 0, ',', '.') }} kali</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- KARTU 3: Buku Lainnya -->
        @if($bukuLainnya->isNotEmpty())
            <div class="bg-white rounded-3xl shadow-xl shadow-[#0F2A4A]/5 border border-slate-100 p-5 sm:p-7">
                <div class="flex items-center justify-between gap-4 mb-6">
                    <div>
                        <span class="eyebrow uppercase tracking-widest block">Pustaka Terkait</span>
                        <h2 class="font-heading text-xl sm:text-2xl font-bold text-[#0F2A4A]">Buku Lainnya</h2>
                    </div>
                    <a href="{{ route('produk.buku.index') }}"
                       class="text-xs sm:text-sm font-bold text-[#0F2A4A] hover:text-[#C89B3C] transition-colors">
                        Lihat Semua &rarr;
                    </a>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-5">
                    @foreach($bukuLainnya as $item)
                        <a href="{{ route('produk.buku.show', $item->slug) }}"
                           class="group block bg-[#F7F4ED]/60 hover:bg-white rounded-2xl border border-slate-200/80 hover:border-amber-400 p-3 hover:shadow-lg transition-all duration-300">
                            <div class="aspect-[3/4] rounded-xl overflow-hidden bg-slate-100 mb-3">
                                @if($item->sampul_url)
                                    <img src="{{ $item->sampul_url }}"
                                         alt="Sampul {{ $item->judul }}"
                                         loading="lazy"
                                         decoding="async"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                @else
                                    <div class="w-full h-full bg-[#0F2A4A] p-3 flex items-center justify-center text-center text-white font-heading text-xs font-bold">
                                        {{ $item->judul }}
                                    </div>
                                @endif
                            </div>
                            <h3 class="font-heading text-sm font-bold text-[#0F2A4A] group-hover:text-[#C89B3C] line-clamp-2 leading-snug mb-1">
                                {{ $item->judul }}
                            </h3>
                            <span class="text-[11px] font-semibold text-slate-500">Tahun {{ $item->tahun }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>

@if($punyaPdf)
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script>
    document.addEventListener('DOMContentLoaded', async function () {
        const pdfUrl = @json($pdfRoute);
        const statusEl = document.getElementById('readerStatus');
        const statusTextEl = document.getElementById('readerStatusText');
        const spreadEl = document.getElementById('bookSpread');
        const slotLeft = document.getElementById('pageSlotLeft');
        const slotRight = document.getElementById('pageSlotRight');
        const canvasLeft = document.getElementById('canvasLeft');
        const canvasRight = document.getElementById('canvasRight');
        const fallbackFrame = document.getElementById('pdfFallbackFrame');
        const toolbar = document.getElementById('flipbookToolbar');
        const pageInfo = document.getElementById('flipPageInfo');
        const wrapper = document.getElementById('flipbookWrapper');

        const btnFirst = document.getElementById('btnFirstPage');
        const btnPrev = document.getElementById('btnPrevPage');
        const btnNext = document.getElementById('btnNextPage');
        const btnLast = document.getElementById('btnLastPage');
        const btnToggleSpread = document.getElementById('btnToggleSpread');
        const labelSpreadMode = document.getElementById('labelSpreadMode');
        const btnFullscreen = document.getElementById('btnFullscreen');

        function aktifkanFallbackIframe() {
            statusEl.classList.add('hidden');
            spreadEl.classList.add('hidden');
            toolbar.classList.add('hidden');
            fallbackFrame.src = pdfUrl;
            fallbackFrame.classList.remove('hidden');
        }

        if (typeof window.pdfjsLib === 'undefined') {
            aktifkanFallbackIframe();
            return;
        }

        window.pdfjsLib.GlobalWorkerOptions.workerSrc =
            'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

        let pdfDoc = null;
        let currentPage = 1;
        let totalPages = 0;
        let twoPageMode = window.innerWidth >= 900;
        let isRendering = false;

        async function renderPageToCanvas(pageNumber, canvas, targetHeight) {
            const page = await pdfDoc.getPage(pageNumber);
            const baseViewport = page.getViewport({ scale: 1 });
            const scale = targetHeight / baseViewport.height;
            const dpr = Math.min(window.devicePixelRatio || 1, 2);
            const viewport = page.getViewport({ scale: scale * dpr });

            canvas.width = Math.floor(viewport.width);
            canvas.height = Math.floor(viewport.height);
            canvas.style.width = Math.floor(viewport.width / dpr) + 'px';
            canvas.style.height = Math.floor(viewport.height / dpr) + 'px';

            const ctx = canvas.getContext('2d');
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            await page.render({ canvasContext: ctx, viewport }).promise;
        }

        function updateControls() {
            const isDoubleActive = twoPageMode && window.innerWidth >= 900 && totalPages > 1;
            let label = `Halaman ${currentPage} / ${totalPages}`;

            if (isDoubleActive && currentPage > 1 && currentPage + 1 <= totalPages) {
                label = `Halaman ${currentPage}–${currentPage + 1} / ${totalPages}`;
            }

            pageInfo.textContent = label;
            btnFirst.disabled = currentPage <= 1;
            btnPrev.disabled = currentPage <= 1;

            const atEnd = isDoubleActive
                ? (currentPage === 1 ? totalPages <= 1 : currentPage + 1 >= totalPages)
                : currentPage >= totalPages;

            btnNext.disabled = atEnd;
            btnLast.disabled = atEnd;

            if (labelSpreadMode) {
                labelSpreadMode.textContent = twoPageMode ? '2 Halaman' : '1 Halaman';
            }
        }

        async function renderCurrentView() {
            if (!pdfDoc || isRendering) return;
            isRendering = true;
            spreadEl.style.opacity = '0.55';

            try {
                const isDouble = twoPageMode && window.innerWidth >= 900 && totalPages > 1;
                const stageWidth = document.getElementById('flipbookStage').clientWidth - 40;
                const maxPerPageWidth = isDouble ? Math.floor(stageWidth / 2) - 8 : Math.min(stageWidth, 680);
                const targetHeight = Math.min(Math.max(Math.floor(maxPerPageWidth * 1.38), 380), 660);

                if (isDouble && currentPage > 1) {
                    slotLeft.classList.remove('hidden');
                    await renderPageToCanvas(currentPage, canvasLeft, targetHeight);

                    if (currentPage + 1 <= totalPages) {
                        slotRight.classList.remove('hidden');
                        await renderPageToCanvas(currentPage + 1, canvasRight, targetHeight);
                    } else {
                        slotRight.classList.add('hidden');
                    }
                } else {
                    slotLeft.classList.add('hidden');
                    slotRight.classList.remove('hidden');
                    await renderPageToCanvas(currentPage, canvasRight, targetHeight);
                }

                statusEl.classList.add('hidden');
                spreadEl.classList.remove('hidden');
                spreadEl.classList.add('flex');
                updateControls();
            } catch (err) {
                aktifkanFallbackIframe();
            } finally {
                spreadEl.style.opacity = '1';
                isRendering = false;
            }
        }

        function goNext() {
            const isDouble = twoPageMode && window.innerWidth >= 900 && totalPages > 1;
            if (isDouble) {
                if (currentPage === 1 && totalPages > 1) {
                    currentPage = 2;
                } else if (currentPage + 2 <= totalPages) {
                    currentPage += 2;
                }
            } else if (currentPage < totalPages) {
                currentPage += 1;
            }
            renderCurrentView();
        }

        function goPrev() {
            const isDouble = twoPageMode && window.innerWidth >= 900 && totalPages > 1;
            if (isDouble) {
                if (currentPage <= 2) {
                    currentPage = 1;
                } else {
                    currentPage = Math.max(1, currentPage - 2);
                }
            } else if (currentPage > 1) {
                currentPage -= 1;
            }
            renderCurrentView();
        }

        btnFirst.addEventListener('click', () => {
            currentPage = 1;
            renderCurrentView();
        });
        btnPrev.addEventListener('click', goPrev);
        btnNext.addEventListener('click', goNext);
        btnLast.addEventListener('click', () => {
            const isDouble = twoPageMode && window.innerWidth >= 900 && totalPages > 1;
            currentPage = isDouble && totalPages % 2 === 1 && totalPages > 1 ? totalPages - 1 : totalPages;
            renderCurrentView();
        });

        if (btnToggleSpread) {
            btnToggleSpread.addEventListener('click', () => {
                twoPageMode = !twoPageMode;
                if (twoPageMode && currentPage > 1 && currentPage % 2 === 1) {
                    currentPage -= 1;
                }
                renderCurrentView();
            });
        }

        if (btnFullscreen && wrapper) {
            btnFullscreen.addEventListener('click', () => {
                if (!document.fullscreenElement) {
                    wrapper.requestFullscreen?.();
                } else {
                    document.exitFullscreen?.();
                }
            });
        }

        document.addEventListener('keydown', (e) => {
            if (['INPUT', 'TEXTAREA', 'SELECT'].includes(document.activeElement?.tagName)) return;
            if (e.key === 'ArrowRight') goNext();
            if (e.key === 'ArrowLeft') goPrev();
        });

        try {
            statusTextEl.textContent = 'Mengunduh berkas buku...';
            pdfDoc = await window.pdfjsLib.getDocument(pdfUrl).promise;
            totalPages = pdfDoc.numPages;
            await renderCurrentView();
        } catch (error) {
            aktifkanFallbackIframe();
        }
    });
</script>
@endif
@endsection

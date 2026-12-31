@extends('admin.layouts.app')

@php
    $edit = $buku->exists;
@endphp

@section('title', ($edit ? 'Ubah' : 'Tambah') . ' Buku - Katalog Produk')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title mb-1">{{ $edit ? 'Ubah Data Buku' : 'Tambah Buku Baru' }}</h4>
                    <p class="text-muted mb-4">Produk &amp; Penerbitan Buku Balai Bahasa Provinsi Sumatera Barat</p>

                    <form method="POST" enctype="multipart/form-data"
                          action="{{ $edit ? route('admin.buku.update', $buku) : route('admin.buku.store') }}">
                        @csrf
                        @if ($edit)
                            @method('PUT')
                        @endif

                        <div class="mb-3">
                            <label class="form-label" for="judul">Judul Buku <span class="text-danger">*</span></label>
                            <input type="text" id="judul" name="judul" maxlength="255" required
                                   class="form-control @error('judul') is-invalid @enderror"
                                   value="{{ old('judul', $buku->judul) }}">
                            @error('judul') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="penulis">Penulis</label>
                                <input type="text" id="penulis" name="penulis" maxlength="255"
                                       class="form-control @error('penulis') is-invalid @enderror"
                                       value="{{ old('penulis', $buku->penulis) }}">
                                @error('penulis') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="ilustrator">Ilustrator</label>
                                <input type="text" id="ilustrator" name="ilustrator" maxlength="255"
                                       class="form-control @error('ilustrator') is-invalid @enderror"
                                       value="{{ old('ilustrator', $buku->ilustrator) }}">
                                @error('ilustrator') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="penerbit">Penerbit <span class="text-danger">*</span></label>
                                <input type="text" id="penerbit" name="penerbit" maxlength="255" required
                                       class="form-control @error('penerbit') is-invalid @enderror"
                                       value="{{ old('penerbit', $buku->penerbit) }}">
                                @error('penerbit') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="dikeluarkan_oleh">Dikeluarkan Oleh</label>
                                <input type="text" id="dikeluarkan_oleh" name="dikeluarkan_oleh" maxlength="255"
                                       class="form-control @error('dikeluarkan_oleh') is-invalid @enderror"
                                       value="{{ old('dikeluarkan_oleh', $buku->dikeluarkan_oleh) }}">
                                @error('dikeluarkan_oleh') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label" for="tahun">Tahun Terbit <span class="text-danger">*</span></label>
                                <input type="text" id="tahun" name="tahun" maxlength="10" required placeholder="2025"
                                       class="form-control @error('tahun') is-invalid @enderror"
                                       value="{{ old('tahun', $buku->tahun) }}">
                                @error('tahun') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-8 mb-3">
                                <label class="form-label" for="isbn">ISBN</label>
                                <input type="text" id="isbn" name="isbn" maxlength="50" placeholder="Contoh: 978-623-00-0000-0"
                                       class="form-control @error('isbn') is-invalid @enderror"
                                       value="{{ old('isbn', $buku->isbn) }}">
                                @error('isbn') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="sinopsis">Sinopsis</label>
                            <textarea id="sinopsis" name="sinopsis" rows="4" maxlength="5000"
                                      class="form-control @error('sinopsis') is-invalid @enderror"
                                      placeholder="Ringkasan isi buku...">{{ old('sinopsis', $buku->sinopsis) }}</textarea>
                            @error('sinopsis') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="sampul">Gambar Sampul</label>

                                @if ($buku->sampul_url)
                                    <div class="mb-2">
                                        <img id="previewSampul" src="{{ $buku->sampul_url }}" alt="Pratinjau sampul"
                                             class="rounded border" style="height: 120px; width: auto; object-fit: cover;">
                                    </div>
                                @else
                                    <div class="mb-2 d-none" id="wrapPreviewSampul">
                                        <img id="previewSampul" src="" alt="Pratinjau sampul"
                                             class="rounded border" style="height: 120px; width: auto; object-fit: cover;">
                                    </div>
                                @endif

                                <input type="file" id="sampul" name="sampul" accept=".jpg,.jpeg,.png,.webp,.svg"
                                       class="form-control @error('sampul') is-invalid @enderror">
                                <div class="form-text">Format JPG, PNG, WEBP, atau SVG (rasio 3:4 disarankan), maksimal 4 MB.</div>
                                @error('sampul') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="file_pdf">Berkas Buku (PDF)</label>

                                @if ($buku->hasLocalPdf())
                                    <div class="mb-2">
                                        <a href="{{ route('produk.buku.baca', $buku->slug) }}" target="_blank" rel="noopener"
                                           class="btn btn-sm btn-outline-primary">
                                            Lihat berkas PDF saat ini
                                        </a>
                                    </div>
                                @endif

                                <input type="file" id="file_pdf" name="file_pdf" accept="application/pdf"
                                       class="form-control @error('file_pdf') is-invalid @enderror">
                                <div class="form-text">
                                    Format PDF, maksimal 30 MB. Akan ditampilkan langsung pada pembaca buku daring.
                                </div>
                                @error('file_pdf') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="tautan_eksternal">Tautan Eksternal (Opsional)</label>
                            <input type="url" id="tautan_eksternal" name="tautan_eksternal" maxlength="500"
                                   placeholder="https://drive.google.com/file/d/.../view"
                                   class="form-control @error('tautan_eksternal') is-invalid @enderror"
                                   value="{{ old('tautan_eksternal', $buku->tautan_eksternal) }}">
                            <div class="form-text">Diisi jika buku disimpan di Google Drive atau repositori lain (dipakai bila berkas PDF lokal tidak diunggah).</div>
                            @error('tautan_eksternal') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="form-check form-switch mb-4">
                            <input type="hidden" name="tampil" value="0">
                            <input class="form-check-input" type="checkbox" role="switch" id="tampil" name="tampil"
                                   value="1" @checked((bool) old('tampil', $buku->tampil ? 1 : 0))>
                            <label class="form-check-label" for="tampil">Tampilkan di situs publik</label>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">{{ $edit ? 'Simpan perubahan' : 'Simpan' }}</button>
                            <a href="{{ route('admin.buku.index') }}" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.getElementById('sampul')?.addEventListener('change', function (e) {
            const file = e.target.files?.[0];
            if (!file) return;
            const img = document.getElementById('previewSampul');
            const wrap = document.getElementById('wrapPreviewSampul');
            if (img) {
                img.src = URL.createObjectURL(file);
                if (wrap) wrap.classList.remove('d-none');
            }
        });
    </script>
@endpush

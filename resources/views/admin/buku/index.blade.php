@extends('admin.layouts.app')

@section('title', 'Kelola Katalog Buku')

@section('content')
    <div class="card">
        <div class="card-body">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                <div>
                    <h4 class="card-title mb-1">Kelola Katalog Buku</h4>
                    <p class="text-muted mb-0">
                        {{ $bukus->count() }} buku &middot;
                        {{ $bukus->where('tampil', true)->count() }} tampil di situs publik
                    </p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('produk.buku.index') }}" target="_blank" rel="noopener"
                       class="btn btn-outline-secondary d-inline-flex align-items-center">
                        <iconify-icon icon="solar:eye-bold-duotone" class="fs-5 me-1"></iconify-icon>
                        Lihat Katalog Publik
                    </a>
                    <a href="{{ route('admin.buku.create') }}"
                       class="btn btn-primary d-inline-flex align-items-center">
                        <iconify-icon icon="solar:add-circle-bold-duotone" class="fs-5 me-1"></iconify-icon>
                        Tambah Buku
                    </a>
                </div>
            </div>

            <div class="table-responsive">
                <table id="tabel-buku" class="table table-striped align-middle w-100">
                    <thead>
                        <tr>
                            <th style="width: 45px">#</th>
                            <th style="width: 64px">Sampul</th>
                            <th>Judul &amp; Penulis</th>
                            <th>Penerbit</th>
                            <th>Tahun</th>
                            <th>Berkas</th>
                            <th>Dibaca</th>
                            <th>Status</th>
                            <th class="text-end" style="width: 140px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($bukus as $buku)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    @if ($buku->sampul_url)
                                        <img src="{{ $buku->sampul_url }}" alt="Sampul {{ $buku->judul }}"
                                             class="rounded border"
                                             style="width: 44px; height: 58px; object-fit: cover;">
                                    @else
                                        <div class="rounded bg-primary-subtle text-primary d-flex align-items-center justify-content-center fw-bold"
                                             style="width: 44px; height: 58px; font-size: 11px;">
                                            BUKU
                                        </div>
                                    @endif
                                </td>
                                <td style="min-width: 240px">
                                    <div class="fw-semibold text-dark">{{ $buku->judul }}</div>
                                    <small class="text-muted">{{ $buku->penulis ?: 'Tanpa nama penulis' }}</small>
                                </td>
                                <td>{{ $buku->penerbit }}</td>
                                <td><span class="badge bg-primary-subtle text-primary">{{ $buku->tahun }}</span></td>
                                <td>
                                    @if ($buku->hasLocalPdf())
                                        <a href="{{ route('produk.buku.baca', $buku->slug) }}" target="_blank" rel="noopener">
                                            PDF
                                        </a>
                                    @elseif (filled($buku->tautan_eksternal))
                                        <a href="{{ $buku->tautan_eksternal }}" target="_blank" rel="noopener noreferrer">
                                            Tautan
                                        </a>
                                    @else
                                        <span class="text-muted">Belum ada</span>
                                    @endif
                                </td>
                                <td>{{ number_format($buku->jumlah_dibaca, 0, ',', '.') }}</td>
                                <td data-order="{{ $buku->tampil ? 1 : 0 }}">
                                    <form action="{{ route('admin.buku.toggle', $buku) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="badge border-0 {{ $buku->tampil ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }}"
                                                title="Klik untuk {{ $buku->tampil ? 'menyembunyikan' : 'menampilkan' }}">
                                            {{ $buku->tampil ? 'Tampil' : 'Disembunyikan' }}
                                        </button>
                                    </form>
                                </td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('admin.buku.edit', $buku) }}"
                                       class="btn btn-sm btn-outline-primary">Ubah</a>

                                    <form action="{{ route('admin.buku.destroy', $buku) }}"
                                          method="POST" class="d-inline"
                                          data-confirm="Hapus buku &quot;{{ \Illuminate\Support\Str::limit($buku->judul, 70) }}&quot;? Tindakan ini tidak dapat dibatalkan.">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(function () {
            $('#tabel-buku').DataTable({
                order: [],
                pageLength: 25,
                columnDefs: [{ orderable: false, targets: [1, -1] }],
                language: {
                    search: 'Cari:',
                    lengthMenu: 'Tampilkan _MENU_ data',
                    info: 'Menampilkan _START_–_END_ dari _TOTAL_ data',
                    infoEmpty: 'Tidak ada data',
                    infoFiltered: '(disaring dari _MAX_ data)',
                    zeroRecords: 'Tidak ada buku yang cocok',
                    emptyTable: 'Belum ada buku. Klik "Tambah Buku" untuk memulai.',
                    paginate: { first: 'Awal', last: 'Akhir', next: 'Berikutnya', previous: 'Sebelumnya' }
                }
            });
        });
    </script>
@endpush

@extends('layouts.surat')

@section('title', 'Pengajuan Saya')

@section('content')
<div class="card hero mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="d-flex align-items-center gap-3">
            <div class="hero-ikon"><i class="bi bi-folder2-open"></i></div>
            <div>
                <h1 class="h4 fw-bold mb-1">Pengajuan Saya</h1>
                <p class="mb-0 opacity-75">{{ $pengajuans->total() }} pengajuan tercatat. Pantau statusnya di sini.</p>
            </div>
        </div>
        <a href="{{ route('mahasiswa.pengajuan.create') }}" class="btn btn-light text-success btn-lg">
            <i class="bi bi-plus-lg"></i> Buat Pengajuan
        </a>
    </div>
</div>

@if ($pengajuans->isEmpty())
<div class="card text-center p-5">
    <i class="bi bi-inbox display-3 text-success opacity-50"></i>
    <h2 class="h5 fw-bold mt-3">Belum ada pengajuan</h2>
    <p class="text-muted mb-0">Klik "Buat Pengajuan" untuk memulai.</p>
</div>
@else
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 tabel-pengajuan">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Pengajuan</th>
                    <th>Tujuan</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($pengajuans as $item)
                <tr>
                    <td class="text-muted">{{ $pengajuans->firstItem() + $loop->index }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-3">
                            <div class="ikon-jenis">
                                <i class="bi {{ $item->jenis === 'observasi' ? 'bi-search' : 'bi-calendar-event' }}"></i>
                            </div>
                            <div>
                                <div class="fw-semibold">{{ $item->judul }}</div>
                                <small class="text-muted">Surat Izin {{ ucfirst($item->jenis) }}</small>
                            </div>
                        </div>
                    </td>
                    <td>{{ $item->tujuan }}</td>
                    <td class="text-nowrap">
                        {{ $item->tanggal_mulai->format('d/m/Y') }}
                        &ndash;
                        {{ $item->tanggal_selesai->format('d/m/Y') }}
                    </td>
                    <td>
                        <span class="badge rounded-pill px-3 py-2 {{ $item->badgeClass() }}">{{ $item->status }}</span>
                    </td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('mahasiswa.pengajuan.show', $item) }}"
                            class="btn btn-sm btn-outline-success"><i class="bi bi-eye"></i> Detail</a>

                        @if ($item->status === 'Perlu Revisi')
                        <a href="{{ route('mahasiswa.pengajuan.edit', $item) }}"
                            class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i> Revisi</a>
                        @endif

                        @if ($item->status === 'Disetujui')
                        <a href="{{ route('mahasiswa.pengajuan.surat', $item) }}"
                            class="btn btn-sm btn-success"><i class="bi bi-download"></i> PDF</a>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $pengajuans->links('pagination::bootstrap-5') }}
</div>
@endif
@endsection
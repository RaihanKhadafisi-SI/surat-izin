@extends('layouts.surat')

@section('title', 'Dashboard Admin')

@section('content')
<h4 class="mb-3">Dashboard Admin Prodi</h4>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card h-100">
            <div class="card-body">
                <div class="text-muted small">Total Pengajuan</div>
                <div class="fs-2 fw-bold">{{ $total }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card h-100 border-start border-4 border-primary">
            <div class="card-body">
                <div class="text-muted small">Menunggu Verifikasi</div>
                <div class="fs-2 fw-bold">{{ $jumlahPerStatus['Diajukan'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card h-100 border-start border-4 border-warning">
            <div class="card-body">
                <div class="text-muted small">Perlu Revisi</div>
                <div class="fs-2 fw-bold">{{ $jumlahPerStatus['Perlu Revisi'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card h-100 border-start border-4 border-info">
            <div class="card-body">
                <div class="text-muted small">Diverifikasi (di Pimpinan)</div>
                <div class="fs-2 fw-bold">{{ $jumlahPerStatus['Diverifikasi'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card h-100 border-start border-4 border-success">
            <div class="card-body">
                <div class="text-muted small">Disetujui</div>
                <div class="fs-2 fw-bold">{{ $jumlahPerStatus['Disetujui'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card h-100 border-start border-4 border-danger">
            <div class="card-body">
                <div class="text-muted small">Ditolak</div>
                <div class="fs-2 fw-bold">{{ $jumlahPerStatus['Ditolak'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card h-100">
            <div class="card-body">
                <div class="text-muted small">Izin Kegiatan</div>
                <div class="fs-2 fw-bold">{{ $totalKegiatan }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card h-100">
            <div class="card-body">
                <div class="text-muted small">Izin Observasi</div>
                <div class="fs-2 fw-bold">{{ $totalObservasi }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <strong>Pengajuan Terbaru</strong>
        <a href="{{ route('admin.pengajuan.index') }}" class="btn btn-sm btn-outline-success">Lihat Semua</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Mahasiswa</th>
                    <th>Jenis</th>
                    <th>Judul</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($terbaru as $item)
                    <tr>
                        <td>
                            {{ $item->user->name }}
                            <div class="small text-muted">{{ $item->user->nim }}</div>
                        </td>
                        <td>{{ ucfirst($item->jenis) }}</td>
                        <td>{{ $item->judul }}</td>
                        <td><span class="badge {{ $item->badgeClass() }}">{{ $item->status }}</span></td>
                        <td class="text-end">
                            <a href="{{ route('admin.pengajuan.show', $item) }}"
                               class="btn btn-sm btn-outline-success">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Belum ada pengajuan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
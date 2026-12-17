@extends('layouts.surat')

@section('title', 'Detail Pengajuan')

@section('content')
@php
$posisi = match ($pengajuan->status) {
'Disetujui', 'Ditolak' => 3,
'Diverifikasi' => 2,
default => 1,
};
$langkah = [
1 => ['Diajukan', 'bi-send'],
2 => $pengajuan->status === 'Perlu Revisi' ? ['Perlu Revisi', 'bi-pencil'] : ['Diverifikasi', 'bi-clipboard-check'],
3 => $pengajuan->status === 'Ditolak' ? ['Ditolak', 'bi-x-lg'] : ['Disetujui', 'bi-check-lg'],
];
if ($pengajuan->status === 'Perlu Revisi') {
$posisi = 2;
}
$warna = match ($pengajuan->status) {
'Perlu Revisi' => '#d39e00',
'Ditolak' => '#dc3545',
default => '#157347',
};
@endphp

<style>
    .alur {
        display: flex;
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .alur li {
        flex: 1;
        text-align: center;
        position: relative;
        color: #8a9590;
        font-weight: 600;
        font-size: .9rem;
    }

    .alur li::before {
        content: "";
        position: absolute;
        top: 1.25rem;
        right: 50%;
        width: 100%;
        height: 3px;
        background: #e1e7e4;
    }

    .alur li:first-child::before {
        display: none;
    }

    .alur .titik {
        position: relative;
        z-index: 1;
        width: 2.6rem;
        height: 2.6rem;
        margin: 0 auto .4rem;
        border-radius: 50%;
        background: #e1e7e4;
        display: grid;
        place-items: center;
        font-size: 1.1rem;
    }

    .alur li.selesai {
        color: var(--warna);
    }

    .alur li.selesai::before,
    .alur li.selesai .titik {
        background: var(--warna);
        color: #fff;
    }

    .info {
        display: flex;
        gap: .85rem;
    }

    .info small {
        display: block;
        color: #6c757d;
    }

    .info span {
        overflow-wrap: anywhere;
    }

    .riwayat {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .riwayat li {
        position: relative;
        padding: 0 0 1.25rem 1.5rem;
        border-left: 2px solid #cfe3d9;
    }

    .riwayat li:last-child {
        border-color: transparent;
        padding-bottom: 0;
    }

    .riwayat li::before {
        content: "";
        position: absolute;
        left: -7px;
        top: .3rem;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: var(--hijau);
    }
</style>

<a href="{{ route('mahasiswa.pengajuan.index') }}" class="btn btn-link text-success text-decoration-none px-0 mb-2">
    <i class="bi bi-arrow-left"></i> Kembali ke Pengajuan Saya
</a>

<div class="card hero mb-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="d-flex align-items-center gap-3">
            <div class="hero-ikon">
                <i class="bi {{ $pengajuan->jenis === 'observasi' ? 'bi-search' : 'bi-calendar-event' }}"></i>
            </div>
            <div>
                <p class="mb-1 opacity-75">Surat Izin {{ ucfirst($pengajuan->jenis) }}</p>
                <h1 class="h4 fw-bold mb-0">{{ $pengajuan->judul }}</h1>
            </div>
        </div>
        <span class="badge rounded-pill fs-6 px-3 py-2 border border-light {{ $pengajuan->badgeClass() }}">{{ $pengajuan->status }}</span>
    </div>
</div>

<div class="card mb-3">
    <div class="card-body py-4">
        <ol class="alur" style="--warna: {{ $warna }}">
            @foreach ($langkah as $nomor => [$nama, $ikon])
            <li class="{{ $nomor <= $posisi ? 'selesai' : '' }}">
                <div class="titik"><i class="bi {{ $ikon }}"></i></div>
                {{ $nama }}
            </li>
            @endforeach
        </ol>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-body p-4">
                <div class="row g-4">
                    <div class="col-md-6 info">
                        <div class="ikon-jenis"><i class="bi bi-building"></i></div>
                        <span><small>Tujuan / Instansi</small>{{ $pengajuan->tujuan }}</span>
                    </div>
                    <div class="col-md-6 info">
                        <div class="ikon-jenis"><i class="bi bi-calendar-range"></i></div>
                        <span><small>Tanggal Pelaksanaan</small>{{ $pengajuan->tanggal_mulai->format('d/m/Y') }} &ndash; {{ $pengajuan->tanggal_selesai->format('d/m/Y') }}</span>
                    </div>
                    <div class="col-md-6 info">
                        <div class="ikon-jenis"><i class="bi bi-clock"></i></div>
                        <span><small>Diajukan pada</small>{{ $pengajuan->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                    @if ($pengajuan->nomor_surat)
                    <div class="col-md-6 info">
                        <div class="ikon-jenis"><i class="bi bi-hash"></i></div>
                        <span><small>Nomor Surat</small>{{ $pengajuan->nomor_surat }}</span>
                    </div>
                    @endif
                    <div class="col-12 info">
                        <div class="ikon-jenis"><i class="bi bi-text-paragraph"></i></div>
                        <span><small>Deskripsi</small>{{ $pengajuan->deskripsi ?: '-' }}</span>
                    </div>
                </div>
            </div>
        </div>

        @if ($pengajuan->status === 'Perlu Revisi' && $pengajuan->catatan_admin)
        <div class="alert alert-warning">
            <strong>Catatan revisi dari Admin Prodi:</strong><br>
            {{ $pengajuan->catatan_admin }}
        </div>
        @endif

        @if ($pengajuan->status === 'Ditolak' && $pengajuan->catatan_pimpinan)
        <div class="alert alert-danger">
            <strong>Alasan penolakan dari Pimpinan:</strong><br>
            {{ $pengajuan->catatan_pimpinan }}
        </div>
        @endif

        @if ($pengajuan->status === 'Perlu Revisi')
        <a href="{{ route('mahasiswa.pengajuan.edit', $pengajuan) }}" class="btn btn-warning mb-3">
            <i class="bi bi-pencil-square"></i> Perbaiki Pengajuan
        </a>
        @endif

        @if ($pengajuan->status === 'Disetujui')
        <div class="alert alert-success d-flex justify-content-between align-items-center">
            <span>Pengajuan Anda telah disetujui. Surat sudah bisa diunduh.</span>
            <a href="{{ route('mahasiswa.pengajuan.surat', $pengajuan) }}" class="btn btn-success">
                <i class="bi bi-download"></i> Unduh Surat (PDF)
            </a>
        </div>
        @endif

        <div class="card">
            <div class="card-header bg-white"><strong><i class="bi bi-paperclip text-success"></i> Lampiran</strong></div>
            <ul class="list-group list-group-flush">
                @forelse ($pengajuan->lampirans as $lampiran)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <span class="text-break me-2"><i class="bi bi-file-earmark-text text-success"></i> {{ $lampiran->nama_file }}</span>
                    <a href="{{ route('lampiran.unduh', $lampiran) }}" class="btn btn-sm btn-outline-success">
                        <i class="bi bi-download"></i> Unduh
                    </a>
                </li>
                @empty
                <li class="list-group-item text-muted">Tidak ada lampiran.</li>
                @endforelse
            </ul>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header bg-white"><strong><i class="bi bi-clock-history text-success"></i> Riwayat Status</strong></div>
            <div class="card-body">
                <ul class="riwayat">
                    @foreach ($pengajuan->riwayats as $riwayat)
                    <li>
                        <strong class="d-block">{{ $riwayat->status }}</strong>
                        <div class="small text-muted">{{ $riwayat->created_at->format('d/m/Y H:i') }} &middot; {{ $riwayat->user->name }}</div>
                        @if ($riwayat->catatan)
                        <div class="small mt-1">{{ $riwayat->catatan }}</div>
                        @endif
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
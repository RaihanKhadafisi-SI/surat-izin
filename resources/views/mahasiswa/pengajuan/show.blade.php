@extends('layouts.surat')

@section('title', 'Detail Pengajuan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Detail Pengajuan</h4>
    <a href="{{ route('mahasiswa.pengajuan.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <span class="badge bg-secondary mb-2">{{ ucfirst($pengajuan->jenis) }}</span>
                        <h5 class="mb-0">{{ $pengajuan->judul }}</h5>
                    </div>
                    <span class="badge fs-6 {{ $pengajuan->badgeClass() }}">{{ $pengajuan->status }}</span>
                </div>

                <dl class="row mb-0">
                    <dt class="col-sm-4">Tujuan / Instansi</dt>
                    <dd class="col-sm-8">{{ $pengajuan->tujuan }}</dd>

                    <dt class="col-sm-4">Tanggal Pelaksanaan</dt>
                    <dd class="col-sm-8">
                        {{ $pengajuan->tanggal_mulai->format('d/m/Y') }}
                        &ndash;
                        {{ $pengajuan->tanggal_selesai->format('d/m/Y') }}
                    </dd>

                    <dt class="col-sm-4">Deskripsi</dt>
                    <dd class="col-sm-8">{{ $pengajuan->deskripsi ?: '-' }}</dd>

                    <dt class="col-sm-4">Diajukan pada</dt>
                    <dd class="col-sm-8">{{ $pengajuan->created_at->format('d/m/Y H:i') }}</dd>

                    @if ($pengajuan->nomor_surat)
                        <dt class="col-sm-4">Nomor Surat</dt>
                        <dd class="col-sm-8">{{ $pengajuan->nomor_surat }}</dd>
                    @endif
                </dl>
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
            <div class="card-header bg-white"><strong>Lampiran</strong></div>
            <ul class="list-group list-group-flush">
                @forelse ($pengajuan->lampirans as $lampiran)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-paperclip"></i> {{ $lampiran->nama_file }}</span>
                        <a href="{{ route('lampiran.unduh', $lampiran) }}" class="btn btn-sm btn-outline-success">
                            Unduh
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
            <div class="card-header bg-white"><strong>Riwayat Status</strong></div>
            <ul class="list-group list-group-flush">
                @foreach ($pengajuan->riwayats as $riwayat)
                    <li class="list-group-item">
                        <div class="d-flex justify-content-between">
                            <strong>{{ $riwayat->status }}</strong>
                            <small class="text-muted">{{ $riwayat->created_at->format('d/m/Y H:i') }}</small>
                        </div>
                        <div class="small text-muted">oleh {{ $riwayat->user->name }}</div>
                        @if ($riwayat->catatan)
                            <div class="small mt-1">{{ $riwayat->catatan }}</div>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
@endsection
@extends('layouts.surat')

@section('title', 'Detail Pengajuan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Detail Pengajuan</h4>
    <a href="{{ route('admin.pengajuan.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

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
                    <dt class="col-sm-4">Mahasiswa</dt>
                    <dd class="col-sm-8">{{ $pengajuan->user->name }}</dd>

                    <dt class="col-sm-4">NIM</dt>
                    <dd class="col-sm-8">{{ $pengajuan->user->nim ?: '-' }}</dd>

                    <dt class="col-sm-4">Program Studi</dt>
                    <dd class="col-sm-8">{{ $pengajuan->user->prodi ?: '-' }}</dd>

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
                </dl>
            </div>
        </div>

        <div class="card mb-3">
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

        @if ($pengajuan->status === 'Diajukan')
            <div class="card">
                <div class="card-header bg-white"><strong>Tindakan Admin</strong></div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.pengajuan.verifikasi', $pengajuan) }}" class="mb-4">
                        @csrf
                        <label for="catatan_verifikasi" class="form-label">Catatan verifikasi (opsional)</label>
                        <textarea name="catatan" id="catatan_verifikasi" rows="2" class="form-control mb-2"></textarea>
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-check-circle"></i> Verifikasi dan Teruskan ke Pimpinan
                        </button>
                    </form>

                    <hr>

                    <form method="POST" action="{{ route('admin.pengajuan.revisi', $pengajuan) }}">
                        @csrf
                        <label for="catatan_revisi" class="form-label">Catatan revisi (wajib diisi)</label>
                        <textarea name="catatan" id="catatan_revisi" rows="3" class="form-control mb-2"
                                  placeholder="Jelaskan bagian yang perlu diperbaiki mahasiswa" required></textarea>
                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-arrow-counterclockwise"></i> Kembalikan untuk Revisi
                        </button>
                    </form>
                </div>
            </div>
        @endif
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
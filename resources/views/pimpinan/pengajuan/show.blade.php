@extends('layouts.surat')

@section('title', 'Tinjau Pengajuan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Tinjau Pengajuan</h4>
    <a href="{{ route('pimpinan.pengajuan.index') }}" class="btn btn-outline-secondary btn-sm">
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

                    @if ($pengajuan->catatan_admin)
                        <dt class="col-sm-4">Catatan Admin</dt>
                        <dd class="col-sm-8">{{ $pengajuan->catatan_admin }}</dd>
                    @endif

                    @if ($pengajuan->nomor_surat)
                        <dt class="col-sm-4">Nomor Surat</dt>
                        <dd class="col-sm-8">{{ $pengajuan->nomor_surat }}</dd>
                    @endif

                    @if ($pengajuan->catatan_pimpinan)
                        <dt class="col-sm-4">Catatan Pimpinan</dt>
                        <dd class="col-sm-8">{{ $pengajuan->catatan_pimpinan }}</dd>
                    @endif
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

        @if ($pengajuan->status === 'Diverifikasi')
            <div class="card">
                <div class="card-header bg-white"><strong>Keputusan Pimpinan</strong></div>
                <div class="card-body">
                    <form method="POST" action="{{ route('pimpinan.pengajuan.setujui', $pengajuan) }}" class="mb-4">
                        @csrf
                        <label for="catatan_setuju" class="form-label">Catatan persetujuan (opsional)</label>
                        <textarea name="catatan" id="catatan_setuju" rows="2" class="form-control mb-2"></textarea>
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-check-circle"></i> Setujui
                        </button>
                    </form>

                    <hr>

                    <form method="POST" action="{{ route('pimpinan.pengajuan.tolak', $pengajuan) }}">
                        @csrf
                        <label for="catatan_tolak" class="form-label">Alasan penolakan (wajib diisi)</label>
                        <textarea name="catatan" id="catatan_tolak" rows="3" class="form-control mb-2"
                                  placeholder="Jelaskan alasan pengajuan ditolak" required></textarea>
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-x-circle"></i> Tolak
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
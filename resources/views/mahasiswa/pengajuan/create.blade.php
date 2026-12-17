@extends('layouts.surat')

@section('title', 'Buat Pengajuan')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="hero d-flex align-items-center gap-3">
                <div class="hero-ikon"><i class="bi bi-envelope-paper"></i></div>
                <div>
                    <h1 class="h4 fw-bold mb-1">Buat Pengajuan Surat Izin</h1>
                    <p class="mb-0 opacity-75">Lengkapi data berikut, lalu kirim untuk diverifikasi Admin Prodi.</p>
                </div>
            </div>
            <div class="card-body p-4">

                @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Periksa kembali isian Anda:</strong>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form method="POST" action="{{ route('mahasiswa.pengajuan.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="judul-bagian"><span class="nomor">1</span> Jenis Surat</div>

                    <div class="row g-3 mb-4" role="radiogroup" aria-label="Jenis Surat">
                        <div class="col-md-6">
                            <input type="radio" class="btn-check" name="jenis" id="jenis_kegiatan" value="kegiatan" required @checked(old('jenis')==='kegiatan' )>
                            <label class="pilihan" for="jenis_kegiatan">
                                <i class="bi bi-calendar-event"></i>
                                <span><strong class="d-block">Surat Izin Kegiatan</strong><small class="text-muted">Untuk acara atau kegiatan mahasiswa</small></span>
                            </label>
                        </div>
                        <div class="col-md-6">
                            <input type="radio" class="btn-check" name="jenis" id="jenis_observasi" value="observasi" required @checked(old('jenis')==='observasi' )>
                            <label class="pilihan" for="jenis_observasi">
                                <i class="bi bi-search"></i>
                                <span><strong class="d-block">Surat Izin Observasi</strong><small class="text-muted">Untuk pengamatan di instansi</small></span>
                            </label>
                        </div>
                    </div>

                    <div class="judul-bagian"><span class="nomor">2</span> Detail Kegiatan</div>

                    <div class="mb-3">
                        <label for="judul" class="form-label">Judul / Nama Kegiatan</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-pencil-square"></i></span>
                            <input type="text" name="judul" id="judul" class="form-control"
                                value="{{ old('judul') }}" placeholder="Contoh: Observasi Pembelajaran di SMA" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="tujuan" class="form-label">Tujuan / Instansi</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-building"></i></span>
                            <input type="text" name="tujuan" id="tujuan" class="form-control"
                                placeholder="Contoh: Kepala Dinas Pendidikan Kota Batusangkar"
                                value="{{ old('tujuan') }}" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="tanggal_mulai" class="form-label">Tanggal Mulai</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-calendar-check"></i></span>
                                <input type="date" name="tanggal_mulai" id="tanggal_mulai" class="form-control"
                                    value="{{ old('tanggal_mulai') }}" required>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="tanggal_selesai" class="form-label">Tanggal Selesai</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-calendar-x"></i></span>
                                <input type="date" name="tanggal_selesai" id="tanggal_selesai" class="form-control"
                                    value="{{ old('tanggal_selesai') }}" required>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi (opsional)</label>
                        <textarea name="deskripsi" id="deskripsi" rows="4" class="form-control"
                            placeholder="Jelaskan singkat maksud dan keperluan kegiatan/observasi">{{ old('deskripsi') }}</textarea>
                    </div>

                    <div class="judul-bagian mt-4"><span class="nomor">3</span> Lampiran</div>

                    <div class="unggah mb-4">
                        <label for="lampiran" class="form-label"><i class="bi bi-cloud-arrow-up"></i> Berkas pendukung</label>
                        <input type="file" name="lampiran[]" id="lampiran" class="form-control" multiple required>
                        <div class="form-text">
                            Maksimal 5 file, tiap file maksimal 2 MB. Format: PDF, JPG, PNG, DOC, DOCX.
                        </div>
                    </div>

                    <div class="d-flex justify-content-between border-top pt-4">
                        <a href="{{ route('mahasiswa.pengajuan.index') }}" class="btn btn-outline-secondary btn-lg">Batal</a>
                        <button type="submit" class="btn btn-success btn-lg px-4">
                            <i class="bi bi-send"></i> Kirim Pengajuan
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
<script>
    // tanggal selesai tidak boleh sebelum tanggal mulai
    const mulai = document.getElementById('tanggal_mulai');
    const selesai = document.getElementById('tanggal_selesai');
    const batasi = () => selesai.min = mulai.value;
    mulai.addEventListener('change', batasi);
    batasi();
</script>
@endsection
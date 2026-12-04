@extends('layouts.surat')

@section('title', 'Buat Pengajuan')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">Buat Pengajuan Surat Izin</h5>
            </div>
            <div class="card-body">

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

                    <div class="mb-3">
                        <label for="jenis" class="form-label">Jenis Surat</label>
                        <select name="jenis" id="jenis" class="form-select" required>
                            <option value="">-- Pilih jenis surat --</option>
                            <option value="kegiatan" @selected(old('jenis') === 'kegiatan')>Surat Izin Kegiatan</option>
                            <option value="observasi" @selected(old('jenis') === 'observasi')>Surat Izin Observasi</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="judul" class="form-label">Judul / Nama Kegiatan</label>
                        <input type="text" name="judul" id="judul" class="form-control"
                               value="{{ old('judul') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="tujuan" class="form-label">Tujuan / Instansi</label>
                        <input type="text" name="tujuan" id="tujuan" class="form-control"
                               placeholder="Contoh: Kepala Dinas Pendidikan Kota Batusangkar"
                               value="{{ old('tujuan') }}" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="tanggal_mulai" class="form-label">Tanggal Mulai</label>
                            <input type="date" name="tanggal_mulai" id="tanggal_mulai" class="form-control"
                                   value="{{ old('tanggal_mulai') }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="tanggal_selesai" class="form-label">Tanggal Selesai</label>
                            <input type="date" name="tanggal_selesai" id="tanggal_selesai" class="form-control"
                                   value="{{ old('tanggal_selesai') }}" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi (opsional)</label>
                        <textarea name="deskripsi" id="deskripsi" rows="4" class="form-control"
                                  placeholder="Jelaskan singkat maksud dan keperluan kegiatan/observasi">{{ old('deskripsi') }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label for="lampiran" class="form-label">Lampiran</label>
                        <input type="file" name="lampiran[]" id="lampiran" class="form-control" multiple required>
                        <div class="form-text">
                            Maksimal 5 file, tiap file maksimal 2 MB. Format: PDF, JPG, PNG, DOC, DOCX.
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('mahasiswa.pengajuan.index') }}" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-send"></i> Kirim Pengajuan
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection
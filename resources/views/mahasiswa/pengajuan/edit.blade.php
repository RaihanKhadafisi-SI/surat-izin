@extends('layouts.surat')

@section('title', 'Perbaiki Pengajuan')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">

        @if ($pengajuan->catatan_admin)
            <div class="alert alert-warning">
                <strong>Catatan revisi dari Admin Prodi:</strong><br>
                {{ $pengajuan->catatan_admin }}
            </div>
        @endif

        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">Perbaiki Pengajuan</h5>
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

                <form method="POST" action="{{ route('mahasiswa.pengajuan.update', $pengajuan) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="jenis" class="form-label">Jenis Surat</label>
                        <select name="jenis" id="jenis" class="form-select" required>
                            <option value="kegiatan" @selected(old('jenis', $pengajuan->jenis) === 'kegiatan')>Surat Izin Kegiatan</option>
                            <option value="observasi" @selected(old('jenis', $pengajuan->jenis) === 'observasi')>Surat Izin Observasi</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="judul" class="form-label">Judul / Nama Kegiatan</label>
                        <input type="text" name="judul" id="judul" class="form-control"
                               value="{{ old('judul', $pengajuan->judul) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="tujuan" class="form-label">Tujuan / Instansi</label>
                        <input type="text" name="tujuan" id="tujuan" class="form-control"
                               value="{{ old('tujuan', $pengajuan->tujuan) }}" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="tanggal_mulai" class="form-label">Tanggal Mulai</label>
                            <input type="date" name="tanggal_mulai" id="tanggal_mulai" class="form-control"
                                   value="{{ old('tanggal_mulai', $pengajuan->tanggal_mulai->format('Y-m-d')) }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="tanggal_selesai" class="form-label">Tanggal Selesai</label>
                            <input type="date" name="tanggal_selesai" id="tanggal_selesai" class="form-control"
                                   value="{{ old('tanggal_selesai', $pengajuan->tanggal_selesai->format('Y-m-d')) }}" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi (opsional)</label>
                        <textarea name="deskripsi" id="deskripsi" rows="4"
                                  class="form-control">{{ old('deskripsi', $pengajuan->deskripsi) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Lampiran saat ini</label>
                        <ul class="list-group">
                            @forelse ($pengajuan->lampirans as $lampiran)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span><i class="bi bi-paperclip"></i> {{ $lampiran->nama_file }}</span>
                                    <a href="{{ route('lampiran.unduh', $lampiran) }}"
                                       class="btn btn-sm btn-outline-success">Unduh</a>
                                </li>
                            @empty
                                <li class="list-group-item text-muted">Tidak ada lampiran.</li>
                            @endforelse
                        </ul>
                    </div>

                    <div class="mb-4">
                        <label for="lampiran" class="form-label">Tambah Lampiran Baru (opsional)</label>
                        <input type="file" name="lampiran[]" id="lampiran" class="form-control" multiple>
                        <div class="form-text">
                            Maksimal 5 file, tiap file maksimal 2 MB. Format: PDF, JPG, PNG, DOC, DOCX.
                            Lampiran lama tidak terhapus.
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('mahasiswa.pengajuan.show', $pengajuan) }}"
                           class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-send"></i> Ajukan Ulang
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection
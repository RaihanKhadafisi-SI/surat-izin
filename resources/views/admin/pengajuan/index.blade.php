@extends('layouts.surat')

@section('title', 'Rekap Pengajuan')

@section('content')
<h4 class="mb-3">Rekap Pengajuan</h4>

<div class="card mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.pengajuan.index') }}" class="row g-2">
            <div class="col-md-5">
                <input type="text" name="q" class="form-control"
                       placeholder="Cari judul, tujuan, nama, atau NIM..."
                       value="{{ request('q') }}">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    @foreach (['Diajukan', 'Perlu Revisi', 'Diverifikasi', 'Disetujui', 'Ditolak'] as $s)
                        <option value="{{ $s }}" @selected(request('status') === $s)>{{ $s }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="jenis" class="form-select">
                    <option value="">Semua Jenis</option>
                    <option value="kegiatan" @selected(request('jenis') === 'kegiatan')>Kegiatan</option>
                    <option value="observasi" @selected(request('jenis') === 'observasi')>Observasi</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-success flex-fill">
                    <i class="bi bi-search"></i> Cari
                </button>
                <a href="{{ route('admin.pengajuan.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Mahasiswa</th>
                    <th>Jenis</th>
                    <th>Judul</th>
                    <th>Tujuan</th>
                    <th>Diajukan</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pengajuans as $item)
                    <tr>
                        <td>{{ $pengajuans->firstItem() + $loop->index }}</td>
                        <td>
                            {{ $item->user->name }}
                            <div class="small text-muted">{{ $item->user->nim }}</div>
                        </td>
                        <td>{{ ucfirst($item->jenis) }}</td>
                        <td>{{ $item->judul }}</td>
                        <td>{{ $item->tujuan }}</td>
                        <td class="text-nowrap">{{ $item->created_at->format('d/m/Y') }}</td>
                        <td><span class="badge {{ $item->badgeClass() }}">{{ $item->status }}</span></td>
                        <td class="text-end">
                            <a href="{{ route('admin.pengajuan.show', $item) }}"
                               class="btn btn-sm btn-outline-success">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">
                            Tidak ada pengajuan yang sesuai.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $pengajuans->links() }}
</div>
@endsection
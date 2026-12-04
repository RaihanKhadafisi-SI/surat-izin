@extends('layouts.surat')

@section('title', 'Persetujuan Pengajuan')

@section('content')
<h4 class="mb-3">Persetujuan Pengajuan</h4>

<ul class="nav nav-pills mb-3">
    <li class="nav-item">
        <a class="nav-link {{ $status === 'Diverifikasi' ? 'active bg-success' : 'text-success' }}"
           href="{{ route('pimpinan.pengajuan.index', ['status' => 'Diverifikasi']) }}">
            Menunggu Keputusan
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ $status === 'Disetujui' ? 'active bg-success' : 'text-success' }}"
           href="{{ route('pimpinan.pengajuan.index', ['status' => 'Disetujui']) }}">
            Disetujui
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ $status === 'Ditolak' ? 'active bg-success' : 'text-success' }}"
           href="{{ route('pimpinan.pengajuan.index', ['status' => 'Ditolak']) }}">
            Ditolak
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ $status === 'semua' ? 'active bg-success' : 'text-success' }}"
           href="{{ route('pimpinan.pengajuan.index', ['status' => 'semua']) }}">
            Semua
        </a>
    </li>
</ul>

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
                        <td><span class="badge {{ $item->badgeClass() }}">{{ $item->status }}</span></td>
                        <td class="text-end">
                            <a href="{{ route('pimpinan.pengajuan.show', $item) }}"
                               class="btn btn-sm btn-outline-success">
                                {{ $item->status === 'Diverifikasi' ? 'Tinjau' : 'Detail' }}
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            Tidak ada pengajuan pada kategori ini.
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
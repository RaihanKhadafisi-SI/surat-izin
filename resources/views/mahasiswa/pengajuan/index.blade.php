@extends('layouts.surat')

@section('title', 'Pengajuan Saya')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Pengajuan Saya</h4>
    <a href="{{ route('mahasiswa.pengajuan.create') }}" class="btn btn-success">
        <i class="bi bi-plus-lg"></i> Buat Pengajuan
    </a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Jenis</th>
                    <th>Judul</th>
                    <th>Tujuan</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pengajuans as $item)
                    <tr>
                        <td>{{ $pengajuans->firstItem() + $loop->index }}</td>
                        <td>{{ ucfirst($item->jenis) }}</td>
                        <td>{{ $item->judul }}</td>
                        <td>{{ $item->tujuan }}</td>
                        <td class="text-nowrap">
                            {{ $item->tanggal_mulai->format('d/m/Y') }}
                            &ndash;
                            {{ $item->tanggal_selesai->format('d/m/Y') }}
                        </td>
                        <td>
                            <span class="badge {{ $item->badgeClass() }}">{{ $item->status }}</span>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('mahasiswa.pengajuan.show', $item) }}"
                               class="btn btn-sm btn-outline-success">Detail</a>

                            @if ($item->status === 'Perlu Revisi')
                                <a href="{{ route('mahasiswa.pengajuan.edit', $item) }}"
                                   class="btn btn-sm btn-warning">Revisi</a>
                            @endif

                            @if ($item->status === 'Disetujui')
                                <a href="{{ route('mahasiswa.pengajuan.surat', $item) }}"
                                   class="btn btn-sm btn-success">
                                    <i class="bi bi-download"></i> PDF
                                </a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            Belum ada pengajuan. Klik "Buat Pengajuan" untuk memulai.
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
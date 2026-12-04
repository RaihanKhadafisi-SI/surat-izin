<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use App\Models\RiwayatStatus;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PengajuanController extends Controller
{
    public function index(Request $request): View
    {
        $pengajuans = Pengajuan::where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return view('mahasiswa.pengajuan.index', compact('pengajuans'));
    }

    public function create(): View
    {
        return view('mahasiswa.pengajuan.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'jenis' => ['required', 'in:kegiatan,observasi'],
            'judul' => ['required', 'string', 'max:255'],
            'tujuan' => ['required', 'string', 'max:255'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'deskripsi' => ['nullable', 'string'],
            'lampiran' => ['required', 'array', 'max:5'],
            'lampiran.*' => ['file', 'mimes:pdf,jpg,jpeg,png,doc,docx', 'max:2048'],
        ]);

        $pengajuan = Pengajuan::create([
            'user_id' => $request->user()->id,
            'jenis' => $data['jenis'],
            'judul' => $data['judul'],
            'tujuan' => $data['tujuan'],
            'tanggal_mulai' => $data['tanggal_mulai'],
            'tanggal_selesai' => $data['tanggal_selesai'],
            'deskripsi' => $data['deskripsi'] ?? null,
            'status' => 'Diajukan',
        ]);

        $this->simpanLampiran($request, $pengajuan);

        RiwayatStatus::create([
            'pengajuan_id' => $pengajuan->id,
            'user_id' => $request->user()->id,
            'status' => 'Diajukan',
            'catatan' => 'Pengajuan dibuat oleh mahasiswa.',
        ]);

        return redirect()
            ->route('mahasiswa.pengajuan.show', $pengajuan)
            ->with('success', 'Pengajuan berhasil dikirim.');
    }

    public function show(Request $request, Pengajuan $pengajuan): View
    {
        $this->pastikanMilikSendiri($request, $pengajuan);

        $pengajuan->load(['lampirans', 'riwayats.user']);

        return view('mahasiswa.pengajuan.show', compact('pengajuan'));
    }

    public function edit(Request $request, Pengajuan $pengajuan): View
    {
        $this->pastikanMilikSendiri($request, $pengajuan);
        $this->pastikanBisaRevisi($pengajuan);

        $pengajuan->load('lampirans');

        return view('mahasiswa.pengajuan.edit', compact('pengajuan'));
    }

    public function update(Request $request, Pengajuan $pengajuan): RedirectResponse
    {
        $this->pastikanMilikSendiri($request, $pengajuan);
        $this->pastikanBisaRevisi($pengajuan);

        $data = $request->validate([
            'jenis' => ['required', 'in:kegiatan,observasi'],
            'judul' => ['required', 'string', 'max:255'],
            'tujuan' => ['required', 'string', 'max:255'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'deskripsi' => ['nullable', 'string'],
            'lampiran' => ['nullable', 'array', 'max:5'],
            'lampiran.*' => ['file', 'mimes:pdf,jpg,jpeg,png,doc,docx', 'max:2048'],
        ]);

        $pengajuan->update([
            'jenis' => $data['jenis'],
            'judul' => $data['judul'],
            'tujuan' => $data['tujuan'],
            'tanggal_mulai' => $data['tanggal_mulai'],
            'tanggal_selesai' => $data['tanggal_selesai'],
            'deskripsi' => $data['deskripsi'] ?? null,
            'status' => 'Diajukan',
        ]);

        $this->simpanLampiran($request, $pengajuan);

        RiwayatStatus::create([
            'pengajuan_id' => $pengajuan->id,
            'user_id' => $request->user()->id,
            'status' => 'Diajukan',
            'catatan' => 'Pengajuan diperbaiki dan diajukan ulang oleh mahasiswa.',
        ]);

        return redirect()
            ->route('mahasiswa.pengajuan.show', $pengajuan)
            ->with('success', 'Perbaikan berhasil diajukan ulang.');
    }

    public function surat(Request $request, Pengajuan $pengajuan)
    {
        $this->pastikanMilikSendiri($request, $pengajuan);

        if ($pengajuan->status !== 'Disetujui') {
            abort(403, 'Surat hanya bisa diunduh setelah pengajuan disetujui.');
        }

        $pengajuan->load('user');

        $pdf = Pdf::loadView('surat.template', compact('pengajuan'))
            ->setPaper('a4', 'portrait');

        $namaFile = 'Surat-Izin-'.Str::slug($pengajuan->judul).'.pdf';

        return $pdf->download($namaFile);
    }

    private function pastikanMilikSendiri(Request $request, Pengajuan $pengajuan): void
    {
        if ($pengajuan->user_id !== $request->user()->id) {
            abort(403, 'Anda tidak memiliki akses ke pengajuan ini.');
        }
    }

    private function pastikanBisaRevisi(Pengajuan $pengajuan): void
    {
        if ($pengajuan->status !== 'Perlu Revisi') {
            abort(403, 'Pengajuan hanya bisa diubah saat berstatus Perlu Revisi.');
        }
    }

    private function simpanLampiran(Request $request, Pengajuan $pengajuan): void
    {
        if (! $request->hasFile('lampiran')) {
            return;
        }

        foreach ($request->file('lampiran') as $file) {
            $path = $file->store('lampiran', 'local');

            $pengajuan->lampirans()->create([
                'nama_file' => $file->getClientOriginalName(),
                'path_file' => $path,
            ]);
        }
    }
}
<?php

namespace App\Http\Controllers\Pimpinan;

use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use App\Models\RiwayatStatus;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PengajuanController extends Controller
{
    public function index(Request $request): View
    {
        // Bawaan: tampilkan yang menunggu keputusan pimpinan
        $status = $request->input('status', 'Diverifikasi');

        $query = Pengajuan::with('user')->latest();

        if ($status === 'semua') {
            $query->whereIn('status', ['Diverifikasi', 'Disetujui', 'Ditolak']);
        } else {
            $query->where('status', $status);
        }

        $pengajuans = $query->paginate(10)->withQueryString();

        return view('pimpinan.pengajuan.index', compact('pengajuans', 'status'));
    }

    public function show(Pengajuan $pengajuan): View
    {
        $pengajuan->load(['user', 'lampirans', 'riwayats.user']);

        return view('pimpinan.pengajuan.show', compact('pengajuan'));
    }

    public function setujui(Request $request, Pengajuan $pengajuan): RedirectResponse
    {
        if ($pengajuan->status !== 'Diverifikasi') {
            return back()->with('error', 'Hanya pengajuan yang sudah diverifikasi admin yang bisa disetujui.');
        }

        $request->validate([
            'catatan' => ['nullable', 'string', 'max:1000'],
        ]);

        $pengajuan->update([
            'status' => 'Disetujui',
            'catatan_pimpinan' => $request->catatan,
            'nomor_surat' => $this->buatNomorSurat(),
            'tanggal_disetujui' => now()->toDateString(),
        ]);

        RiwayatStatus::create([
            'pengajuan_id' => $pengajuan->id,
            'user_id' => $request->user()->id,
            'status' => 'Disetujui',
            'catatan' => $request->catatan ?: 'Pengajuan disetujui pimpinan.',
        ]);

        return redirect()
            ->route('pimpinan.pengajuan.show', $pengajuan)
            ->with('success', 'Pengajuan disetujui. Surat otomatis tersedia untuk mahasiswa.');
    }

    public function tolak(Request $request, Pengajuan $pengajuan): RedirectResponse
    {
        if ($pengajuan->status !== 'Diverifikasi') {
            return back()->with('error', 'Hanya pengajuan yang sudah diverifikasi admin yang bisa ditolak.');
        }

        $request->validate([
            'catatan' => ['required', 'string', 'max:1000'],
        ], [
            'catatan.required' => 'Alasan penolakan wajib diisi.',
        ]);

        $pengajuan->update([
            'status' => 'Ditolak',
            'catatan_pimpinan' => $request->catatan,
        ]);

        RiwayatStatus::create([
            'pengajuan_id' => $pengajuan->id,
            'user_id' => $request->user()->id,
            'status' => 'Ditolak',
            'catatan' => $request->catatan,
        ]);

        return redirect()
            ->route('pimpinan.pengajuan.show', $pengajuan)
            ->with('success', 'Pengajuan ditolak dan catatan sudah dikirim ke mahasiswa.');
    }

    private function buatNomorSurat(): string
    {
        $tahun = now()->year;

        $urutan = Pengajuan::whereNotNull('nomor_surat')
            ->whereYear('tanggal_disetujui', $tahun)
            ->count() + 1;

        $bulanRomawi = [
            1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI',
            7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII',
        ][now()->month];

        return sprintf('%03d/SI/%s/%d', $urutan, $bulanRomawi, $tahun);
    }
}
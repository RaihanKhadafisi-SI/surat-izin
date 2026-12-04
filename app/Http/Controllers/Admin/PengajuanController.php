<?php

namespace App\Http\Controllers\Admin;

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
        $query = Pengajuan::with('user')->latest();

        if ($request->filled('q')) {
            $kata = $request->q;
            $query->where(function ($q) use ($kata) {
                $q->where('judul', 'like', "%{$kata}%")
                    ->orWhere('tujuan', 'like', "%{$kata}%")
                    ->orWhereHas('user', function ($u) use ($kata) {
                        $u->where('name', 'like', "%{$kata}%")
                            ->orWhere('nim', 'like', "%{$kata}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('jenis')) {
            $query->where('jenis', $request->jenis);
        }

        $pengajuans = $query->paginate(10)->withQueryString();

        return view('admin.pengajuan.index', compact('pengajuans'));
    }

    public function show(Pengajuan $pengajuan): View
    {
        $pengajuan->load(['user', 'lampirans', 'riwayats.user']);

        return view('admin.pengajuan.show', compact('pengajuan'));
    }

    public function verifikasi(Request $request, Pengajuan $pengajuan): RedirectResponse
    {
        if ($pengajuan->status !== 'Diajukan') {
            return back()->with('error', 'Hanya pengajuan berstatus Diajukan yang bisa diverifikasi.');
        }

        $request->validate([
            'catatan' => ['nullable', 'string', 'max:1000'],
        ]);

        $pengajuan->update([
            'status' => 'Diverifikasi',
            'catatan_admin' => $request->catatan,
        ]);

        RiwayatStatus::create([
            'pengajuan_id' => $pengajuan->id,
            'user_id' => $request->user()->id,
            'status' => 'Diverifikasi',
            'catatan' => $request->catatan ?: 'Berkas lengkap dan diverifikasi admin prodi.',
        ]);

        return redirect()
            ->route('admin.pengajuan.show', $pengajuan)
            ->with('success', 'Pengajuan berhasil diverifikasi dan diteruskan ke pimpinan.');
    }

    public function revisi(Request $request, Pengajuan $pengajuan): RedirectResponse
    {
        if ($pengajuan->status !== 'Diajukan') {
            return back()->with('error', 'Hanya pengajuan berstatus Diajukan yang bisa dikembalikan.');
        }

        $request->validate([
            'catatan' => ['required', 'string', 'max:1000'],
        ], [
            'catatan.required' => 'Catatan revisi wajib diisi.',
        ]);

        $pengajuan->update([
            'status' => 'Perlu Revisi',
            'catatan_admin' => $request->catatan,
        ]);

        RiwayatStatus::create([
            'pengajuan_id' => $pengajuan->id,
            'user_id' => $request->user()->id,
            'status' => 'Perlu Revisi',
            'catatan' => $request->catatan,
        ]);

        return redirect()
            ->route('admin.pengajuan.show', $pengajuan)
            ->with('success', 'Pengajuan dikembalikan ke mahasiswa untuk direvisi.');
    }
}
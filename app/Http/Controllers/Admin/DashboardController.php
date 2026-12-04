<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $statuses = ['Diajukan', 'Perlu Revisi', 'Diverifikasi', 'Disetujui', 'Ditolak'];

        $jumlahPerStatus = [];
        foreach ($statuses as $status) {
            $jumlahPerStatus[$status] = Pengajuan::where('status', $status)->count();
        }

        $total = Pengajuan::count();
        $totalKegiatan = Pengajuan::where('jenis', 'kegiatan')->count();
        $totalObservasi = Pengajuan::where('jenis', 'observasi')->count();

        $terbaru = Pengajuan::with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'jumlahPerStatus',
            'total',
            'totalKegiatan',
            'totalObservasi',
            'terbaru'
        ));
    }
}
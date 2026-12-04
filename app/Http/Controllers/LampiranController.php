<?php

namespace App\Http\Controllers;

use App\Models\Lampiran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LampiranController extends Controller
{
    public function unduh(Request $request, Lampiran $lampiran): StreamedResponse
    {
        $user = $request->user();

        // Mahasiswa hanya boleh mengunduh lampiran miliknya sendiri
        if ($user->isMahasiswa() && $lampiran->pengajuan->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki akses ke berkas ini.');
        }

        if (! Storage::disk('local')->exists($lampiran->path_file)) {
            abort(404, 'Berkas tidak ditemukan.');
        }

        return Storage::disk('local')->download($lampiran->path_file, $lampiran->nama_file);
    }
}
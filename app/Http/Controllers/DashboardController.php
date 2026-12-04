<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->isPimpinan()) {
            return redirect()->route('pimpinan.pengajuan.index');
        }

        return redirect()->route('mahasiswa.pengajuan.index');
    }
}
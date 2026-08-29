<?php

namespace App\Http\Controllers;

use App\Models\Riwayat;
use Illuminate\View\View;

class RiwayatController extends Controller
{
    public function index(): View
    {
        // Pastikan hanya admin yang bisa melihat log aktivitas global
        abort_unless(auth()->user()->role === 'admin', 403);

        $riwayat = Riwayat::with(['user', 'dokumen'])
            ->latest('created_at')
            ->paginate(15);

        return view('riwayat.index', compact('riwayat'));
    }

    public function show(Riwayat $riwayat): View
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $riwayat->load(['user', 'dokumen']);

        return view('riwayat.show', compact('riwayat'));
    }
}
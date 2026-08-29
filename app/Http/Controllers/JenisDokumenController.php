<?php

namespace App\Http\Controllers;

use App\Models\JenisDokumen;
use Illuminate\View\View;

class JenisDokumenController extends Controller
{
    public function index(): View
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        // Diubah dari 'dokumens' menjadi 'dokumen' sesuai nama relasi di Model
        $jenisDokumen = JenisDokumen::withCount('dokumen')->orderBy('nama')->get();

        return view('jenis-dokumen.index', compact('jenisDokumen'));
    }
}
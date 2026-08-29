<?php

namespace App\Http\Controllers;

use App\Models\Approval;
use App\Models\Dokumen;
use App\Models\SuratMasuk;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $totalDokumen = Dokumen::count();
        
        // Asumsi Dokumen Umum adalah dokumen yang bukan surat masuk/keluar
        $dokumenUmum = Dokumen::whereDoesntHave('suratMasuk')
            ->whereDoesntHave('suratKeluar')
            ->count();
            
        $suratMasuk = SuratMasuk::count();

        // Hanya hitung approval jika user adalah admin atau approver
        $approvalMenunggu = in_array($user->role, ['admin', 'approver'])
            ? Approval::where('status', 'menunggu')->count()
            : 0;

        // Mengambil 5 dokumen terbaru untuk tabel dashboard
        $dokumenTerbaru = Dokumen::with('jenisDokumen')
            ->latest('tanggal_dokumen')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalDokumen', 
            'dokumenUmum', 
            'suratMasuk', 
            'approvalMenunggu', 
            'dokumenTerbaru'
        ));
    }
}
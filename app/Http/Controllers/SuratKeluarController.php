<?php

namespace App\Http\Controllers;

use App\Models\Dokumen;
use App\Models\JenisDokumen;
use App\Models\SuratKeluar;
use App\Services\ApprovalDispatcher;
use App\Traits\LogsRiwayat;
use App\Traits\ManagesVersiDokumen;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;

class SuratKeluarController extends Controller
{
    use LogsRiwayat;
    use ManagesVersiDokumen;

    public function index(): View
    {
        abort_unless(in_array(auth()->user()->role, ['admin', 'pengguna']), 403);

        $suratKeluar = SuratKeluar::with('dokumen')
            ->latest('tanggal_surat')
            ->paginate(10);

        return view('surat-keluar.index', compact('suratKeluar'));
    }

    public function create(): View
    {
        abort_unless(in_array(auth()->user()->role, ['admin', 'pengguna']), 403);
        
        return view('surat-keluar.create');
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless(in_array(auth()->user()->role, ['admin', 'pengguna']), 403);

        $request->validate([
            'tanggal_surat' => 'required|date',
            'tujuan_surat' => 'required|string|max:255',
            'perihal' => 'required|string|max:255',
            'file_surat' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ]);

        $approvalWarning = null;

        DB::transaction(function () use ($request, &$approvalWarning) {
            $filePath = null;
            if ($request->hasFile('file_surat')) {
                $filePath = $request->file('file_surat')->store('dokumen/surat_keluar', 'public');
            }

            $jenisDokumen = JenisDokumen::firstOrCreate(
                ['nama' => 'Surat Keluar'],
                ['deskripsi' => 'Kategori otomatis untuk Surat Keluar', 'is_bawaan' => true]
            );

            $dokumen = Dokumen::create([
                'judul' => $request->perihal,
                'jenis_dokumen_id' => $jenisDokumen->id,
                'user_id' => auth()->id(),
                'tanggal_dokumen' => $request->tanggal_surat,
                'file_path' => $filePath,
                'status' => 'menunggu_approval', // Biasanya surat keluar butuh approval sebelum dikirim
            ]);

            $nomorSuratOtomatis = 'SK/' . date('Y/m/') . str_pad(SuratKeluar::count() + 1, 4, '0', STR_PAD_LEFT);

            SuratKeluar::create([
                'dokumen_id' => $dokumen->id,
                'nomor_surat' => $nomorSuratOtomatis,
                'tujuan_surat' => $request->tujuan_surat,
                'perihal' => $request->perihal,
                'tanggal_surat' => $request->tanggal_surat,
            ]);

            $this->catatRiwayat('Surat Keluar dibuat', $dokumen, "Perihal: {$request->perihal}");

            try {
                app(ApprovalDispatcher::class)->dispatchFor($dokumen);
            } catch (RuntimeException $e) {
                $approvalWarning = $e->getMessage();
            }
        });

        $message = 'Surat Keluar berhasil diajukan dan menunggu approval.';

        if ($approvalWarning) {
            return redirect()->route('surat-keluar.index')
                ->with('success', $message)
                ->with('warning', 'Namun: ' . $approvalWarning);
        }

        return redirect()->route('surat-keluar.index')->with('success', $message);
    }

    public function show(SuratKeluar $suratKeluar): View
    {
        abort_unless(in_array(auth()->user()->role, ['admin', 'pengguna']), 403);

        $suratKeluar->load('dokumen.uploader');

        return view('surat-keluar.show', compact('suratKeluar'));
    }

    public function edit(SuratKeluar $suratKeluar): View
    {
        abort_unless(in_array(auth()->user()->role, ['admin', 'pengguna']), 403);

        $suratKeluar->load('dokumen');

        return view('surat-keluar.edit', compact('suratKeluar'));
    }

    public function update(Request $request, SuratKeluar $suratKeluar): RedirectResponse
    {
        abort_unless(in_array(auth()->user()->role, ['admin', 'pengguna']), 403);

        $request->validate([
            'tanggal_surat' => 'required|date',
            'tujuan_surat' => 'required|string|max:255',
            'perihal' => 'required|string|max:255',
            'file_surat' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ]);

        DB::transaction(function () use ($request, $suratKeluar) {
            $filePath = $suratKeluar->dokumen->file_path ?? null;
            if ($request->hasFile('file_surat')) {
                if ($filePath) {
                    // Simpan file lama sebagai versi (FR-DOC-07) -- JANGAN dihapus dari storage.
                    $this->simpanVersiLama($suratKeluar->dokumen);
                }
                $filePath = $request->file('file_surat')->store('dokumen/surat_keluar', 'public');
            }

            $suratKeluar->dokumen->update([
                'judul' => $request->perihal,
                'tanggal_dokumen' => $request->tanggal_surat,
                'file_path' => $filePath,
            ]);

            $suratKeluar->update([
                'tujuan_surat' => $request->tujuan_surat,
                'perihal' => $request->perihal,
                'tanggal_surat' => $request->tanggal_surat,
            ]);

            $this->catatRiwayat('Surat Keluar diperbarui', $suratKeluar->dokumen);
        });

        return redirect()->route('surat-keluar.index')->with('success', 'Surat Keluar berhasil diperbarui.');
    }

    public function destroy(SuratKeluar $suratKeluar): RedirectResponse
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        DB::transaction(function () use ($suratKeluar) {
            $dokumen = $suratKeluar->dokumen;

            $this->catatRiwayat(
                'Surat Keluar dihapus',
                $dokumen,
                'Nomor surat: ' . $suratKeluar->nomor_surat . ', Perihal: ' . $suratKeluar->perihal
            );

            $suratKeluar->delete();
            if ($dokumen) {
                foreach ($dokumen->versiDokumen as $versi) {
                    Storage::disk('public')->delete($versi->file_path);
                }
                if ($dokumen->file_path) {
                    Storage::disk('public')->delete($dokumen->file_path);
                }
                $dokumen->delete();
            }
        });

        return redirect()->route('surat-keluar.index')->with('success', 'Surat Keluar berhasil dihapus.');
    }
}
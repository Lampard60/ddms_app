<?php

namespace App\Http\Controllers;

use App\Http\Requests\SuratMasukRequest;
use App\Models\SuratMasuk;
use App\Models\Dokumen;
use App\Models\JenisDokumen;
use App\Services\ApprovalDispatcher;
use App\Traits\LogsRiwayat;
use App\Traits\ManagesVersiDokumen;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use RuntimeException;

class SuratMasukController extends Controller
{
    use LogsRiwayat;
    use ManagesVersiDokumen;

    public function index(): View
    {
        abort_unless(in_array(auth()->user()->role, ['admin', 'pengguna']), 403);

        $suratMasuks = SuratMasuk::with('dokumen')
            ->latest('tanggal_diterima')
            ->paginate(10);

        return view('surat-masuk.index', compact('suratMasuks'));
    }

    public function create(): View
    {
        abort_unless(in_array(auth()->user()->role, ['admin', 'pengguna']), 403);
        
        return view('surat-masuk.create');
    }

    public function store(SuratMasukRequest $request): RedirectResponse
    {
        abort_unless(in_array(auth()->user()->role, ['admin', 'pengguna']), 403);

        $approvalWarning = null;

        DB::transaction(function () use ($request, &$approvalWarning) {
            // Upload file
            $filePath = null;
            if ($request->hasFile('file_surat')) {
                $filePath = $request->file('file_surat')->store('surat_masuk', 'public');
            }

            // Dapatkan ID Jenis Dokumen untuk Surat Masuk
            $jenisDokumen = JenisDokumen::firstOrCreate(
                ['nama' => 'Surat Masuk'],
                ['deskripsi' => 'Dokumen fisik/digital surat masuk', 'is_bawaan' => true]
            );

            // 1. Simpan ke tabel induk (Dokumen)
            $dokumen = Dokumen::create([
                'judul' => $request->perihal,
                'nomor_dokumen' => 'SM-' . date('Ymd') . '-' . Str::random(4),
                'jenis_dokumen_id' => $jenisDokumen->id,
                'user_id' => auth()->id(),
                'tanggal_dokumen' => $request->tanggal_surat,
                'deskripsi' => $request->catatan,
                'file_path' => $filePath,
                'status' => 'menunggu_approval', // Set status awal
            ]);

            // 2. Simpan ke tabel spesifik (Surat Masuk)
            SuratMasuk::create([
                'dokumen_id' => $dokumen->id,
                'nomor_surat' => $dokumen->nomor_dokumen, // Gunakan auto-generate
                'asal_surat' => $request->asal_surat,
                'perihal' => $request->perihal,
                'tanggal_diterima' => $request->tanggal_diterima,
            ]);

            $this->catatRiwayat('Surat Masuk dibuat', $dokumen, "Perihal: {$request->perihal}");

            // 3. Buat record approval supaya bisa muncul di antrean approver
            try {
                app(ApprovalDispatcher::class)->dispatchFor($dokumen);
            } catch (RuntimeException $e) {
                $approvalWarning = $e->getMessage();
            }
        });

        $message = 'Surat Masuk berhasil ditambahkan dan menunggu approval.';

        if ($approvalWarning) {
            return redirect()->route('surat-masuk.index')
                ->with('success', $message)
                ->with('warning', 'Namun: ' . $approvalWarning);
        }

        return redirect()->route('surat-masuk.index')->with('success', $message);
    }

    public function show(SuratMasuk $suratMasuk): View
    {
        abort_unless(in_array(auth()->user()->role, ['admin', 'pengguna']), 403);

        $suratMasuk->load('dokumen.uploader');

        return view('surat-masuk.show', compact('suratMasuk'));
    }

    public function edit(SuratMasuk $suratMasuk): View
    {
        abort_unless(in_array(auth()->user()->role, ['admin', 'pengguna']), 403);

        $suratMasuk->load('dokumen');

        return view('surat-masuk.edit', compact('suratMasuk'));
    }

    public function update(SuratMasukRequest $request, SuratMasuk $suratMasuk): RedirectResponse
    {
        abort_unless(in_array(auth()->user()->role, ['admin', 'pengguna']), 403);

        DB::transaction(function () use ($request, $suratMasuk) {
            $filePath = $suratMasuk->dokumen->file_path ?? null;
            if ($request->hasFile('file_surat')) {
                if ($filePath) {
                    // Simpan file lama sebagai versi (FR-DOC-07) -- JANGAN dihapus dari storage.
                    $this->simpanVersiLama($suratMasuk->dokumen);
                }
                $filePath = $request->file('file_surat')->store('surat_masuk', 'public');
            }

            $suratMasuk->dokumen->update([
                'judul' => $request->perihal,
                'tanggal_dokumen' => $request->tanggal_surat,
                'deskripsi' => $request->catatan,
                'file_path' => $filePath,
            ]);

            $suratMasuk->update([
                'asal_surat' => $request->asal_surat,
                'perihal' => $request->perihal,
                'tanggal_diterima' => $request->tanggal_diterima,
            ]);

            $this->catatRiwayat('Surat Masuk diperbarui', $suratMasuk->dokumen);
        });

        return redirect()->route('surat-masuk.index')->with('success', 'Surat Masuk berhasil diperbarui.');
    }

    public function destroy(SuratMasuk $suratMasuk): RedirectResponse
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        DB::transaction(function () use ($suratMasuk) {
            $dokumen = $suratMasuk->dokumen;

            $this->catatRiwayat(
                'Surat Masuk dihapus',
                $dokumen,
                'Nomor surat: ' . ($dokumen?->nomor_dokumen ?? '-') . ', Perihal: ' . $suratMasuk->perihal
            );

            $suratMasuk->delete();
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

        return redirect()->route('surat-masuk.index')->with('success', 'Surat Masuk berhasil dihapus.');
    }
}
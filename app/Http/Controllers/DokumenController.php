<?php

namespace App\Http\Controllers;

use App\Http\Requests\DokumenRequest;
use App\Models\Dokumen;
use App\Models\JenisDokumen;
use App\Models\VersiDokumen;
use App\Traits\ChecksDokumenAccess;
use App\Traits\LogsRiwayat;
use App\Traits\ManagesVersiDokumen;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class DokumenController extends Controller
{
    use ChecksDokumenAccess;
    use LogsRiwayat;
    use ManagesVersiDokumen;

    public function index(Request $request): View
    {
        $dokumen = Dokumen::with(['jenisDokumen', 'uploader'])
            ->when($request->filled('q'), fn ($q) => $q->where('judul', 'like', '%' . $request->q . '%'))
            ->when($request->filled('jenis'), fn ($q) => $q->whereHas('jenisDokumen', fn($query) => $query->where('nama', $request->jenis)))
            ->latest('tanggal_dokumen')
            ->paginate(8)
            ->withQueryString();

        return view('dokumen.index', [
            'dokumen' => $dokumen,
            'jenisDokumen' => JenisDokumen::orderBy('nama')->get(),
        ]);
    }

    public function create(): View
    {
        $jenisDokumen = JenisDokumen::orderBy('nama')->get();
        return view('dokumen.create', compact('jenisDokumen'));
    }

    public function store(DokumenRequest $request): RedirectResponse
    {
        $filePath = null;
        if ($request->hasFile('file_dokumen')) {
            $filePath = $request->file('file_dokumen')->store('dokumen/umum', 'public');
        }

        // Generate nomor dokumen otomatis (Opsional, sesuaikan dengan kebutuhan)
        $nomorDokumen = 'DOC/' . date('Y/m/') . str_pad(Dokumen::count() + 1, 4, '0', STR_PAD_LEFT);

        $dokumen = Dokumen::create([
            'judul' => $request->judul,
            'nomor_dokumen' => $nomorDokumen,
            'jenis_dokumen_id' => $request->jenis_dokumen_id,
            'user_id' => auth()->id(),
            'tanggal_dokumen' => $request->tanggal_dokumen ?? now(),
            'deskripsi' => $request->deskripsi,
            'file_path' => $filePath,
            'status' => 'aktif',
        ]);

        $this->catatRiwayat('Dokumen dibuat', $dokumen, "Judul: {$dokumen->judul}");

        return redirect()->route('dokumen.index')->with('success', 'Dokumen berhasil ditambahkan.');
    }

    public function show(Dokumen $dokumen): View
    {
        $dokumen->load(['jenisDokumen', 'uploader', 'approvals.approver', 'versiDokumen.pengunggah']);

        return view('dokumen.show', compact('dokumen'));
    }

    public function edit(Dokumen $dokumen): View
    {
        $jenisDokumen = JenisDokumen::orderBy('nama')->get();

        return view('dokumen.edit', compact('dokumen', 'jenisDokumen'));
    }

    public function update(DokumenRequest $request, Dokumen $dokumen): RedirectResponse
    {
        $filePath = $dokumen->file_path;
        if ($request->hasFile('file_dokumen')) {
            // Simpan file lama sebagai versi (FR-DOC-07) -- JANGAN dihapus dari storage.
            $this->simpanVersiLama($dokumen);
            $filePath = $request->file('file_dokumen')->store('dokumen/umum', 'public');
        }

        $dokumen->update([
            'judul' => $request->judul,
            'jenis_dokumen_id' => $request->jenis_dokumen_id,
            'tanggal_dokumen' => $request->tanggal_dokumen ?? $dokumen->tanggal_dokumen,
            'deskripsi' => $request->deskripsi,
            'file_path' => $filePath,
        ]);

        $this->catatRiwayat('Dokumen diperbarui', $dokumen, "Judul: {$dokumen->judul}");

        return redirect()->route('dokumen.index')->with('success', 'Dokumen berhasil diperbarui.');
    }

    public function destroy($id): RedirectResponse
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        // Cari dokumen secara manual berdasarkan ID yang dikirimkan.
        // fail() akan otomatis mengembalikan error 404 jika ID tidak ditemukan.
        $dokumen = Dokumen::findOrFail($id);

        try {
            DB::transaction(function () use ($dokumen) {
                // 1. Hapus semua riwayat yang terkait dengan dokumen ini
                $dokumen->riwayat()->delete();
                
                // 2. Hapus data approval terkait jika ada
                $dokumen->approvals()->delete();
                
                // 3. Hapus data surat masuk/keluar terkait jika dokumen ini adalah surat
                if ($dokumen->suratMasuk()->exists()) {
                    $dokumen->suratMasuk()->delete();
                }
                if ($dokumen->suratKeluar()->exists()) {
                    $dokumen->suratKeluar()->delete();
                }

                // 4. Hapus file fisik (versi lama) dari storage
                $versiLama = $dokumen->versiDokumen()->get();
                foreach ($versiLama as $versi) {
                    if ($versi->file_path) {
                        Storage::disk('public')->delete($versi->file_path);
                    }
                }
                $dokumen->versiDokumen()->delete();

                // 5. Hapus file fisik utama dari storage
                if ($dokumen->file_path) {
                    Storage::disk('public')->delete($dokumen->file_path);
                }
                
                // 6. Hapus data utama dokumen dari database
                $dokumen->delete();
            });

            // Catat aktivitas penghapusan ke riwayat global (tanpa mengikat ID dokumen karena sudah dihapus)
            $this->catatRiwayat('Dokumen dihapus', null, "Judul dokumen yang dihapus: {$dokumen->judul}");

            return redirect()->route('dokumen.index')->with('success', 'Dokumen berhasil dihapus beserta data terkait.');
        
        } catch (\Exception $e) {
            // Tangkap pesan error asli MySQL untuk debugging jika masih gagal
            return redirect()->route('dokumen.index')->with('error', 'Gagal menghapus dokumen: ' . $e->getMessage());
        }
    }

    /**
     * Unduh berkas versi terkini dari sebuah dokumen (FR-DOC-09).
     * Dilewatkan lewat controller (bukan link storage publik langsung) supaya
     * hak akses (Matriks Hak Akses 3.5) dan riwayat unduhan (FR-HIST-03) bisa ditegakkan.
     */
    public function download(Dokumen $dokumen)
    {
        abort_unless($this->bolehAksesDokumen($dokumen), 403);
        abort_if(! $dokumen->file_path, 404, 'Dokumen ini tidak memiliki berkas.');
        abort_unless(Storage::disk('public')->exists($dokumen->file_path), 404, 'Berkas tidak ditemukan di storage.');

        $this->catatRiwayat('Dokumen diunduh', $dokumen, "Judul: {$dokumen->judul}");

        return Storage::disk('public')->download($dokumen->file_path);
    }

    /**
     * Unduh berkas versi lawas (FR-DOC-07 / wireframe 5.10.2).
     */
    public function downloadVersi(Dokumen $dokumen, VersiDokumen $versi)
    {
        abort_unless($this->bolehAksesDokumen($dokumen), 403);
        abort_unless($versi->dokumen_id === $dokumen->id, 404);
        abort_unless(Storage::disk('public')->exists($versi->file_path), 404, 'Berkas versi tidak ditemukan di storage.');

        $this->catatRiwayat(
            'Versi dokumen diunduh',
            $dokumen,
            "Judul: {$dokumen->judul}, Versi {$versi->nomor_versi}"
        );

        return Storage::disk('public')->download($versi->file_path);
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Approval;
use App\Http\Requests\ApprovalRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ApprovalController extends Controller
{
    public function index(): View
    {
        abort_unless(in_array(auth()->user()->role, ['admin', 'approver']), 403);

        $approvals = Approval::with(['dokumen', 'approver'])
            ->latest()
            ->paginate(10);

        return view('approval.index', compact('approvals'));
    }

    public function show(Approval $approval): View
    {
        abort_unless(in_array(auth()->user()->role, ['admin', 'approver']), 403);
        
        $approval->load('dokumen.uploader');

        return view('approval.show', compact('approval'));
    }

    public function update(ApprovalRequest $request, Approval $approval): RedirectResponse
    {
        abort_unless(in_array(auth()->user()->role, ['admin', 'approver']), 403);

        DB::transaction(function () use ($request, $approval) {
            // Tentukan status dari tombol (approve/reject)
            $status = $request->action === 'approve' ? 'disetujui' : 'ditolak';

            // 1. Update tabel Approval
            $approval->update([
                'status' => $status,
                'catatan' => $request->catatan_approval,
                'tanggal_keputusan' => now(),
            ]);

            // 2. Update status pada tabel Dokumen induk
            $approval->dokumen->update([
                'status' => $status
            ]);
        });

        return redirect()->route('approval.index')->with('success', 'Keputusan dokumen berhasil disimpan.');
    }
}
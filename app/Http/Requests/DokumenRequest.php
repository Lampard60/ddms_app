<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DokumenRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Set true karena otorisasi biasanya di-handle middleware/controller
    }

    public function rules(): array
    {
        return [
            'judul' => 'required|string|max:255',
            'jenis_dokumen_id' => 'required|exists:jenis_dokumen,id',
            'tanggal_dokumen' => 'nullable|date',
            'deskripsi' => 'nullable|string',
            'file_dokumen' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240', // Max 10MB
        ];
    }
}
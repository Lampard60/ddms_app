<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('versi_dokumen', function (Blueprint $table) {
            $table->id('id_versi');
            $table->foreignId('dokumen_id')->constrained('dokumen')->cascadeOnDelete();
            $table->string('file_path');
            $table->unsignedInteger('nomor_versi');
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['dokumen_id', 'nomor_versi']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('versi_dokumen');
    }
};
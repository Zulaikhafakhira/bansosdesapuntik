<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengajuan_kriterias', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pengajuan_id')
                ->constrained('pengajuans')
                ->cascadeOnDelete();

            $table->foreignId('kriteria_id')
                ->constrained('kriterias')
                ->cascadeOnDelete();

            // Jawaban dari masyarakat
            $table->string('jawaban')->nullable();

            // Hasil pemeriksaan petugas
            $table->enum('verifikasi', [
                'Menunggu',
                'Sesuai',
                'Tidak Sesuai'
            ])->default('Menunggu');

            // Catatan petugas
            $table->text('catatan')->nullable();

            $table->timestamps();

            $table->unique([
                'pengajuan_id',
                'kriteria_id'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuan_kriterias');
    }
};
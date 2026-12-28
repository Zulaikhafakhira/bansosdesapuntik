<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengajuans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('penduduk_id')
                ->constrained('penduduks')
                ->cascadeOnDelete();

            $table->foreignId('jenis_bantuan_id')
                ->constrained('jenis_bantuans')
                ->cascadeOnDelete();

            $table->date('tanggal_pengajuan');

            $table->enum('status', [
                'Diajukan',
                'Diproses',
                'Diterima',
                'Ditolak'
            ])->default('Diajukan');

            $table->text('alasan')->nullable();
            $table->text('keterangan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuans');
    }
};
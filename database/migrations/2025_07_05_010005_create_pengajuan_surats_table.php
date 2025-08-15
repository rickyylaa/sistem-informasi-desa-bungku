<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pengajuan_surats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penduduk_id')->constrained('penduduks')->onDelete('cascade');
            $table->string('nomor_pengajuan')->nullable();
            $table->enum('jenis_surat', ['Surat Keterangan Domisili', 'Surat Keterangan Tidak Mampu', 'Surat Keterangan Usaha', 'Surat Keterangan Belum Menikah', 'Surat Keterangan Kematian']);
            $table->text('keperluan')->nullable();
            $table->timestamp('tanggal_pengajuan');
            $table->json('file_lampiran');
            $table->text('alasan')->nullable();
            $table->enum('status', ['Pending', 'Diproses', 'Dikonfirmasi', 'Ditolak', 'Selesai'])->default('Pending');
            $table->boolean('is_read')->default(false);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengajuan_surats');
    }
};

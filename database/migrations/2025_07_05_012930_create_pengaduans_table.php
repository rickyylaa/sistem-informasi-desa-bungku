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
        Schema::create('pengaduans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ditanggapi_oleh')->nullable()->constrained('admins')->onDelete('set null');
            $table->string('judul');
            $table->text('isi');
            $table->timestamp('tanggal_pengaduan');
            $table->json('lampiran')->nullable();
            $table->text('tanggapan')->nullable();
            $table->enum('status', ['Terkirim', 'Ditanggapi', 'Selesai'])->default('Terkirim');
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
        Schema::dropIfExists('pengaduans');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations. (Untuk membuat tabel)
     */
    public function up(): void
    {
        Schema::create('riwayat_pekerjaan', function (Blueprint $table) {
            $table->id();

            // 1. Kunci Asing (Foreign Key) untuk menghubungkan ke tabel 'alumni'
            $table->foreignId('alumni_id')->constrained('alumni')->onDelete('cascade'); 
            
            // 2. Data Pekerjaan
            $table->string('jabatan', 100);
            $table->string('nama_perusahaan', 150);
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai')->nullable(); // Boleh kosong jika masih bekerja
            $table->text('deskripsi_pekerjaan')->nullable();

            $table->timestamps(); // created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations. (Untuk menghapus tabel)
     */
    public function down(): void
    {
        Schema::dropIfExists('riwayat_pekerjaan');
    }
};
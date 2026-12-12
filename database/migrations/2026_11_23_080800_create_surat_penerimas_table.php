
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surat_penerimas', function (Blueprint $table) {
            $table->id();

            // Relasi ke surat
            $table->foreignId('surat_id')
                ->constrained('surats')
                ->onDelete('cascade');

            // Relasi ke data pegawai
            $table->foreignId('user_id')
                ->constrained('users')
                ->onDelete('restrict');

            // Simpan identitas penerima saat surat dikirim
            $table->string('nama_penerima');
            $table->string('email_penerima');

            // Status pengiriman ke penerima
            $table->enum('status', ['berhasil', 'gagal'])
                ->default('gagal');

            $table->timestamps();

            // Mencegah penerima yang sama tercatat dua kali
            $table->unique(['surat_id', 'pegawai_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surat_penerimas');
    }
};

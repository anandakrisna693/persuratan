
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {

        Schema::create('surats', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pengirim_id')
                ->constrained('users')
                ->onDelete('restrict');

            $table->string('perihal');
            $table->longText('isi_surat');

            $table->string('lampiran')->nullable();

            $table->enum('status', ['berhasil', 'gagal'])
                ->default('gagal');

            $table->timestamps();
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('surats');
    }
};

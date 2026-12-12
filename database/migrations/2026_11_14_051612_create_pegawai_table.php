
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pegawai', function (Blueprint $table) {
            $table->id();

            $table->foreignId('users_id')
                ->constrained('users')
                ->onDelete('cascade');

            $table->foreignId('jabatan_id')
                ->constrained('jabatan')
                ->onDelete('restrict');

            $table->string('nip', 30)->unique();
            $table->enum('j_kel', ['L', 'P']);
            $table->string('no_telp', 15);
            $table->text('alamat');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pegawai');
    }
};

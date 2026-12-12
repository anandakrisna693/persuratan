<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserMahasiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        // Membuat data user
        $user = User::create([
            'name' => 'Ananda Krisna Eggy Prayoga',
            'email' => 'ananda.krisna693@sma.belajar.id',
            'password' => Hash::make('12345678'),
        ]);

        // Membuat data mahasiswa
        DB::table('mahasiswa')->insert([
            'nim' => '253107050009',
            'users_id' => $user->id,
            'alamat' => 'Bojonegoro',
            'tgl_lahir' => '2006-01-30',
            'tempat_lahir' => 'Bojonegoro',
            'j_kel' => 'L',
            'no_telp' => '087849065669',
            'foto' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}

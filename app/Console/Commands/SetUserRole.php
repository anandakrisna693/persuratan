<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Role;
use Illuminate\Console\Command;

class SetUserRole extends Command
{
    /**
     * Nama dan argumen command.
     *
     * @var string
     */
    protected $signature = 'user:role {email : Email user yang akan diubah} {role : admin, mahasiswa, petugas, atau dosen}';

    /**
     * Keterangan yang tampil di php artisan list.
     *
     * @var string
     */
    protected $description = 'Ubah role seorang user, misalnya untuk membuat admin pertama';

    /**
     * Jalankan command.
     */
    public function handle(): int
    {
        $role = Role::tryFrom($this->argument('role'));

        if ($role === null) {
            $this->error('Role tidak dikenal. Pilihan: '.implode(', ', array_column(Role::cases(), 'value')).'.');

            return self::FAILURE;
        }

        $user = User::where('email', $this->argument('email'))->first();

        if ($user === null) {
            $this->error('User dengan email '.$this->argument('email').' tidak ditemukan.');

            return self::FAILURE;
        }

        $user->role = $role;
        $user->save();

        $this->info("Role {$user->name} sekarang: {$role->label()}.");

        return self::SUCCESS;
    }
}

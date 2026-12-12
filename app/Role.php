<?php

namespace App;

enum Role: string
{
    case Admin = 'admin';
    case Mahasiswa = 'mahasiswa';
    case Pegawai = 'pegawai';
    case Dosen = 'dosen';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Admin',
            self::Mahasiswa => 'Mahasiswa',
            self::Pegawai => 'Pegawai Persuratan',
            self::Dosen => 'Dosen',
        };
    }
}

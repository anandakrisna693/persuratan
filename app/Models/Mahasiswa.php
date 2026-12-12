<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $table = 'mahasiswa';

    protected $fillable = [
        'users_id',
        'nim',
        'alamat',
        'tgl_lahir',
        'tempat_lahir',
        'j_kel',
        'no_telp',
        'foto',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'users_id');
    }
}

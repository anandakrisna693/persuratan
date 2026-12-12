<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Surat extends Model
{
    protected $fillable = [
        'pengirim_id',
        'perihal',
        'isi_surat',
        'lampiran',
        'status',
        'alasan_penolakan',
    ];

    public function pengirim(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pengirim_id');
    }

    public function penerimas(): HasMany
    {
        return $this->hasMany(SuratPenerima::class);
    }
}

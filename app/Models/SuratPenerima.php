<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SuratPenerima extends Model
{
    protected $fillable = [
        'surat_id',
        'user_id',
        'nama_penerima',
        'email_penerima',
        'status',
        'status_baca',
        'tracking_token',
    ];

    public function surat(): BelongsTo
    {
        return $this->belongsTo(Surat::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    use HasFactory;

    protected $table = 'laporans';

    protected $fillable = [
        'user_id',
        'keterangan',
        'lampiran',
        'status',

        // hasil klasifikasi prioritas
        'prioritas_prediksi',
        'prioritas_final',
        'score_prediksi',
        'is_verified',
        'model_version',
        'predicted_at',

        // tindak lanjut
        'resolved_at',
        'keterangan_update',
    ];

    protected $casts = [
        'is_verified' => 'boolean',
        'predicted_at' => 'datetime',
        'resolved_at' => 'datetime',
        'score_prediksi' => 'float',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }
}

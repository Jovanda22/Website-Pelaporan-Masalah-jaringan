<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    use HasFactory;

    protected $table = 'laporans';
    protected $primaryKey = 'id_laporans';

    public $incrementing = true;
    protected $keyType = 'int';

    // supaya route model binding pakai id_laporans
    public function getRouteKeyName()
    {
        return 'id_laporans';
    }

    protected $fillable = [
        'id_users',
        'keterangan',
        'lampiran',
        'status',

        'prioritas_prediksi',
        'prioritas_prediksi_kode',
        'prioritas_final',
        'prioritas_final_kode',

        'is_verified',
        'resolved_at',
        'keterangan_update',

        // kalau kolom ini tidak ada di db kamu, hapus dari fillable
        // 'score_prediksi',
        // 'model_version',
        // 'predicted_at',
    ];

    protected $casts = [
        'is_verified' => 'boolean',
        'resolved_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_users', 'id_users');
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class, 'id_laporans', 'id_laporans');
    }
}

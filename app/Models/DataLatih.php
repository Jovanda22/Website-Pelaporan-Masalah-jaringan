<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataLatih extends Model
{
    protected $table = 'data_latih';
    protected $primaryKey = 'id_data_latih';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'id_laporans',
        'id_users',
        'teks_laporan',
        'teks_bersih',
        'prediksi_prioritas',
        'prediksi_kode',
        'label_prioritas',
        'label_kode',
        'status_verifikasi',
        'catatan',
    ];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $table = 'notifications';
    protected $primaryKey = 'id_notifications';

    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'id_users',
        'id_laporans',
        'pesan',
        'is_read',
    ];

    protected $casts = [
        'is_read' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_users', 'id_users');
    }

    public function laporan()
    {
        return $this->belongsTo(Laporan::class, 'id_laporans', 'id_laporans');
    }
}

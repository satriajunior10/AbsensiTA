<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SettingKantor extends Model
{
    use HasFactory;
    
    // Jika nama tabel berbeda dengan default, tambahkan ini
    protected $table = 'setting_kantors';

    protected $fillable = [
        'nama_kantor',
        'alamat_kantor',
        'latitude',
        'longitude',
        'radius_absensi',
        'jam_masuk',
        'jam_keluar',
    ];

    /**
     * Relasi dengan hari libur
     */
    public function hariLibur()
    {
        return $this->hasMany(HariLibur::class);
    }
}
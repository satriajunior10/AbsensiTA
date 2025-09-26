<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HariLibur extends Model
{
    use HasFactory;
    
    protected $table = 'hari_libur';
    
    protected $fillable = [
        'tanggal',
        'keterangan',
        'setting_kantor_id'
    ];
    
    // Cast tanggal
    protected $casts = [
        'tanggal' => 'date',
    ];
    
    /**
     * Relasi dengan setting kantor
     */
   /*  public function settingKantor()
    {
        return $this->belongsTo(SettingKantor::class);
    } */
}
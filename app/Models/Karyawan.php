<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Karyawan extends Model
{
    use HasFactory;

    // Kolom yang dapat diisi (menghapus kolom 'role')
    protected $fillable = [
        'user_id', 'nik', 'nama', 'alamat', 'no_hp', 'tanggal_masuk', 'foto', 'jabatan_id'
    ];

    // Relasi ke model User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke model Jabatan
    public function jabatan()
    {
        return $this->belongsTo(Jabatan::class);
    }
     // Relasi ke Presensi
     public function presensis()
     {
         return $this->hasMany(Presensi::class);
     }
 
     // Relasi ke Cuti
     public function cutis()
     {
         return $this->hasMany(Cuti::class);
     }
}

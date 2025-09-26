<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use App\Models\Karyawan;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
        'foto',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Relasi ke tabel karyawans
     */
    public function karyawan()
    {
        return $this->hasOne(Karyawan::class);
    }

    /**
     * Helper role checkers
     */
    public function isKaryawan()
    {
        return $this->hasRole('karyawan');
    }

    public function isHR()
    {
        return $this->hasRole('hr');
    }

    public function isPimpinan()
    {
        return $this->hasRole('pimpinan');
    }
     public function cutis()
    {
        return $this->hasMany(Cuti::class, 'approved_by'); // User bisa menyetujui banyak cuti
    }
}

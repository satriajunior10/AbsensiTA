<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use Carbon\Carbon;

class Presensi extends Model
{
    use HasFactory;

    // SESUAIKAN NAMA TABEL DENGAN DATABASE ANDA
    // Jika tabel Anda bernama 'presensi', ubah menjadi:
    // protected $table = 'presensi';
    protected $table = 'presensis'; // Sesuaikan dengan nama tabel di database Anda
    
    // Konstanta untuk status presensi
    const STATUS_HADIR = 'hadir';
    const STATUS_TERLAMBAT = 'terlambat';
    const STATUS_ALPHA = 'alpha';
    const STATUS_LIBUR = 'libur';

    protected $fillable = [
        'karyawan_id',
        'tanggal',
        'jam_masuk',
        'jam_keluar',
        'status', // 'hadir', 'terlambat', 'alpha', 'libur'
        'latitude_masuk',
        'longitude_masuk',
        'latitude_keluar',
        'longitude_keluar',
        'foto_masuk',
        'foto_keluar',
        'keterangan',
    ];

    // Cast dates untuk handling tanggal yang proper
    protected $casts = [
        'tanggal' => 'date',
        'jam_masuk' => 'datetime:H:i:s',
        'jam_keluar' => 'datetime:H:i:s',
    ];

    /**
     * Relasi dengan model Karyawan (User)
     */
    public function karyawan()
    {
        return $this->belongsTo(User::class, 'karyawan_id');
    }

    /**
     * Scope untuk filter berdasarkan tanggal
     */
    public function scopeByDate($query, $date)
    {
        return $query->where('tanggal', $date);
    }

    /**
     * Scope untuk filter berdasarkan karyawan
     */
    public function scopeByKaryawan($query, $karyawanId)
    {
        return $query->where('karyawan_id', $karyawanId);
    }
    
    /**
     * Scope untuk filter berdasarkan status
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }
    
    /**
     * Scope untuk mendapatkan libur saja
     */
    public function scopeLiburOnly($query)
    {
        return $query->where('status', self::STATUS_LIBUR);
    }

    /**
     * Accessor untuk format tanggal yang mudah dibaca
     */
    public function getFormattedTanggalAttribute()
    {
        return $this->tanggal ? $this->tanggal->format('d/m/Y') : null;
    }

    /**
     * Accessor untuk format jam masuk
     */
    public function getFormattedJamMasukAttribute()
    {
        return $this->jam_masuk ? Carbon::parse($this->jam_masuk)->format('H:i') : null;
    }

    /**
     * Accessor untuk format jam keluar
     */
    public function getFormattedJamKeluarAttribute()
    {
        return $this->jam_keluar ? Carbon::parse($this->jam_keluar)->format('H:i') : null;
    }

    /**
     * Mutator untuk tanggal
     */
    public function setTanggalAttribute($value)
    {
        $this->attributes['tanggal'] = Carbon::parse($value)->format('Y-m-d');
    }
    
    /**
     * Method untuk memeriksa apakah presensi adalah hari libur
     */
    public function isLibur()
    {
        return $this->status === self::STATUS_LIBUR;
    }
    
    /**
     * Method untuk memeriksa apakah tanggal adalah hari Minggu
     */
    public function isSunday()
    {
        return $this->tanggal->isDayOfWeek(Carbon::SUNDAY);
    }
}
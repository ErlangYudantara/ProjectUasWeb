<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tenant extends Model
{
    protected $fillable = [
        'user_id', 'nama_stan', 'deskripsi', 'lokasi', 'foto',
        'jam_buka', 'jam_tutup', 'status',
        'status_verifikasi', 'catatan_verifikasi', 'diverifikasi_oleh', 'diverifikasi_pada',
    ];

    protected $casts = ['diverifikasi_pada' => 'datetime'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function verifikator()
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
    }

    public function scopeDisetujui($query)
    {
        return $query->where('status_verifikasi', 'disetujui');
    }

    public function menus()
    {
        return $this->hasMany(Menu::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    /** Foto stan; foto bawaan ada di public/images, hasil upload di storage. */
    public function getFotoUrlAttribute(): string
    {
        if (! $this->foto) {
            return asset('images/logo-upnvj.png');
        }

        return str_starts_with($this->foto, 'images/')
            ? asset($this->foto)
            : asset('storage/' . $this->foto);
    }
}
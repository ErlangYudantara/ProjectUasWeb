<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id', 'tenant_id', 'nomor_pesanan', 'tanggal_pesanan',
        'total_harga', 'opsi_penyajian', 'catatan', 'status_pesanan',
    ];

    protected $casts = ['tanggal_pesanan' => 'datetime'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function details()
    {
        return $this->hasMany(OrderDetail::class);
    }

    // Satu pesanan bisa melibatkan beberapa stan (tabel order_tenants)
    public function tenants()
    {
        return $this->hasMany(OrderTenant::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function statusHistory()
    {
        return $this->hasMany(OrderStatusHistory::class);
    }
    public function orderTenants()
{
    return $this->hasMany(OrderTenant::class);
}

// Kode antrean untuk penjual dan notifikasi, mis. K-023
public function getKodeAntreanAttribute()
{
    return 'K-' . str_pad($this->id, 3, '0', STR_PAD_LEFT);
}
// Waktu pesanan ditandai selesai (dari riwayat status)
public function getWaktuSelesaiAttribute()
{
    $baris = $this->statusHistory()->where('status', 'selesai')->latest('updated_at')->first();
    return $baris ? \Illuminate\Support\Carbon::parse($baris->updated_at) : null;
}
}
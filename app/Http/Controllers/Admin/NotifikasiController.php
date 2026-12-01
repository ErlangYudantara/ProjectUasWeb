<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tenant;

class NotifikasiController extends Controller
{
    public function index()
    {
        $q = Tenant::where('status_verifikasi', 'menunggu');

        return response()->json([
            'jumlah' => (clone $q)->count(),
            'daftar' => (clone $q)->latest()->take(5)->get()->map(fn ($t) => [
                'id'    => $t->id,
                'nama'  => $t->nama_stan,
                'waktu' => optional($t->created_at)->diffForHumans(),
            ]),
        ]);
    }
}
<?php

namespace App\Http\Controllers\Penjual;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NotifikasiController extends Controller
{
    /**
     * Pesanan baru (sudah dibayar, menunggu konfirmasi stan) untuk stan milik penjual yang login.
     * Dipanggil berkala oleh lonceng di topbar.
     */
    public function index(Request $request)
    {
        $tenant = $request->user()->tenant;

        if (! $tenant) {
            return response()->json(['jumlah' => 0, 'daftar' => []]);
        }

        $baru = DB::table('order_tenants')
            ->join('orders', 'orders.id', '=', 'order_tenants.order_id')
            ->leftJoin('users', 'users.id', '=', 'orders.user_id')
            ->where('order_tenants.tenant_id', $tenant->id)
            ->where('order_tenants.status_pesanan', 'menunggu_konfirmasi');

        return response()->json([
            'jumlah' => (clone $baru)->count(),
            'daftar' => (clone $baru)
                ->orderByDesc('order_tenants.updated_at')
                ->limit(5)
                ->get([
                    'order_tenants.id',
                    'orders.nomor_pesanan',
                    'users.nama as pembeli',
                    'order_tenants.updated_at',
                ])
                ->map(fn ($r) => [
                    'id'      => $r->id,
                    'nomor'   => $r->nomor_pesanan,
                    'pembeli' => $r->pembeli ?? 'Pembeli',
                    'waktu'   => $r->updated_at ? Carbon::parse($r->updated_at)->diffForHumans() : '',
                ]),
        ]);
    }
}
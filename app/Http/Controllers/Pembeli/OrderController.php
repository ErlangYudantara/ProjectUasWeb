<?php

namespace App\Http\Controllers\Pembeli;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Http\Controllers\Controller;
use App\Models\OrderTenant;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function riwayat(Request $request)
    {
        // Satu baris order_tenants = satu stan dalam satu pesanan = satu kartu.
        $baris = OrderTenant::with(['tenant', 'order.details.menu'])
            ->where('status_pesanan', 'selesai')
            ->whereHas('order', fn ($q) => $q->where('user_id', Auth::id()))
            ->get()
            ->sortByDesc(fn ($ot) => $ot->order->tanggal_pesanan ?? $ot->order->created_at)
            ->values();

        $daftar = $baris->map(function ($ot) {
            $order = $ot->order;

            // order_details tidak punya tenant_id, jadi dipilah lewat menu -> tenant.
            $items = $order->details
                ->filter(fn ($d) => $d->menu && (int) $d->menu->tenant_id === (int) $ot->tenant_id)
                ->map(fn ($d) => [
                    'id'    => $d->menu_id,
                    'nama'  => $d->menu->nama_menu,
                    'qty'   => (int) $d->jumlah,
                    'harga' => (int) round($d->harga),
                    'foto'  => $d->menu->foto_url,
                ])
                ->values()
                ->all();

            return [
                'stan_id' => $ot->tenant_id,
                'stan'    => $ot->tenant->nama_stan ?? 'Stan',
                'waktu'   => $order->tanggal_pesanan ?? $order->created_at,
                'items'   => $items,
                'status'  => 'Selesai',
            ];
        })
            ->filter(fn ($p) => count($p['items']) > 0)
            ->values();

        // Opsional: batasi maksimal 3 halaman (15 pesanan terbaru).
        // $daftar = $daftar->take(15);

        // Pagination: 5 kartu per halaman.
        $perPage = 5;
        $page    = LengthAwarePaginator::resolveCurrentPage();

        $riwayat = (new LengthAwarePaginator(
            $daftar->forPage($page, $perPage)->values(),
            $daftar->count(),
            $perPage,
            $page,
            ['path' => $request->url()]
        ))->withQueryString();

        return view('pembeli.riwayat', compact('riwayat'));
    }
}
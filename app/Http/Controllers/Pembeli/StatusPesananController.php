<?php

namespace App\Http\Controllers\Pembeli;

use App\Http\Controllers\Controller;
use App\Models\Order;

class StatusPesananController extends Controller
{
    private const JEDA_MENIT = 1;// lama "Pesanan Selesai" tetap tampil

    private function muat()
    {
        return Order::with(['details.menu.tenant', 'orderTenants', 'payment'])
            ->where('user_id', auth()->id())
            ->where('status_pesanan', '!=', 'menunggu_pembayaran');
    }

    // Masih boleh ditampilkan? (berjalan, atau selesai dalam jeda waktu)
    private function masihTampil(Order $order): bool
    {
        if ($order->status_pesanan === 'dibatalkan') {
            return false;
        }
        if ($order->status_pesanan !== 'selesai') {
            return true;
        }
        $selesai = $order->waktu_selesai;
        return $selesai && $selesai->diffInSeconds(now()) < self::JEDA_MENIT * 60;
    }

    public function index()
    {
        $order = $this->muat()->latest('id')->get()->first(fn ($o) => $this->masihTampil($o));

        if (! $order) {
            return redirect()->route('stan.index')
                ->with('info', 'Tidak ada pesanan yang sedang berjalan.');
        }

        // Teruskan pesan flash (mis. "Pembayaran berhasil") ke halaman show
        session()->reflash();

        return redirect()->route('status-pesanan.show', $order->id);
    }

    public function show($id)
    {
        $order = $this->muat()->findOrFail($id);

        if (! $this->masihTampil($order)) {
            return redirect()->route('stan.index')
                ->with('info', 'Pesanan ini sudah selesai.');
        }

        $sisaDetik = null;
        if ($order->status_pesanan === 'selesai') {
            $sisaDetik = max(self::JEDA_MENIT * 60 - (int) $order->waktu_selesai->diffInSeconds(now()), 0);
        }

        return view('pembeli.status-pesanan.status', compact('order', 'sisaDetik'));
    }

    // Dipanggil JavaScript tiap 15 detik
    public function status($id)
    {
        $order = $this->muat()->findOrFail($id);

        return response()->json([
            'status'    => $order->status_pesanan,
            'tampil'    => $this->masihTampil($order),
            'stan'      => $order->orderTenants->pluck('status_pesanan', 'tenant_id'),
        ]);
    }
}
<?php

namespace App\Http\Controllers\Penjual;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    /** Perubahan status yang diizinkan: status sekarang => status berikutnya. */
    private const ALUR = [
        'menunggu_konfirmasi' => ['sedang_disiapkan'],
        'sedang_disiapkan'    => ['siap_diambil'],
        'siap_diambil'        => ['sedang_disiapkan', 'selesai'],
    ];
    public function updateStatus(Request $request, \App\Models\OrderTenant $orderTenant)
{
    $tenant = Tenant::where('user_id', $request->user()->id)->firstOrFail();
    abort_unless($orderTenant->tenant_id === $tenant->id, 403);

    $baru = $request->validate([
        'status' => ['required', Rule::in(['sedang_disiapkan', 'siap_diambil', 'selesai'])],
    ])['status'];

    if (! in_array($baru, self::ALUR[$orderTenant->status_pesanan] ?? [], true)) {
        return back()->with('error', 'Perubahan status tidak valid untuk pesanan ini.');
    }

    DB::transaction(function () use ($orderTenant, $baru, $request, $tenant) {
        $orderTenant->update(['status_pesanan' => $baru]);
        $order = $orderTenant->order;
        $now = now();

        // Status induk: selesai hanya kalau semua stan selesai
        $semua = $order->orderTenants()->pluck('status_pesanan');
        $induk = $semua->every(fn ($s) => $s === 'selesai') ? 'selesai'
               : ($semua->every(fn ($s) => in_array($s, ['siap_diambil', 'selesai'])) ? 'siap_diambil'
               : ($semua->contains('sedang_disiapkan') ? 'sedang_disiapkan' : $order->status_pesanan));
        $order->forceFill(['status_pesanan' => $induk])->save();

        DB::table('order_status_history')->insert([
            'order_id' => $order->id, 'status' => $baru,
            'updated_by' => $request->user()->id, 'updated_at' => $now,
        ]);

        $kode = $order->kode_antrean;
        [$judul, $pesan] = match ($baru) {
            'sedang_disiapkan' => ['Pesanan sedang disiapkan', "Pesanan {$kode} di {$tenant->nama_stan} sedang disiapkan."],
            'siap_diambil'     => ['Pesanan siap diambil', "Pesanan {$kode} sudah siap. Silakan ambil di {$tenant->nama_stan}."],
            'selesai'          => ['Pesanan selesai', "Terima kasih! Pesanan {$kode} telah selesai."],
        };

        DB::table('notifications')->insert([
            'user_id' => $order->user_id, 'order_id' => $order->id,
            'judul' => $judul, 'pesan' => $pesan, 'status_baca' => false,
            'created_at' => $now, 'updated_at' => $now,
        ]);
    });

    return back();
}
}
<?php

namespace App\Http\Controllers\Penjual;

use App\Http\Controllers\Controller;
use App\Models\OrderTenant;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    private const AKTIF = ['menunggu_konfirmasi', 'sedang_disiapkan', 'siap_diambil'];

    public function index(Request $request)
    {
        $user   = $request->user();
        $tenant = Tenant::where('user_id', $user->id)->firstOrFail();

        $tab = in_array($request->query('tab'), ['sedang', 'siap'], true) ? $request->query('tab') : 'semua';

        $dasar = OrderTenant::where('tenant_id', $tenant->id)->whereIn('status_pesanan', self::AKTIF);

        $antrean = (clone $dasar)
            ->with(['order.user', 'order.details.menu'])
            ->when($tab === 'sedang', fn ($q) => $q->where('status_pesanan', 'sedang_disiapkan'))
            ->when($tab === 'siap', fn ($q) => $q->where('status_pesanan', 'siap_diambil'))
            ->orderBy('id')
            ->get();

        return view('penjual.dashboard', [
            'tenant'   => $tenant,
            'antrean'  => $antrean,
            'tab'      => $tab,
            'jumlah'   => (clone $dasar)->count(),
            'adaNotif' => DB::table('notifications')->where('user_id', $user->id)->where('status_baca', false)->exists(),
        ]);
    }
}
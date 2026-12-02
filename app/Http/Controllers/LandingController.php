<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class LandingController extends Controller
{
    public function index()
    {
        $stanAktif = Tenant::where('status', 'aktif')->disetujui();

        $menuAktif = fn () => Menu::with(['tenant', 'category'])
            ->whereHas('tenant', fn ($t) => $t->where('status', 'aktif')->disetujui())
            ->where('status', 'tersedia');

        // Total porsi terjual per menu (hanya pembayaran berhasil)
        $terjual = DB::table('order_details as od')
            ->join('payments as p', 'p.order_id', '=', 'od.order_id')
            ->where('p.status_pembayaran', 'berhasil')
            ->groupBy('od.menu_id')
            ->selectRaw('od.menu_id as menu_id, SUM(od.jumlah) as total')
            ->orderByDesc('total')
            ->pluck('total', 'menu_id');

        $menus = collect();

        if ($terjual->isNotEmpty()) {
            $urut = $terjual->keys()->all();

            $menus = $menuAktif()
                ->whereIn('id', $urut)
                ->get()
                ->sortByDesc(fn ($m) => $terjual[$m->id] ?? 0)
                ->take(3)
                ->values();
        }

        // Cadangan bila penjualan belum ada / kurang dari 3 menu
        if ($menus->count() < 3) {
            $tambahan = $menuAktif()
                ->whereNotIn('id', $menus->pluck('id'))
                ->orderByDesc('jumlah_ulasan')
                ->orderBy('id')
                ->take(3 - $menus->count())
                ->get();

            $menus = $menus->concat($tambahan)->values();
        }

        $jumlahMenu = $menuAktif()->count();
        $jumlahPengguna = User::whereIn('role', ['pembeli', 'mahasiswa', 'dosen'])->count();
        $jamBuka = (clone $stanAktif)->min('jam_buka');

        return view('landing.index', [
            'menus'          => $menus,
            'jumlahMenu'     => $jumlahMenu,
            'jumlahPengguna' => $jumlahPengguna,
            'jamBuka'        => $jamBuka ? substr($jamBuka, 0, 5) : '07:30',
        ]);
    }
}
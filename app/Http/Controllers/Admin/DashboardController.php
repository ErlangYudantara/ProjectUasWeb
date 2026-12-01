<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    private function periode(Request $request): array
    {
        Carbon::setLocale('id'); // nama bulan berbahasa Indonesia

        $mode = $request->query('periode') === 'bulanan' ? 'bulanan' : 'mingguan';

        try {
            $acuan = $request->filled('tanggal')
                ? Carbon::parse($request->query('tanggal'))
                : now();
        } catch (\Throwable $e) {
            $acuan = now();
        }

        if ($mode === 'bulanan') {
            $mulai   = $acuan->copy()->startOfMonth();
            $selesai = $acuan->copy()->endOfMonth();
            $sekarang = $mulai->isSameMonth(now());
            $label = ($sekarang ? 'Bulan Ini' : 'Bulan') . ' (' . $mulai->translatedFormat('F Y') . ')';
        } else {
            $mulai   = $acuan->copy()->startOfWeek(Carbon::MONDAY);
            $selesai = $acuan->copy()->endOfWeek(Carbon::SUNDAY);
            $sekarang = $mulai->isSameDay(now()->startOfWeek(Carbon::MONDAY));
            $label = ($sekarang ? 'Minggu Ini' : 'Minggu')
                . ' (' . $mulai->translatedFormat('j M') . ' - ' . $selesai->translatedFormat('j M Y') . ')';
        }

        return [$mode, $mulai, $selesai, $label];
    }

    private function dataStan(Carbon $mulai, Carbon $selesai)
    {
        $porsi = DB::table('order_details as od')
            ->join('orders as o', 'o.id', '=', 'od.order_id')
            ->join('payments as p', 'p.order_id', '=', 'o.id')
            ->join('menus as m', 'm.id', '=', 'od.menu_id')
            ->where('p.status_pembayaran', 'berhasil')
            ->whereBetween('o.created_at', [$mulai, $selesai])
            ->groupBy('m.tenant_id')
            ->selectRaw('m.tenant_id as tenant_id, SUM(od.jumlah) as total')
            ->pluck('total', 'tenant_id');

        return Tenant::where('status', 'aktif')->disetujui()->orderBy('id')->get()
            ->map(fn ($t) => [
                'nama'  => $t->nama_stan,
                'porsi' => (int) ($porsi[$t->id] ?? 0),
            ]);
    }

    public function index(Request $request)
    {
        [$mode, $mulai, $selesai, $label] = $this->periode($request);

        $stan    = $this->dataStan($mulai, $selesai);
        $top     = $stan->sortByDesc('porsi')->take(3)->values();
        $maks    = max($stan->max('porsi') ?? 0, 1);
        $tanggal = $mulai->format('Y-m-d');

        return view('admin.dashboard', compact('mode', 'label', 'stan', 'top', 'maks', 'tanggal'));
    }

    public function unduh(Request $request)
    {
        [$mode, $mulai, $selesai, $label] = $this->periode($request);
        $stan = $this->dataStan($mulai, $selesai)->sortByDesc('porsi')->values();

        return response()->streamDownload(function () use ($stan, $label) {
            $out = fopen('php://output', 'w');
            fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($out, ['Periode', $label], ';');
            fputcsv($out, ['Peringkat', 'Stan', 'Porsi Terjual'], ';');
            foreach ($stan as $i => $s) {
                fputcsv($out, [$i + 1, $s['nama'], $s['porsi']], ';');
            }
            fclose($out);
        }, 'laporan-admin-' . now()->format('Y-m-d') . '.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
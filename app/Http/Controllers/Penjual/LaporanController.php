<?php

namespace App\Http\Controllers\Penjual;

use App\Http\Controllers\Controller;
use App\Models\OrderTenant;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class LaporanController extends Controller
{
    /**
     * Mengambil stan milik penjual yang sedang login.
     */
    private function tenant()
    {
        return Tenant::where('user_id', auth()->id())->firstOrFail();
    }

    /**
     * Mengambil transaksi yang sudah berhasil dibayar
     * dan melibatkan stan milik penjual.
     */
    private function transaksiStan($tenantId)
    {
        return OrderTenant::with([
            'order.user',
            'order.details.menu',
            'order.payment',
        ])
            ->where('tenant_id', $tenantId)
            ->whereHas('order.payment', function ($query) {
                $query->where('status_pembayaran', 'berhasil');
            })
            ->whereHas('order')
            ->get()
            ->filter(function ($orderTenant) use ($tenantId) {
                return $orderTenant->order
                    && $orderTenant->order->details
                        ->contains(function ($detail) use ($tenantId) {
                            return $detail->menu
                                && (int) $detail->menu->tenant_id === (int) $tenantId;
                        });
            })
            ->sortByDesc(function ($orderTenant) {
                return $orderTenant->order->created_at;
            })
            ->values();
    }

    /**
     * Menampilkan laporan penjualan.
     */
    public function index()
    {
        $tenant = $this->tenant();

        $transaksi = $this->transaksiStan($tenant->id);

        $transaksiHariIni = $transaksi->filter(function ($item) {
            return $item->order->created_at
                && $item->order->created_at->isToday();
        });

        // Mengambil detail menu yang benar-benar milik stan.
        $ambilDetailStan = function ($orderTenant) use ($tenant) {
            return $orderTenant->order->details->filter(function ($detail) use ($tenant) {
                return $detail->menu
                    && (int) $detail->menu->tenant_id === (int) $tenant->id;
            });
        };

        // Total pendapatan hari ini.
        $totalPendapatan = $transaksiHariIni->sum(function ($item) use ($ambilDetailStan) {
            return $ambilDetailStan($item)->sum('subtotal');
        });

        // Total porsi terjual hari ini.
        $totalPorsi = $transaksiHariIni->sum(function ($item) use ($ambilDetailStan) {
            return $ambilDetailStan($item)->sum('jumlah');
        });

        // Menghitung menu paling laris hari ini.
        $penjualanMenu = [];

        foreach ($transaksiHariIni as $item) {
            foreach ($ambilDetailStan($item) as $detail) {
                $menuId = $detail->menu_id;

                if (!isset($penjualanMenu[$menuId])) {
                    $penjualanMenu[$menuId] = [
                        'nama' => $detail->menu->nama_menu,
                        'jumlah' => 0,
                    ];
                }

                $penjualanMenu[$menuId]['jumlah'] += (int) $detail->jumlah;
            }
        }

        $menuTerlaris = collect($penjualanMenu)
            ->sortByDesc('jumlah')
            ->first();

        // Grafik penjualan per 2 jam (07.00 - 20.59).
        $slotGrafik = [
            7  => 'Sarapan',
            9  => 'Pagi',
            11 => 'Makan Siang',
            13 => 'Siang Lanjut',
            15 => 'Sore',
            17 => 'Petang',
            19 => 'Malam',
        ];

        $grafikPenjualan = [];

        foreach ($slotGrafik as $jamMulai => $keterangan) {
            $pendapatanJam = 0;

            foreach ($transaksiHariIni as $item) {
                $waktu = $item->order->created_at;

                // Slot mencakup jamMulai dan satu jam sesudahnya.
                if ($waktu && $waktu->hour >= $jamMulai && $waktu->hour < $jamMulai + 2) {
                    $pendapatanJam += $ambilDetailStan($item)->sum('subtotal');
                }
            }

            $grafikPenjualan[] = [
                'jam' => sprintf('%02d.00', $jamMulai),
                'pendapatan' => $pendapatanJam,
                'keterangan' => $keterangan,
                'puncak' => $jamMulai === 11,
            ];
        }

        $nilaiMaksimumGrafik = max(
            collect($grafikPenjualan)->max('pendapatan'),
            1
        );

        // Riwayat transaksi terbaru.
        $riwayatTransaksi = $this->transaksiStan($tenant->id)
            ->take(3);

        return view('penjual.laporan.index', compact(
            'tenant',
            'totalPendapatan',
            'totalPorsi',
            'menuTerlaris',
            'grafikPenjualan',
            'nilaiMaksimumGrafik',
            'riwayatTransaksi'
        ));
    }

    /**
     * Mengunduh laporan penjualan dalam format CSV.
     */
    public function download()
    {
        $tenant = $this->tenant();

        $transaksi = $this->transaksiStan($tenant->id);

        $namaFile = 'laporan-penjualan-' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($transaksi, $tenant) {
            $output = fopen('php://output', 'w');

            // BOM agar karakter CSV terbaca dengan baik di Excel.
            fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($output, [
                'Waktu',
                'Nomor Antrean',
                'Nama Pemesan',
                'Rincian Menu',
                'Metode Pembayaran',
                'Total Nominal',
                'Status Pembayaran',
            ], ';');

            foreach ($transaksi as $item) {
                $order = $item->order;

                $details = $order->details->filter(function ($detail) use ($tenant) {
                    return $detail->menu
                        && (int) $detail->menu->tenant_id === (int) $tenant->id;
                });

                $rincianMenu = $details->map(function ($detail) {
                    return $detail->jumlah . 'x ' . $detail->menu->nama_menu;
                })->implode(', ');

                $totalStan = $details->sum('subtotal');

                fputcsv($output, [
                    $order->created_at?->format('H:i') . ' WIB',
                    $order->nomor_pesanan ?: $order->kode_antrean,
                    $order->user->nama ?? 'Pembeli',
                    $rincianMenu,
                    strtoupper($order->payment->metode_pembayaran ?? '-'),
                    $totalStan,
                    'Sukses',
                ], ';');
            }

            fclose($output);
        }, $namaFile, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
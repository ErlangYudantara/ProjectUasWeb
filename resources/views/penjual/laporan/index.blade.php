@extends('layouts.penjual')

@section('title', 'Laporan Penjualan - Mitra Kantin UPNVJ')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/penjual-laporan.css') }}">
@endpush

@section('content')

<div class="pl-page">

    {{-- JUDUL HALAMAN --}}
    <header class="pl-page-header">
        <h1>Laporan Penjualan</h1>

        <a href="{{ route('penjual.laporan.download') }}" class="pl-download-button">
            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17"
                 viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                <path d="m7 10 5 5 5-5"/>
                <path d="M12 15V3"/>
            </svg>
            Unduh
        </a>
    </header>

    {{-- RINGKASAN PENJUALAN --}}
    <section class="pl-summary-grid">

        {{-- TOTAL PENDAPATAN --}}
        <article class="pl-summary-card">
            <div class="pl-summary-top">
                <span>Total Pendapatan Hari Ini</span>

                <div class="pl-summary-icon money">
                    <svg xmlns="http://www.w3.org/2000/svg" width="23" height="23"
                         viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="2" y="6" width="20" height="12" rx="2"/>
                        <circle cx="12" cy="12" r="3"/>
                        <path d="M6 12h.01M18 12h.01"/>
                    </svg>
                </div>
            </div>

            <h2>Rp{{ number_format($totalPendapatan, 0, ',', '.') }}</h2>

            <p class="pl-growth">
                <span>↗</span>
                Pendapatan hari ini
            </p>
        </article>

        {{-- TOTAL PORSI --}}
        <article class="pl-summary-card">
            <div class="pl-summary-top">
                <span>Total Porsi Terjual</span>

                <div class="pl-summary-icon portions">
                    <svg xmlns="http://www.w3.org/2000/svg" width="23" height="23"
                         viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 2v7a3 3 0 0 0 6 0V2"/>
                        <path d="M6 2v20"/>
                        <path d="M19 2v20"/>
                        <path d="M19 2c-3 3-3 8 0 10"/>
                    </svg>
                </div>
            </div>

            <div class="pl-portion-value">
                <h2>{{ number_format($totalPorsi, 0, ',', '.') }}</h2>
                <span>Porsi</span>
            </div>

            <p class="pl-summary-note">
                ◷ Total porsi yang terjual hari ini
            </p>
        </article>

        {{-- MENU TERLARIS --}}
        <article class="pl-summary-card">
            <div class="pl-summary-top">
                <span>Menu Terlaris Hari Ini</span>

                <div class="pl-summary-icon favorite">
                    ★
                </div>
            </div>

            @if($menuTerlaris)
                <h3 class="pl-best-menu">
                    {{ $menuTerlaris['nama'] }}
                </h3>

                <span class="pl-best-badge">
                    {{ number_format($menuTerlaris['jumlah'], 0, ',', '.') }} Porsi Terjual
                </span>
            @else
                <h3 class="pl-best-menu empty">
                    Belum ada penjualan
                </h3>

                <span class="pl-best-badge">
                    0 Porsi Terjual
                </span>
            @endif
        </article>

    </section>

    {{-- GRAFIK PENJUALAN --}}
    <section class="pl-chart-card">

        <div class="pl-chart-header">
            <h2>Grafik Penjualan Per 2 Jam (Hari Ini)</h2>

            <div class="pl-chart-legend">
                <span>
                    <i class="legend-green"></i>
                    Jam Reguler
                </span>

                <span>
                    <i class="legend-orange"></i>
                    Puncak Ramai Siang
                </span>
            </div>
        </div>

        <div class="pl-chart">

            <div class="pl-chart-y-axis">
                <span>Rp{{ number_format($nilaiMaksimumGrafik * 1.15 / 1000, 0, ',', '.') }}rb</span>
                <span>Rp{{ number_format($nilaiMaksimumGrafik * 0.76 / 1000, 0, ',', '.') }}rb</span>
                <span>Rp{{ number_format($nilaiMaksimumGrafik * 0.38 / 1000, 0, ',', '.') }}rb</span>
                <span>Rp0</span>
            </div>

            <div class="pl-chart-main">

                <div class="pl-chart-grid-lines">
                    <span></span>
                    <span></span>
                    <span></span>
                    <span></span>
                </div>

                <div class="pl-chart-bars">

                    @foreach($grafikPenjualan as $index => $data)
                        @php
                            $tinggi = $nilaiMaksimumGrafik > 0
                                ? ($data['pendapatan'] / $nilaiMaksimumGrafik) * 100
                                : 0;

                            $tinggi = $data['pendapatan'] > 0
                                ? max($tinggi, 5)
                                : 0;

                            $isPeak = $data['puncak'] ?? false;
                        @endphp

                        <div class="pl-chart-column">

                            <div class="pl-bar-area">

                                @if($isPeak && $data['pendapatan'] > 0)
                                    <span class="pl-bar-tooltip">
                                        Rp{{ number_format($data['pendapatan'], 0, ',', '.') }}
                                    </span>
                                @endif

                                <div
                                    class="pl-bar {{ $isPeak ? 'peak' : '' }}"
                                    style="height: {{ $tinggi }}%">
                                </div>

                            </div>

                            <strong class="{{ $isPeak ? 'peak-label' : '' }}">
                                {{ $data['jam'] }}
                            </strong>

                            <small class="{{ $isPeak ? 'peak-label' : '' }}">
                                {{ $data['keterangan'] }}
                            </small>

                        </div>
                    @endforeach

                </div>
            </div>
        </div>
    </section>

    {{-- RIWAYAT TRANSAKSI --}}
    <section class="pl-history-card">

        <div class="pl-history-header">
            <h2>Riwayat Transaksi Terkini</h2>
        </div>

        <div class="pl-table-wrapper">
            <table class="pl-table">

                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>No. Antrean</th>
                        <th>Pemesan</th>
                        <th>Rincian Menu</th>
                        <th>Metode Bayar</th>
                        <th class="text-right">Total Nominal</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($riwayatTransaksi as $item)
                        @php
                            $order = $item->order;

                            $detailStan = $order->details->filter(function ($detail) use ($tenant) {
                                return $detail->menu
                                    && (int) $detail->menu->tenant_id === (int) $tenant->id;
                            });

                            $totalStan = $detailStan->sum('subtotal');

                            $metode = $order->payment->metode_pembayaran ?? '-';

                            $namaMetode = match ($metode) {
                                'qris' => 'QRIS Kantin',
                                'transfer' => 'Transfer Bank',
                                'e_wallet' => 'E-Wallet',
                                'tunai' => 'Tunai',
                                default => strtoupper($metode),
                            };
                        @endphp

                        <tr>
                            <td>
                                {{ $order->created_at?->format('H:i') ?? '-' }} WIB
                            </td>

                            <td>
                                <span class="pl-queue-badge">
                                    #{{ $order->nomor_pesanan ?: $order->kode_antrean }}
                                </span>
                            </td>

                            <td>
                                <div class="pl-buyer">
                                    <strong>
                                        {{ $order->user->nama ?? 'Pembeli' }}
                                    </strong>

                                    <small>
                                        {{ ucfirst($order->user->role ?? 'Pembeli') }}
                                    </small>
                                </div>
                            </td>

                            <td>
                                <div class="pl-menu-details">
                                    @foreach($detailStan as $detail)
                                        <span>
                                            {{ $detail->jumlah }}x
                                            {{ $detail->menu->nama_menu }}
                                        </span>
                                        @if(!$loop->last), @endif
                                    @endforeach
                                </div>
                            </td>

                            <td>
                                <span class="pl-payment-badge">
                                    ▦ {{ $namaMetode }}
                                </span>
                            </td>

                            <td class="text-right">
                                <div class="pl-total-cell">
                                    <strong>
                                        Rp{{ number_format($totalStan, 0, ',', '.') }}
                                    </strong>

                                    <small>Sukses</small>
                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="6" class="pl-empty">
                                Belum ada transaksi penjualan.
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

    </section>

</div>

@endsection
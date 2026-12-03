@extends('layouts.pembeli')

@section('title', 'Pembayaran QRIS - Kantin UPNVJ')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pembayaran-qris.css') }}">
@endpush

@section('topnav')
    @include('layouts._topnav')
@endsection

@section('content')
@php
    $user = auth()->user();

    $subtotal = (float) $order->details->sum('subtotal');
    $total = (float) $order->total_harga;
    $diskon = max($subtotal - $total, 0);
    $biayaLayanan = 0;

    $nomorPesanan = $order->nomor_pesanan ?? ('UPN-' . str_pad($order->id, 4, '0', STR_PAD_LEFT));
    $referensi = 'UPN-QRIS-' . $order->id;
    $isBungkus = ($order->opsi_penyajian ?? 'makan') === 'bungkus';

    $sudahBayar = optional($order->payment)->status_pembayaran === 'berhasil';
@endphp

<div class="qp-page">
    <div class="qp-grid">

        {{-- PANEL KIRI: PEMBAYARAN QRIS --}}
        <section class="qp-card qp-left">

            <div class="qp-heading">
                <h2>
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M3 3h7v7H3zM14 3h7v7h-7zM3 14h7v7H3zM14 14h3v3h-3zM19 14h2v2h-2zM19 19h2v2h-2zM14 19h2v2h-2z"/>
                    </svg>
                    Pembayaran QRIS
                </h2>
                <span class="qp-method">QRIS <i>|</i> GPN</span>
            </div>

            @if (session('success'))
                <div class="qp-alert">{{ session('success') }}</div>
            @endif

            @if (session('error'))
                <div class="qp-alert error">{{ session('error') }}</div>
            @endif

            <div class="qp-timer">
                <span>
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="12" cy="13" r="8"/>
                        <path d="M12 9v4l3 2M9 2h6M12 2v3"/>
                    </svg>
                    Selesaikan transaksi sebelum waktu habis:
                </span>
                <strong id="qp-countdown">14:57</strong>
            </div>

            <div class="qp-merchant">
                <small>MERCHANT PENERIMA RESMI</small>
                <strong>UPNVJ GREEN CANTEEN</strong>
                <span>NMID: ID10240982314 • Kampus Pondok Labu</span>
            </div>

            {{-- QR CODE DEMO --}}
            <div class="qp-qr-wrap">
                <div class="qp-qr-frame">
                    <span class="corner tl"></span>
                    <span class="corner tr"></span>
                    <span class="corner bl"></span>
                    <span class="corner br"></span>

                    <div class="qp-qr" id="qp-qr">
                        <svg viewBox="0 0 29 29" xmlns="http://www.w3.org/2000/svg" shape-rendering="crispEdges">
                            <rect width="29" height="29" fill="#fff"/>
                            <g fill="#102333">
                                <path d="M1 1h9v9H1z M2 2v7h7V2z" fill-rule="evenodd"/>
                                <rect x="3.5" y="3.5" width="4" height="4"/>
                                <path d="M19 1h9v9h-9z M20 2v7h7V2z" fill-rule="evenodd"/>
                                <rect x="21.5" y="3.5" width="4" height="4"/>
                                <path d="M1 19h9v9H1z M2 20v7h7v-7z" fill-rule="evenodd"/>
                                <rect x="3.5" y="21.5" width="4" height="4"/>

                                <rect x="12" y="1" width="2" height="2"/>
                                <rect x="15" y="2" width="3" height="1"/>
                                <rect x="12" y="4" width="2" height="3"/>
                                <rect x="15" y="5" width="3" height="2"/>
                                <rect x="11" y="9" width="2" height="2"/>
                                <rect x="15" y="9" width="2" height="2"/>
                                <rect x="18" y="11" width="3" height="2"/>
                                <rect x="23" y="12" width="3" height="3"/>
                                <rect x="1" y="12" width="3" height="2"/>
                                <rect x="5" y="12" width="2" height="2"/>
                                <rect x="9" y="12" width="2" height="2"/>
                                <rect x="13" y="13" width="3" height="2"/>
                                <rect x="2" y="15" width="3" height="3"/>
                                <rect x="7" y="16" width="2" height="2"/>
                                <rect x="12" y="17" width="2" height="2"/>
                                <rect x="16" y="16" width="3" height="2"/>
                                <rect x="21" y="16" width="3" height="2"/>
                                <rect x="26" y="17" width="2" height="2"/>
                                <rect x="12" y="21" width="2" height="2"/>
                                <rect x="15" y="21" width="3" height="2"/>
                                <rect x="20" y="20" width="3" height="3"/>
                                <rect x="25" y="21" width="3" height="2"/>
                                <rect x="12" y="24" width="3" height="2"/>
                                <rect x="17" y="25" width="2" height="3"/>
                                <rect x="21" y="25" width="4" height="2"/>
                                <rect x="26" y="25" width="2" height="2"/>
                            </g>
                        </svg>

                        <div class="qp-logo-center">UPN</div>
                    </div>

                    <small>Kode Ref: <b>{{ $referensi }}</b></small>
                </div>
            </div>

            <div class="qp-actions">
                <button type="button" class="qp-btn soft" id="qp-download">
                    <span>↓</span> Unduh QR Code
                </button>

                <button type="button" class="qp-btn soft" id="qp-check">
                    <span>↻</span> Cek Status Otomatis
                </button>
            </div>

            <div class="qp-wallet-title">DAPAT DIBAYAR MENGGUNAKAN:</div>

            <div class="qp-wallets">
                @foreach (['BCA Mobile', 'Livin’ Mandiri', 'Wondr BNI', 'BRImo', 'GoPay', 'OVO', 'DANA', 'ShopeePay'] as $wallet)
                    <span>{{ $wallet }}</span>
                @endforeach
            </div>

            <p class="qp-demo-note">
                Kode QR pada halaman ini merupakan simulasi untuk keperluan tugas.
                Tidak menerima pembayaran sungguhan.
            </p>
        </section>

        {{-- PANEL KANAN: RINGKASAN TAGIHAN --}}
        <aside class="qp-card qp-summary">

            <div class="qp-summary-head">
                <div>
                    <small>RINGKASAN TAGIHAN</small>
                    <h2>ID: #{{ $nomorPesanan }}</h2>
                </div>

                <span class="qp-badge">
                    {{ $isBungkus ? 'DIBUNGKUS' : 'MAKAN DI TEMPAT' }}
                </span>
            </div>

            <div class="qp-total-box">
                <span>Total yang Harus Dibayar:</span>
                <strong>Rp {{ number_format($total, 0, ',', '.') }}</strong>
                <small>♙ Terverifikasi aman & tanpa biaya admin tambahan</small>
            </div>

            <div class="qp-detail">
                <h3>RINCIAN MENU</h3>

                @foreach ($order->details as $detail)
                    <div class="qp-menu-row">
                        <div>
                            <strong>{{ $detail->jumlah }}× {{ $detail->menu->nama_menu ?? 'Menu' }}</strong>
                            <small>
                                {{ $detail->menu->tenant->nama_stan ?? 'Kantin UPNVJ' }}
                                @if ($detail->catatan)
                                    • {{ $detail->catatan }}
                                @endif
                            </small>
                        </div>

                        <strong>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</strong>
                    </div>
                @endforeach
            </div>

            <div class="qp-summary-foot">
                <div>
                    <span>♧ Diskon Wadah Hijau</span>
                    <strong>-Rp {{ number_format($diskon, 0, ',', '.') }}</strong>
                </div>

                <div>
                    <span>♧ Biaya Layanan & Kebersihan</span>
                    <strong class="free">Gratis (Rp 0)</strong>
                </div>
            </div>

            @if ($sudahBayar)
                <a href="{{ route('status-pesanan.show', $order->id) }}" class="qp-status-btn">
                    Lihat Status <span>→</span>
                </a>
            @else
                <form method="POST" action="{{ route('pembayaran.simulasi', $order->id) }}" id="qp-pay-form">
                    @csrf
                    <button type="submit" class="qp-status-btn" id="qp-pay-btn">
                        Lihat Status <span>→</span>
                    </button>
                </form>
            @endif

        </aside>
    </div>
</div>

<script>
(function () {
    const countdown = document.getElementById('qp-countdown');
    const downloadButton = document.getElementById('qp-download');
    const checkButton = document.getElementById('qp-check');
    const form = document.getElementById('qp-pay-form');
    const payButton = document.getElementById('qp-pay-btn');

    let remaining = 5 * 60 - 3;

    function updateCountdown() {
        const minutes = String(Math.floor(remaining / 60)).padStart(2, '0');
        const seconds = String(remaining % 60).padStart(2, '0');
        countdown.textContent = minutes + ':' + seconds;
    }

    updateCountdown();

    const timer = setInterval(function () {
        remaining--;

        if (remaining <= 0) {
            clearInterval(timer);
            remaining = 0;
            countdown.textContent = '00:00';

            if (payButton) {
                payButton.disabled = true;
                payButton.textContent = 'Waktu pembayaran habis';
            }

            return;
        }

        updateCountdown();
    }, 1000);

    // Unduh gambar QR demo dalam format SVG.
    downloadButton.addEventListener('click', function () {
        const svg = document.querySelector('#qp-qr svg').cloneNode(true);
        svg.setAttribute('xmlns', 'http://www.w3.org/2000/svg');

        const content = new XMLSerializer().serializeToString(svg);
        const blob = new Blob([content], { type: 'image/svg+xml;charset=utf-8' });
        const url = URL.createObjectURL(blob);

        const link = document.createElement('a');
        link.href = url;
        link.download = 'QRIS-' + @json($nomorPesanan) + '.svg';
        link.click();

        URL.revokeObjectURL(url);
    });

    // Muat ulang halaman untuk mengambil status terbaru dari database.
    checkButton.addEventListener('click', function () {
        checkButton.disabled = true;
        checkButton.innerHTML = '<span>↻</span> Memeriksa...';
        window.location.reload();
    });

    if (form) {
        form.addEventListener('submit', function () {
            if (payButton) {
                payButton.disabled = true;
                payButton.textContent = 'Memproses...';
            }
        });
    }
})();
</script>
@endsection

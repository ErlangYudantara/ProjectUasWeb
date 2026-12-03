@extends('layouts.pembeli')

@section('title', 'Keranjang Pesanan - Kantin UPNVJ')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/keranjang.css') }}">
@endpush

@section('content')

{{-- TOMBOL KEMBALI --}}
<div class="k-top">
    <a href="{{ route('menu.index') }}" class="k-back">
        <x-icon name="arrow-left" :size="17" />
        Tambah Menu Lainnya
    </a>
</div>

{{-- LAYOUT KERANJANG --}}
<div
    class="k-layout"
    id="kLayout"
    data-detail-url="{{ route('keranjang.detail') }}"
    data-login-url="{{ route('login') }}"
    data-auth="{{ auth()->check() ? '1' : '0' }}"
    data-checkout-url="{{ route('checkout.store') }}"
>

    {{-- KOLOM KIRI --}}
    <div class="k-main">

        {{-- METODE PENGAMBILAN --}}
        <section class="k-opsi">

            <h2>Metode Pengambilan</h2>

            <div class="k-toggle" role="group" aria-label="Metode pengambilan">

                <button type="button" class="on" data-opsi="makan">
                    <span class="k-option-icon">
                        <x-icon name="utensils" :size="21" />
                    </span>

                    <span>Makan di Tempat</span>

                    <x-icon name="check" :size="18" class="k-option-check" />
                </button>

                <button type="button" data-opsi="bungkus">
                    <span class="k-option-icon">
                        <x-icon name="shopping-bag" :size="21" />
                    </span>

                    <span>Bungkus (Take Away)</span>
                </button>

            </div>

        </section>

        {{-- DAFTAR MENU PER STAN --}}
        <div id="kList" aria-live="polite">
            <div class="k-card k-loading">
                Memuat keranjang...
            </div>
        </div>

    </div>

    {{-- KOLOM KANAN --}}
    <aside class="k-side">

        {{-- RINGKASAN BIAYA --}}
        <section class="k-summary k-card">

            <div class="k-sum-head">
                <h2>
                    <x-icon name="clipboard-list" :size="21" />
                    Ringkasan Biaya
                </h2>

                <span class="k-count" id="kCount">0 Item</span>
            </div>

            <dl class="k-rows">

                <div>
                    <dt id="kSubLabel">Subtotal Menu</dt>
                    <dd id="kSubtotal">Rp 0</dd>
                </div>

                <div class="green">
                    <dt>
                        <x-icon name="leaf" :size="14" />
                        Diskon Wadah Hijau
                    </dt>
                    <dd id="kDiskon">-Rp 0</dd>
                </div>

                <div>
                    <dt>
                        Biaya Layanan &amp; Kebersihan
                        <span class="k-help-icon" title="Biaya layanan dan kebersihan">ⓘ</span>
                    </dt>
                    <dd class="green">Gratis (Rp 0)</dd>
                </div>

                <div>
                    <dt>Biaya Pengemasan</dt>
                    <dd id="kPack">Rp 0</dd>
                </div>

            </dl>

            <div class="k-total">

                <div>
                    <small>Total Tagihan</small>
                    <em>SUDAH TERMASUK PAJAK</em>
                </div>

                <strong id="kTotal">Rp 0</strong>

            </div>

            <button type="button" class="k-pay" id="kPay" disabled>
                Lanjut ke Pembayaran

                <x-icon name="arrow-right" :size="19" />
            </button>

            <p class="k-warn" id="kWarn" hidden></p>

            <div class="k-secure">
                <span>
                    <x-icon name="lock" :size="13" />
                    Transaksi Terenkripsi
                </span>

                <span class="k-secure-code">
                    Pembayaran Aman
                </span>
            </div>

        </section>

        {{-- BANTUAN PESANAN --}}
        <section class="k-help">

            <span class="k-help-avatar">
                <x-icon name="headset" :size="19" />
            </span>

            <div>
                <strong>Kendala Pesanan?</strong>

                <p>
                    Hubungi Helpdesk Kantin UPNVJ via WhatsApp di
                    <strong>0812-9900-VTRN</strong>
                    (Pukul 07.30 – 17.00 WIB).
                </p>
            </div>

        </section>

    </aside>

</div>

{{-- BAR BAYAR MOBILE --}}
<div class="k-mobbar">
    <div class="k-mobtotal">
        <small>Total Tagihan</small>
        <strong id="kMobTotal">Rp 0</strong>
    </div>

    <button type="button" class="k-mobpay" id="kMobPay" disabled>
        Bayar
    </button>
</div>

@endsection

@push('scripts')
    <script src="{{ asset('js/keranjang.js') }}" defer></script>
@endpush

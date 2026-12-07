@extends('layouts.pembeli')

@section('title', 'Riwayat Pembelian')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/riwayat.css') }}">
@endpush

@section('topnav')
    @include('layouts._topnav')
@endsection

@section('content')

<div class="rw-wrap">
    <h1 class="rw-title">Riwayat Pembelian</h1>

    @forelse ($riwayat as $pesanan)
        @php
            $waktu = $pesanan['waktu']->copy()->timezone('Asia/Jakarta')->locale('id');
            $today = now('Asia/Jakarta');

            if ($waktu->isSameDay($today)) {
                $tanggal = 'Hari ini';
            } elseif ($waktu->isSameDay($today->copy()->subDay())) {
                $tanggal = 'Kemarin';
            } else {
                $tanggal = $waktu->translatedFormat('d M Y');
            }

            $total = collect($pesanan['items'])->sum(fn ($i) => $i['qty'] * $i['harga']);

            // Data yang dimasukkan ke keranjang saat "Pesan Lagi" ditekan
            $payload = collect($pesanan['items'])->map(fn ($i) => [
                'id'      => $i['id'],
                'qty'     => $i['qty'],
                'catatan' => '',
                'stanId'  => $pesanan['stan_id'],
                'stan'    => $pesanan['stan'],
                'nama'    => $i['nama'],
                'harga'   => $i['harga'],
            ])->values();

            $urlKeranjang = \Illuminate\Support\Facades\Route::has('keranjang.index')
                ? route('keranjang.index')
                : url('/keranjang');
        @endphp

        <div class="rw-card">
            <div class="rw-head">
                <div>
                    <span class="rw-stan">{{ $pesanan['stan'] }}</span>
                    <span class="rw-waktu">&bull; {{ $tanggal }}, {{ $waktu->format('H:i') }} WIB</span>
                </div>
                <span class="rw-status">{{ $pesanan['status'] }}</span>
            </div>

            <div class="rw-items">
                @foreach ($pesanan['items'] as $item)
                    <div class="rw-item">
                        @if ($item['foto'])
                            <img class="rw-foto" src="{{ $item['foto'] }}" alt="{{ $item['nama'] }}">
                        @else
                            <div class="rw-foto"></div>
                        @endif
                        <div class="rw-info">
                            <div class="rw-nama">{{ $item['nama'] }}</div>
                            <div class="rw-qty">{{ $item['qty'] }} &times; Rp {{ number_format($item['harga'], 0, ',', '.') }}</div>
                        </div>
                        <div class="rw-subtotal">Rp {{ number_format($item['qty'] * $item['harga'], 0, ',', '.') }}</div>
                    </div>
                @endforeach
            </div>

            <div class="rw-foot">
                <div>
                    <span class="rw-label">Total Pesanan</span>
                    <span class="rw-total">Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>
                <button type="button" class="rw-btn"
                        data-pesan-lagi='@json($payload)'
                        data-cart-url="{{ $urlKeranjang }}">Pesan Lagi</button>
            </div>
        </div>
    @empty
        <div class="rw-card rw-kosong">Belum ada riwayat pembelian.</div>
    @endforelse

    {{-- Pagination --}}
    @if ($riwayat->lastPage() > 1)
        <nav class="rw-pagination">
            @if ($riwayat->onFirstPage())
                <span class="rw-page disabled">&lsaquo;</span>
            @else
                <a href="{{ $riwayat->previousPageUrl() }}" class="rw-page">&lsaquo;</a>
            @endif

            @for ($i = 1; $i <= $riwayat->lastPage(); $i++)
                <a href="{{ $riwayat->url($i) }}"
                   class="rw-page {{ $i == $riwayat->currentPage() ? 'active' : '' }}">{{ $i }}</a>
            @endfor

            @if ($riwayat->hasMorePages())
                <a href="{{ $riwayat->nextPageUrl() }}" class="rw-page">&rsaquo;</a>
            @else
                <span class="rw-page disabled">&rsaquo;</span>
            @endif
        </nav>
    @endif
</div>

<script src="{{ asset('js/riwayat.js') }}"></script>
@endsection
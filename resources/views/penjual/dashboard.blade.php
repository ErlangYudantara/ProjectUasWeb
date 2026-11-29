@extends('layouts.penjual')

@section('title', 'Antrean Pesanan - Mitra Kantin UPNVJ')

@section('content')

<header class="pj-title"><h1>Antrean Pesanan</h1></header>

<div id="antrean">

    @if (session('error'))
        <div class="pj-alert" role="alert">{{ session('error') }}</div>
    @endif

    <nav class="pj-tabs" aria-label="Filter antrean">
        <a href="{{ route('penjual.dashboard') }}" class="{{ $tab === 'semua' ? 'on' : '' }}">Semua ({{ $jumlah }})</a>
        <a href="{{ route('penjual.dashboard', ['tab' => 'sedang']) }}" class="{{ $tab === 'sedang' ? 'on' : '' }}">Sedang dibuat</a>
        <a href="{{ route('penjual.dashboard', ['tab' => 'siap']) }}" class="{{ $tab === 'siap' ? 'on' : '' }}">Siap ambil</a>
    </nav>

    @forelse ($antrean as $ot)
        @php
            $o        = $ot->order;
            $status   = $ot->status_pesanan;
            $siap     = $status === 'siap_diambil';
            $itemStan = $o->details->filter(fn ($d) => $d->menu && $d->menu->tenant_id === $ot->tenant_id);
            $totalStan = $itemStan->sum('subtotal');
        @endphp

        <article class="pj-card">

            <div class="pj-queue {{ $siap ? 'siap' : '' }}">
                <small>NO. ANTREAN</small>
                <strong>{{ $o->kode_antrean }}</strong>
                @if ($siap)
                    <span class="pj-pill ok"><x-icon name="check" :size="12" /> Di Rak Pick-Up</span>
                @else
                    <span class="pj-pill wait"><x-icon name="clock" :size="12" /> {{ $o->waktu_lalu }}</span>
                @endif
            </div>

            <div class="pj-detail">
                <h2>{{ $o->user->nama ?? 'Pembeli' }}</h2>

                <ul class="pj-items">
                    @foreach ($itemStan as $d)
                        <li>
                            <span>{{ $d->jumlah }}&times; {{ $d->menu->nama_menu ?? 'Menu dihapus' }}</span>
                            <em>Rp {{ number_format($d->subtotal, 0, ',', '.') }}</em>
                        </li>
                        @if ($d->catatan)
                            <li class="pj-item-note"><small>Catatan: {{ $d->catatan }}</small></li>
                        @endif
                    @endforeach
                </ul>

                @if ($o->catatan)
                    <p class="pj-note"><x-icon name="pencil" :size="15" /> <span><b>Catatan Khusus:</b> {{ $o->catatan }}</span></p>
                @endif

                @if ($siap)
                    <p class="pj-info"><x-icon name="smartphone" :size="15" /> <span>Notifikasi bel &amp; nomor panggil sudah terkirim ke ponsel pembeli.</span></p>
                @endif
            </div>

            <div class="pj-side-col">
                <div class="pj-total">
                    <small>TOTAL STAN INI</small>
                    <strong>Rp {{ number_format($totalStan, 0, ',', '.') }}</strong>
                </div>

                <form method="POST" action="{{ route('penjual.pesanan.status', $ot->id) }}">
                    @csrf
                    @method('PATCH')

                    <div class="pj-toggle">
                        @if ($status === 'sedang_disiapkan')
                            <span class="on" aria-current="true">Pesanan sedang dibuat</span>
                        @else
                            <button type="submit" name="status" value="sedang_disiapkan">Pesanan sedang dibuat</button>
                        @endif

                        @if ($siap)
                            <span class="on" aria-current="true">Pesanan siap diambil</span>
                        @else
                            <button type="submit" name="status" value="siap_diambil" @disabled($status === 'menunggu_konfirmasi')>Pesanan siap diambil</button>
                        @endif
                    </div>

                    @if ($siap)
                        <button type="submit" name="status" value="selesai" class="pj-done">Tandai Selesai (sudah diambil)</button>
                    @endif
                </form>
            </div>
        </article>
    @empty
        <div class="pj-empty">
            <x-icon name="bag" :size="32" />
            <h2>Belum ada pesanan</h2>
            <p>Pesanan dari pembeli akan muncul di sini secara otomatis.</p>
        </div>
    @endforelse

</div>
@endsection

@push('scripts')
    <script src="{{ asset('js/penjual.js') }}" defer></script>
@endpush
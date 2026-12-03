@extends('layouts.pembeli')

@section('title', 'Menu ' . ($stanTunggal->nama_stan ?? 'Stan') . ' - Kantin UPNVJ')

@section('content')

{{-- IDENTITAS STAN --}}
<section class="m-stan-header">
    <a href="{{ route('stan.index') }}" class="m-back-button" aria-label="Kembali ke daftar stan">
        <x-icon name="chevron-left" :size="22" />
    </a>

    <h1>{{ $stanTunggal->nama_stan }}</h1>

    @if ($stanTunggal->jam_buka && $stanTunggal->jam_tutup)
        <div class="m-stan-hours">
            <x-icon name="clock" :size="15" />
            <span>
                Jam Buka:
                <strong>
                    {{ str_replace(':', '.', substr($stanTunggal->jam_buka, 0, 5)) }}
                    –
                    {{ str_replace(':', '.', substr($stanTunggal->jam_tutup, 0, 5)) }}
                    WIB
                </strong>
            </span>
        </div>
    @endif
</section>

<div id="menuAjax">

    {{-- PENCARIAN MENU --}}
    <section class="m-search">
        <form method="GET" action="{{ route('menu.index') }}" class="m-search-row" role="search">

            <input type="hidden" name="stan" value="{{ $stanId }}">

            @if ($kategoriId)
                <input type="hidden" name="kategori" value="{{ $kategoriId }}">
            @endif

            <label class="m-input">
                <x-icon name="search" :size="20" />

                <input
                    type="text"
                    id="searchInput"
                    name="q"
                    value="{{ $q }}"
                    placeholder="Cari menu makanan atau minuman..."
                    autocomplete="off"
                    aria-label="Cari menu"
                >

                @if ($q !== '')
                    <a
                        href="{{ route('menu.index', array_filter(['stan' => $stanId, 'kategori' => $kategoriId])) }}"
                        class="m-clear"
                        aria-label="Hapus pencarian"
                    >
                        <x-icon name="x-circle" :size="18" />
                    </a>
                @endif
            </label>

            <button type="submit" class="btn btn-primary m-search-btn">
                <x-icon name="search" :size="16" />
                Cari
            </button>
        </form>
    </section>

    {{-- KATEGORI --}}
    <nav class="m-chips" aria-label="Kategori menu">

        <a
            href="{{ route('menu.index', array_filter(['stan' => $stanId, 'q' => $q])) }}"
            class="{{ $kategoriId ? '' : 'on' }}"
        >
            Semua Menu
        </a>

        @foreach ($categories as $c)
            <a
                href="{{ route('menu.index', array_filter(['stan' => $stanId, 'q' => $q, 'kategori' => $c->id])) }}"
                class="{{ $kategoriId == $c->id ? 'on' : '' }}"
            >
                {{ $c->nama_kategori }}
            </a>
        @endforeach

    </nav>

    {{-- DAFTAR MENU --}}
    @if ($menus->count())

        <div class="m-grid">

            @foreach ($menus as $m)
                <article class="m-card">

                    <div class="m-photo">
                        <img
                            src="{{ $m->foto_url }}"
                            alt="{{ $m->nama_menu }}"
                            loading="lazy"
                        >

                        {{-- TOMBOL FAVORIT --}}
                        <button
                            type="button"
                            class="m-favorite-btn"
                            data-favorite-button
                            data-id="{{ $m->id }}"
                            data-nama="{{ $m->nama_menu }}"
                            data-harga="{{ (int) $m->harga }}"
                            data-stan-id="{{ $m->tenant_id }}"
                            data-stan="{{ $m->tenant->nama_stan }}"
                            data-foto="{{ $m->foto_url }}"
                            aria-label="Tambahkan ke favorit"
                            aria-pressed="false"
                        >
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8Z"/>
                            </svg>
                        </button>
                    </div>

                    <div class="m-body">

                        <h3>{{ $m->nama_menu }}</h3>

                        <p>{{ $m->deskripsi }}</p>

                        <div class="m-buy">

                            <div>
                                <small>Harga</small>
                                <strong>
                                    Rp {{ number_format($m->harga, 0, ',', '.') }}
                                </strong>
                            </div>

                            @if ($m->status === 'tersedia' && $m->stok > 0)

                                <button
                                    type="button"
                                    class="m-add"
                                    data-id="{{ $m->id }}"
                                    data-nama="{{ $m->nama_menu }}"
                                    data-harga="{{ (int) $m->harga }}"
                                    data-stan-id="{{ $m->tenant_id }}"
                                    data-stan="{{ $m->tenant->nama_stan }}"
                                >
                                    <x-icon name="plus" :size="14" />
                                    Tambah
                                </button>

                            @else

                                <button type="button" class="m-add" disabled>
                                    Habis
                                </button>

                            @endif

                        </div>
                    </div>

                </article>
            @endforeach

        </div>

        {{-- INFORMASI DAN PAGINATION --}}
        <div class="m-results">

            <span class="m-info">
                <x-icon name="utensils" :size="16" />

                Menampilkan
                <b>{{ $menus->firstItem() }}</b>
                –
                <b>{{ $menus->lastItem() }}</b>
                dari
                <b>{{ $menus->total() }}</b>
                menu {{ $stanTunggal->nama_stan }}
            </span>

            @if ($menus->hasPages())
                @include('menu._pagination')
            @endif

        </div>

    @else

        <div class="m-empty">
            <x-icon name="search" :size="32" />

            <h3>Menu tidak ditemukan</h3>

            <p>
                Coba kata kunci lain, atau tampilkan semua menu.
            </p>

            <a
                href="{{ route('menu.index', ['stan' => $stanId]) }}"
                class="btn btn-primary btn-sm"
            >
                Lihat Semua Menu
            </a>
        </div>

    @endif

</div>

{{-- RINGKASAN KERANJANG --}}
<aside
    class="m-cartbar"
    id="cartBar"
    aria-live="polite"
    aria-hidden="true"
>
    <span class="m-cart-icon">
        <x-icon name="bag" :size="22" />
    </span>

    <div class="m-cart-info">

        <div class="m-cart-line">
            <strong id="cartCount">0 Menu Dipilih</strong>
            <span class="m-cart-pill" id="cartStan"></span>
        </div>

        <strong class="m-cart-total" id="cartTotal">
            Rp 0
        </strong>

    </div>

    <a href="{{ route('keranjang.index') }}" class="btn btn-primary m-cart-btn">
        Lihat Keranjang
        <x-icon name="arrow-right" :size="16" />
    </a>
</aside>

@endsection

@push('scripts')
    <script src="{{ asset('js/menu.js') }}" defer></script>
@endpush

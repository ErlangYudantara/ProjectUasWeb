@extends('layouts.pembeli')

@section('title', 'Daftar Stan - Kantin UPNVJ')

@section('topnav')
    @include('layouts._topnav')
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/stan.css') }}">
@endpush

@section('content')

<section class="s-search">
    <form method="GET" action="{{ route('stan.index') }}" role="search">
        <label class="s-input">
            <x-icon name="search" :size="20" />
            <input
                type="text"
                name="q"
                value="{{ $q }}"
                placeholder="Cari nama stan..."
                autocomplete="off"
                aria-label="Cari stan"
            >
        </label>

        <button type="submit" class="btn btn-primary s-btn">
            <x-icon name="search" :size="16" />
            Cari
        </button>
    </form>
</section>

@if ($tenants->count())
    <section class="s-panel">
        <div class="s-grid">
            @foreach ($tenants as $t)
                <article class="s-card">

                    <div class="s-photo">
                        <img
                            src="{{ $t->foto_url }}"
                            alt="{{ $t->nama_stan }}"
                            loading="lazy"
                        >

                        <span class="s-open">
                            <x-icon name="timer" :size="12" />
                            BUKA
                        </span>
                    </div>

                    <div class="s-body">

                        <div class="s-title">
                            <h3>{{ $t->nama_stan }}</h3>
                            <small>{{ $t->menus_count }} Menu</small>
                        </div>

                        @if ($t->deskripsi)
                            <p>{{ $t->deskripsi }}</p>
                        @endif

                        @if ($t->jam_buka && $t->jam_tutup)
                            <div class="s-jam">
                                <x-icon name="timer" :size="14" />
                                {{ str_replace(':', '.', substr($t->jam_buka, 0, 5)) }}
                                -
                                {{ str_replace(':', '.', substr($t->jam_tutup, 0, 5)) }}
                                WIB
                            </div>
                        @endif

                        <a
                            href="{{ route('menu.index', ['stan' => $t->id]) }}"
                            class="s-go"
                        >
                            <x-icon name="utensils" :size="16" />
                            Lihat Menu
                        </a>

                    </div>
                </article>
            @endforeach
        </div>
    </section>
@else
    <div class="s-empty">
        <h3>Stan tidak ditemukan</h3>
        <p>Coba kata kunci lain.</p>

        <a href="{{ route('stan.index') }}" class="btn btn-primary btn-sm">
            Lihat Semua Stan
        </a>
    </div>
@endif

@endsection

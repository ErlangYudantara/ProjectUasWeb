@extends('layouts.penjual')

@section('title', 'Kelola Menu - Mitra Kantin UPNVJ')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/penjual-menu.css') }}">
@endpush

@section('content')

<header class="pm-page-title">
    <h1>Kelola Menu</h1>
</header>

@if(session('success'))
    <div class="pm-alert success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="pm-alert error">
        {{ session('error') }}
    </div>
@endif

@if($errors->any())
    <div class="pm-alert error">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

{{-- FILTER KATEGORI --}}
<nav class="pm-filter" id="menuFilter">

    <a href="{{ route('penjual.menu.index') }}"
       class="pm-filter-item {{ !$kategoriAktif || $kategoriAktif === 'semua' ? 'active' : '' }}">
        Semua Menu ({{ $menus->count() }})
    </a>

    @foreach($categories as $category)
        <a href="{{ route('penjual.menu.index', ['kategori' => $category->id]) }}"
           class="pm-filter-item {{ (string)$kategoriAktif === (string)$category->id ? 'active' : '' }}">
            {{ $category->nama_kategori }}
        </a>
    @endforeach

</nav>

{{-- DAFTAR MENU --}}
<div class="pm-menu-grid">

    @forelse($menus as $menu)

        @php
            $tersedia = $menu->status === 'tersedia' && $menu->stok > 0;
            $totalTerjual = $menu->total_terjual ?? 0;
        @endphp

        <article class="pm-menu-card {{ !$tersedia ? 'pm-menu-unavailable' : '' }}">

            {{-- FOTO MENU --}}
            <div class="pm-menu-image">

                <img
                    src="{{ $menu->foto_url }}"
                    alt="{{ $menu->nama_menu }}"
                    onerror="this.src='{{ asset('images/logo-upnvj.png') }}'"
                >

                @unless($tersedia)
                    <div class="pm-image-overlay"></div>

                    <span class="pm-badge-empty">
                        Habis Hari Ini
                    </span>
                @endunless

            </div>

            {{-- INFORMASI MENU --}}
            <div class="pm-menu-content">

                <div class="pm-menu-category">
                    {{ $menu->category->nama_kategori ?? 'Tanpa Kategori' }}
                </div>

                <h2>{{ $menu->nama_menu }}</h2>

                <p class="pm-menu-description">
                    {{ $menu->deskripsi ?: 'Belum ada deskripsi menu.' }}
                </p>

                <div class="pm-menu-price-row">
                    <strong>
                        Rp{{ number_format($menu->harga, 0, ',', '.') }}
                    </strong>

                    <small>
                        Terjual {{ number_format($menu->total_terjual ?? 0, 0, ',', '.') }} hari ini
                    </small>
                </div>

            </div>

            {{-- AKSI MENU --}}
            <div class="pm-menu-actions">

                <form method="POST"
                    action="{{ route('penjual.menu.toggle-status', $menu->id) }}">
                    @csrf
                    @method('PATCH')

                    <button type="submit"
                            class="pm-delete-button"
                            title="Hapus menu"
                            aria-label="Hapus menu">

                        <svg xmlns="http://www.w3.org/2000/svg"
                            width="24"
                            height="24"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round">

                            <path d="M3 6h18"/>
                            <path d="M8 6V4h8v2"/>
                            <path d="M19 6l-1 14H6L5 6"/>
                            <path d="M10 11v5"/>
                            <path d="M14 11v5"/>

                        </svg>

                    </button>
                </form>

                <div class="pm-action-buttons">

                    {{-- Tombol Edit --}}
                    <a href="{{ route('penjual.menu.edit', $menu->id) }}"
                    class="pm-edit-button"
                    title="Edit Menu">
                        <x-icon name="pencil" :size="22" />
                    </a>

                    {{-- Tombol Hapus --}}
                    <form method="POST"
                        action="{{ route('penjual.menu.destroy', $menu->id) }}"
                        onsubmit="return confirm('Yakin ingin menghapus menu ini?')">
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="pm-delete-button"
                                title="Hapus Menu">
                            <x-icon name="trash-2" :size="22" />
                        </button>
                    </form>

                </div>
            </div>

        </article>

    @empty

        <div class="pm-empty">
            <h2>Belum Ada Menu</h2>
            <p>
                Mulai tambahkan menu makanan atau minuman dari stan kamu.
            </p>
        </div>

    @endforelse

    {{-- TAMBAH MENU --}}
    <a href="{{ route('penjual.menu.create') }}" class="pm-add-card">

        <span class="pm-add-icon">+</span>

        <strong>Tambah Menu Lainnya</strong>

        <p>
            Upload foto makanan/minuman, tentukan harga
            dan deskripsi, dan langsung mulai terima pesanan.
        </p>

    </a>

</div>

@endsection

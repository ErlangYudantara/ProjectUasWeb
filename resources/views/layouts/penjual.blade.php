<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Mitra Kantin UPNVJ')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/kantin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/penjual.css') }}">
    @stack('styles')
</head>
<body class="pj-body">

<div class="pj-shell">

    <aside class="pj-sidebar">
        <a href="{{ route('penjual.dashboard') }}" class="pj-brand">
            <span class="pj-brand-icon"><x-icon name="store" :size="20" /></span>
            <span><strong>Mitra Kantin UPNVJ</strong><small>Portal Tenant</small></span>
        </a>

        <nav class="pj-nav" aria-label="Menu penjual">
            <a href="{{ route('penjual.dashboard') }}"
            class="{{ request()->routeIs('penjual.dashboard') ? 'on' : '' }}">
                Antrean Pesanan
            </a>

            <a href="{{ route('penjual.menu.index') }}"
            class="{{ request()->routeIs('penjual.menu.*') ? 'on' : '' }}">
                Kelola Menu
            </a>

            <a href="{{ route('penjual.laporan.index') }}"
            class="{{ request()->routeIs('penjual.laporan.*') ? 'active' : '' }}">
                Laporan Penjualan
            </a>

            <a href="{{ route('penjual.profil.index') }}"
             class="{{ request()->routeIs('penjual.profil.*') ? 'on' : '' }}">
                Profil Toko
            </a>

        </nav>
        @if (Route::has('logout'))
            <form method="POST" action="{{ route('logout') }}" class="pj-logout">
                @csrf
                <button type="submit"><x-icon name="log-out" :size="15" /> Keluar</button>
            </form>
        @endif
    </aside>

    <div class="pj-main">
        <header class="pj-topbar">
            <button type="button" class="bell" aria-label="Notifikasi">
                <x-icon name="bell" :size="18" />
                @if ($adaNotif ?? false)<span class="bell-dot"></span>@endif
            </button>
            <div class="pj-user">
                <span><strong>{{ $tenant->nama_stan ?? auth()->user()->nama }}</strong><small>Pengelola Stan</small></span>
                <span class="pj-avatar"><x-icon name="user" :size="18" /></span>
            </div>
        </header>

        <main class="pj-content">
            @yield('content')
        </main>
    </div>
</div>

@stack('scripts')
</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Super Admin - Kantin UPNVJ')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    @stack('styles')
</head>
<body class="ad-body">

<aside class="ad-sidebar">
    <div class="ad-brand">
        <strong>Super Admin</strong>
        <small>KANTIN UPNVJ</small>
    </div>

    <nav class="ad-nav">
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard*') ? 'on' : '' }}">Dashboard</a>
        <a href="{{ route('admin.validasi') }}" class="{{ request()->routeIs('admin.validasi*') ? 'on' : '' }}">Validasi Akun Mitra</a>
        <a href="{{ route('admin.status-stan') }}" class="{{ request()->routeIs('admin.status-stan*') ? 'on' : '' }}">Status Stan </a>
        <a href="{{ route('admin.profil') }}"class="{{ request()->routeIs('admin.profil*') ? 'on' : '' }}">Profil Super Admin</a>    
    </nav>

    <form method="POST" action="{{ route('logout') }}" class="ad-logout">
        @csrf
        <button type="submit">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="m16 17 5-5-5-5"/><path d="M21 12H9"/></svg>
            Keluar
        </button>
    </form>
</aside>

<div class="ad-right">
    @hasSection('topbar')
        <header class="ad-topbar">
            <button type="button" class="ad-bell" aria-label="Notifikasi">
                <x-icon name="bell" :size="18" />
                @if ($adaNotif ?? false)<span class="ad-bell-dot"></span>@endif
            </button>
            <div class="ad-me">
                <strong>Super Admin</strong>
                <span class="ad-avatar"><x-icon name="user" :size="18" /></span>
            </div>
        </header>
    @endif

    <main class="ad-main">
        @yield('content')
    </main>
</div>

@stack('scripts')
</body>
</html>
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

    <form method="POST" action="{{ route('logout') }}" class="ad-logout"
      data-confirm-judul="Keluar dari Akun?"
      data-confirm-teks="Kamu akan keluar dari akun Super Admin. Untuk masuk lagi, kamu perlu login ulang."
      data-confirm-ok="Ya, Keluar"
      data-confirm-tipe="warn">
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
        <div class="ad-bell-wrap">
            <button type="button" id="adBell" class="ad-bell" aria-label="Notifikasi">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>
            </button>
        </div>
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
@include('admin._ui')
@stack('scripts')
</body>
</html>
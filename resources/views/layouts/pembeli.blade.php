<!DOCTYPE html>
<html lang="id">
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Kantin UPNVJ')</title>
    <meta name="user-id" content="{{ auth()->id() ?? 'guest' }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/kantin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/menu.css') }}">
    <link rel="stylesheet" href="{{ asset('css/user-menu.css') }}">
    <link rel="stylesheet" href="{{ asset('css/popup.css') }}">
    <style>
        .m-actions .pj-bell-wrap{position:relative}
        .m-actions .m-icon-link{position:relative}
        .m-actions button.m-icon-link{border:0;cursor:pointer;font:inherit}
        .by-dot{position:absolute;top:7px;right:8px;width:10px;height:10px;border-radius:50%;background:#f2b705;border:2px solid #fff}
        .by-dot[hidden]{display:none}
        .pj-notif-head{display:flex;align-items:center;justify-content:space-between;gap:10px}
        .pj-notif-clear{border:0;background:none;padding:0;font:inherit;font-size:12px;font-weight:700;color:#c0201c;cursor:pointer}
        .pj-notif-clear:hover{text-decoration:underline}
        .pj-notif-row{display:flex;align-items:stretch;border-bottom:1px solid #eef2fa}
        .pj-notif-row .pj-notif-item{flex:1;min-width:0;border-bottom:0}
        .pj-notif-x{flex:none;width:34px;border:0;background:none;font-size:18px;line-height:1;color:#9aa5b5;cursor:pointer}
        .pj-notif-x:hover{background:#fde2e0;color:#c0201c}
    </style>

    @stack('styles')
</head>
<body>

<header class="m-topbar">

    <a href="{{ route('landing') }}" class="m-brand">
        <img src="{{ asset('images/logo-upnvj.png') }}" alt="Logo UPN Veteran Jakarta">
        <span>
            <strong>Kantin UPNVJ</strong>
            <small>GREEN CAMPUS FOOD HALL</small>
        </span>
    </a>

    @if (!request()->routeIs('menu.index'))
        @hasSection('topnav')
            <nav class="m-topnav" aria-label="Navigasi utama">
                @yield('topnav')
            </nav>
        @endif
    @endif

    <div class="m-actions">

        <a href="{{ route('keranjang.index') }}" class="m-icon-link" aria-label="Keranjang">
            <x-icon name="shopping-cart" :size="20" />
            <span class="m-cart-badge" id="headerCartCount">0</span>
        </a>

        @auth
            <div class="pj-bell-wrap">
                <button type="button" class="m-icon-link" id="byBell" aria-label="Notifikasi">
                    <x-icon name="bell" :size="20" />
                    <span class="by-dot" id="byDot" hidden></span>
                </button>
            </div>
        @else
            <a href="{{ route('login') }}" class="m-icon-link" aria-label="Notifikasi">
                <x-icon name="bell" :size="20" />
            </a>
        @endauth

        @auth
            <x-user-menu />
        @else
            <a href="{{ route('login') }}" class="m-icon-link" aria-label="Masuk">
                <x-icon name="user" :size="20" />
            </a>
        @endauth

    </div>
</header>


<main class="m-page">
    @yield('content')
</main>

<footer class="m-footer">
    <div class="m-footer-brand">
        <span class="m-footer-icon">
            <x-icon name="leaf" :size="18" />
        </span>

        <span>
            <strong>UPNVJ Green Cafeteria</strong>
            <small>Pusat Kuliner Sehat &amp; Berkelanjutan Kampus Bela Negara</small>
        </span>
    </div>

    <div class="m-footer-links">
        <a href="#">Pusat Bantuan</a>
        <a href="#">Ketentuan Layanan</a>
        <span>&copy; {{ date('Y') }} UPN Veteran Jakarta</span>
    </div>
</footer>

<script src="{{ asset('js/dropdown.js') }}" defer></script>
<script src="{{ asset('js/keranjang-badge.js') }}" defer></script>
<script src="{{ asset('js/favorit.js') }}" defer></script>

@include('layouts._popup')
@auth
    @include('layouts._pembeli-bell')
@endauth
@stack('scripts')

</body>
</html>
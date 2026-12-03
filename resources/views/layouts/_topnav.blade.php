<a href="{{ route('landing') }}"
   class="m-nav-link {{ request()->routeIs('landing') ? 'active' : '' }}">
    Beranda
</a>

<a href="{{ route('stan.index') }}"
   class="m-nav-link {{ request()->routeIs('stan.index') ? 'active' : '' }}">
    Stan
</a>

<a href="{{ route('status-pesanan.index') }}"
   class="m-nav-link {{ request()->routeIs('status-pesanan.*') ? 'active' : '' }}">
    Riwayat Pembelian
</a>

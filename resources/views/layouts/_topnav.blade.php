<a href="{{ route('landing') }}"
   class="m-nav-link {{ request()->routeIs('landing') ? 'active' : '' }}">
    Beranda
</a>

<a href="{{ route('stan.index') }}"
   class="m-nav-link {{ request()->routeIs('stan.index') ? 'active' : '' }}">
    Stan
</a>

<a href="{{ route('pembeli.riwayat') }}"
   class="m-nav-link {{ request()->routeIs('pembeli.riwayat') ? 'active' : '' }}">
    Riwayat Pembelian
</a>
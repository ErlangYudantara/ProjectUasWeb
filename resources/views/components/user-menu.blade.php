@php $u = auth()->user(); @endphp

<details class="um">
    <summary class="um-btn" aria-label="Menu akun">
        <x-icon name="user" :size="18" />
    </summary>

    <div class="um-panel">
        <div class="um-head">
            <span class="um-ava"><x-icon name="user" :size="20" /></span>

            <div class="um-id">
                <strong>{{ $u->nama }}</strong>
                <small>{{ $u->email }}</small>
            </div>
        </div>

        <button type="button" class="um-item" id="openFavoriteModal">
            <span class="um-favorite-icon">♥</span>
            Favorit Saya
            <span class="um-favorite-count" id="favoriteMenuCount">0</span>
        </button>

        <a href="{{ route('profil') }}" class="um-item">
            <x-icon name="user" :size="16" />
            Profil Saya
        </a>

        @if (Route::has('logout'))
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="um-item danger">
                    <x-icon name="log-out" :size="16" />
                    Keluar
                </button>
            </form>
        @endif
    </div>
</details>

{{-- POPUP FAVORIT --}}
<div class="fav-overlay" id="favoriteModal" aria-hidden="true">
    <section class="fav-modal" role="dialog" aria-modal="true" aria-labelledby="favoriteTitle">

        <header class="fav-header">
            <div class="fav-heading">
                <span class="fav-heading-icon">♥</span>

                <div>
                    <h2 id="favoriteTitle">Menu Favorit Saya</h2>
                    <p id="favoriteSubtitle">0 Menu Disimpan</p>
                </div>
            </div>

            <button type="button" class="fav-close" id="closeFavoriteModal" aria-label="Tutup">
                &times;
            </button>
        </header>

        <div class="fav-content" id="favoriteList">
            <div class="fav-empty">
                <span>♡</span>
                <strong>Belum ada menu favorit</strong>
                <p>Tekan ikon hati pada menu untuk menyimpannya di sini.</p>
            </div>
        </div>

        <footer class="fav-footer">
            <a href="{{ route('profil') }}" class="fav-manage">Kelola di Profil</a>

            <button type="button" class="fav-order-all" id="orderAllFavorites">
                <x-icon name="shopping-cart" :size="17" />
                Pesan Semua Favorit
            </button>
        </footer>

    </section>
</div>
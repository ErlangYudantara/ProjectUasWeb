@extends('layouts.auth')

@section('title', 'Status Pendaftaran Stan - Kantin UPNVJ')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/authpenjual.css') }}">
@endpush

@section('content')
@php
    $status  = $tenant->status_verifikasi ?? 'menunggu';
    $ditolak = $status === 'ditolak';
@endphp

<div class="login-page">
    <div class="ps-card"
         id="ps-card"
         data-status="{{ $status }}"
         data-url="{{ route('penjual.status') }}"
         data-dashboard="{{ route('penjual.dashboard') }}">

        @if (session('success'))
            <div class="auth-success">{{ session('success') }}</div>
        @endif

        {{-- Ikon + cincin berputar --}}
        <div class="ps-visual {{ $status }}">
            <span class="ps-ring" aria-hidden="true"></span>
            <span class="ps-icon {{ $status }}">
                <x-icon :name="$ditolak ? 'x-circle' : 'clock'" :size="30" />
            </span>
        </div>

        @if ($ditolak)
            <h1>Pendaftaran Belum Disetujui</h1>
            <p>Mohon maaf, pendaftaran stan Anda belum dapat disetujui oleh admin.</p>
            @if ($tenant && $tenant->catatan_verifikasi)
                <div class="ps-note">
                    <strong>Catatan admin</strong>
                    <span>{{ $tenant->catatan_verifikasi }}</span>
                </div>
            @endif
        @else
            <h1>Menunggu Validasi Admin</h1>
            <p>Terima kasih sudah mendaftar. Admin sedang memeriksa data stan Anda. Anda bisa mulai berjualan setelah akun disetujui.</p>
            <div class="ps-wait" role="status">
                Menunggu validasi admin
                <span class="ps-dots" aria-hidden="true"><span></span><span></span><span></span></span>
            </div>
        @endif

        {{-- Langkah proses --}}
        <ol class="ps-steps" aria-label="Tahapan verifikasi">
            <li class="done">
                <span class="ps-dot">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                </span>
                Pendaftaran terkirim
            </li>
            <li class="{{ $ditolak ? 'error done' : 'active done' }}">
                <span class="ps-dot">
                    @if ($ditolak)
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
                    @else
                        2
                    @endif
                </span>
                {{ $ditolak ? 'Ditolak admin' : 'Diperiksa admin' }}
            </li>
            <li>
                <span class="ps-dot">3</span>
                Akun aktif
            </li>
        </ol>

        @if ($tenant)
            <dl class="ps-info">
                <div><dt>Nama Stan</dt><dd>{{ $tenant->nama_stan }}</dd></div>
                <div><dt>Jam Operasional</dt><dd>{{ substr($tenant->jam_buka, 0, 5) }} - {{ substr($tenant->jam_tutup, 0, 5) }} WIB</dd></div>
            </dl>
        @endif

        <div class="ps-actions">
            <a href="{{ route('penjual.status') }}" class="ps-btn ghost" id="ps-refresh">Muat Ulang Status</a>
            @if (Route::has('logout'))
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="ps-btn">Keluar</button>
                </form>
            @endif
        </div>

        @unless ($ditolak)
            <small class="ps-hint">Status diperiksa otomatis setiap 10 detik.</small>
        @endunless
    </div>
</div>

<script>
(function () {
    var card = document.getElementById('ps-card');
    var btn  = document.getElementById('ps-refresh');
    if (!card) return;

    var statusSekarang = card.dataset.status;
    var url        = card.dataset.url;
    var dashboard  = card.dataset.dashboard;
    var sibuk      = false;

    function cek(manual) {
        if (sibuk) return;
        sibuk = true;
        if (manual && btn) btn.classList.add('loading');

        fetch(url, {
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html' },
            credentials: 'same-origin'
        })
        .then(function (res) {
            // dialihkan ke halaman lain (dashboard, atau login bila sesi habis)
            if (res.redirected && res.url.indexOf('/penjual/status') === -1) {
                window.location.href = res.url;
                return null;
            }
            return res.text();
        })
        .then(function (html) {
            if (!html) return;
            var doc  = new DOMParser().parseFromString(html, 'text/html');
            var baru = doc.getElementById('ps-card');
            var s    = baru ? baru.dataset.status : null;

            if (s === 'disetujui') {
                window.location.href = dashboard;
            } else if (s && s !== statusSekarang) {
                window.location.reload();   // mis. berubah menjadi ditolak
            }
        })
        .catch(function () { /* jaringan putus: coba lagi di putaran berikutnya */ })
        .then(function () {
            sibuk = false;
            if (btn) btn.classList.remove('loading');
        });
    }

    // tombol "Muat Ulang Status" tanpa memuat ulang seluruh halaman
    if (btn) {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            cek(true);
        });
    }

    // otomatis tiap 10 detik selama masih menunggu
    if (statusSekarang === 'menunggu') {
        setInterval(function () {
            if (!document.hidden) cek(false);
        }, 10000);
    }
})();
</script>
@endsection
@extends('layouts.auth')

@section('title', 'Status Pendaftaran Stan - Kantin UPNVJ')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/auth-penjual.css') }}">
@endpush

@section('content')
@php $status = $tenant->status_verifikasi ?? 'menunggu'; @endphp

<div class="login-page">
    <div class="ps-card">

        @if (session('success'))
            <div class="auth-success">{{ session('success') }}</div>
        @endif

        <span class="ps-icon {{ $status }}">
            <x-icon :name="$status === 'ditolak' ? 'x-circle' : 'clock'" :size="30" />
        </span>

        @if ($status === 'ditolak')
            <h1>Pendaftaran Belum Disetujui</h1>
            <p>Mohon maaf, pendaftaran stan Anda belum dapat disetujui oleh admin.</p>
            @if ($tenant && $tenant->catatan_verifikasi)
                <div class="ps-note">
                    <strong>Catatan admin</strong>
                    <span>{{ $tenant->catatan_verifikasi }}</span>
                </div>
            @endif
        @else
            <h1>Akun Sedang Diverifikasi</h1>
            <p>Terima kasih sudah mendaftar. Admin sedang memeriksa data stan Anda. Anda bisa mulai berjualan setelah akun disetujui.</p>
        @endif

        @if ($tenant)
            <dl class="ps-info">
                <div><dt>Nama Stan</dt><dd>{{ $tenant->nama_stan }}</dd></div>
                <div><dt>Jam Operasional</dt><dd>{{ substr($tenant->jam_buka, 0, 5) }} - {{ substr($tenant->jam_tutup, 0, 5) }} WIB</dd></div>
            </dl>
        @endif

        <div class="ps-actions">
            <a href="{{ route('penjual.status') }}" class="ps-btn ghost">Muat Ulang Status</a>
            @if (Route::has('logout'))
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="ps-btn">Keluar</button>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
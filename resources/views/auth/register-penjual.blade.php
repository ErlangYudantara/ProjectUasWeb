@extends('layouts.auth')

@section('title', 'Daftar Sebagai Penjual - Kantin UPNVJ')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/auth-penjual.css') }}">
@endpush

@section('content')
<div class="register-page penjual-register">

    <div class="register-university">
        <div class="university-logo">UPN</div>
        <div class="university-text">
            <strong>GREEN CAMPUS KANTIN</strong>
            <span>Pendaftaran Mitra Stan Kantin</span>
        </div>
    </div>

    <div class="register-card">

        <div class="register-icon">
            <x-icon name="store" :size="27" />
        </div>

        <div class="register-heading">
            <h1>Daftar Sebagai Penjual</h1>
            <p>Daftarkan stan Anda. Akun akan diverifikasi admin<br>sebelum dapat mulai berjualan.</p>
        </div>

        <form action="{{ route('register.penjual.process') }}" method="POST">
            @csrf

            <h2 class="pr-sec"><x-icon name="user" :size="16" /> Data Pemilik</h2>

            <div class="register-field">
                <label for="nama">Nama Lengkap</label>
                <div class="register-input">
                    <span class="register-input-icon"><x-icon name="user" :size="19" /></span>
                    <input type="text" id="nama" name="nama" placeholder="Nama pemilik stan" value="{{ old('nama') }}" required autocomplete="name">
                </div>
                @error('nama') <small class="auth-error">{{ $message }}</small> @enderror
            </div>

            <div class="register-field">
                <label for="register-email">Email</label>
                <div class="register-input">
                    <span class="register-input-icon email-icon">@</span>
                    <input type="email" id="register-email" name="email" placeholder="email@contoh.com" value="{{ old('email') }}" required autocomplete="email">
                </div>
                @error('email') <small class="auth-error">{{ $message }}</small> @enderror
            </div>

            <div class="pr-cols">
                <div class="register-field">
                    <label for="register-password">Kata Sandi</label>
                    <div class="register-input">
                        <span class="register-input-icon"><x-icon name="lock" :size="19" /></span>
                        <input type="password" id="register-password" name="password" placeholder="Minimal 8 karakter" required autocomplete="new-password">
                        <button type="button" class="toggle-password" data-target="register-password" aria-label="Tampilkan kata sandi"><x-icon name="eye" :size="20" /></button>
                    </div>
                    @error('password') <small class="auth-error">{{ $message }}</small> @enderror
                </div>

                <div class="register-field">
                    <label for="password-confirmation">Konfirmasi Kata Sandi</label>
                    <div class="register-input">
                        <span class="register-input-icon"><x-icon name="lock" :size="19" /></span>
                        <input type="password" id="password-confirmation" name="password_confirmation" placeholder="Ulangi kata sandi" required autocomplete="new-password">
                        <button type="button" class="toggle-password" data-target="password-confirmation" aria-label="Tampilkan konfirmasi kata sandi"><x-icon name="eye" :size="20" /></button>
                    </div>
                </div>
            </div>

            <h2 class="pr-sec"><x-icon name="store" :size="16" /> Data Stan</h2>

            <div class="register-field">
                <label for="nama_stan">Nama Stan</label>
                <div class="register-input">
                    <span class="register-input-icon"><x-icon name="store" :size="19" /></span>
                    <input type="text" id="nama_stan" name="nama_stan" placeholder="Contoh: Kedai Bu Sri" value="{{ old('nama_stan') }}" required>
                </div>
                @error('nama_stan') <small class="auth-error">{{ $message }}</small> @enderror
            </div>

            <div class="pr-cols">
                <div class="register-field">
                    <label for="jam_buka">Jam Buka</label>
                    <div class="register-input">
                        <span class="register-input-icon"><x-icon name="clock" :size="19" /></span>
                        <input type="time" id="jam_buka" name="jam_buka" value="{{ old('jam_buka', '07:30') }}" required>
                    </div>
                    @error('jam_buka') <small class="auth-error">{{ $message }}</small> @enderror
                </div>

                <div class="register-field">
                    <label for="jam_tutup">Jam Tutup</label>
                    <div class="register-input">
                        <span class="register-input-icon"><x-icon name="clock" :size="19" /></span>
                        <input type="time" id="jam_tutup" name="jam_tutup" value="{{ old('jam_tutup', '16:30') }}" required>
                    </div>
                    @error('jam_tutup') <small class="auth-error">{{ $message }}</small> @enderror
                </div>
            </div>

            <div class="register-terms">
                <input type="checkbox" id="terms" name="terms" value="1" required {{ old('terms') ? 'checked' : '' }}>
                <label for="terms">Saya menyatakan data di atas benar dan menyetujui bahwa stan saya akan diverifikasi oleh admin sebelum dapat berjualan.</label>
            </div>
            @error('terms') <small class="auth-error">{{ $message }}</small> @enderror

            <button type="submit" class="register-submit">
                Daftarkan Stan
                <span>→</span>
            </button>
        </form>

        <div class="register-divider">
            <span></span>
            <p>ATAU</p>
            <span></span>
        </div>

        <div class="register-login">
            <p>Sudah punya akun Kantin?</p>
            <a href="{{ route('login') }}">Masuk Sekarang <span>⇥</span></a>
        </div>

    </div>
</div>
@endsection
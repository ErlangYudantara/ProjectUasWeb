@extends('layouts.auth')

@section('title', 'Daftar Sebagai Penjual - Kantin UPNVJ')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/auth-penjual.css') }}">
@endpush

@section('content')
<div class="register-page penjual-register">

    <div class="register-card">

        <div class="register-icon">
            <svg viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2.3"
                stroke-linecap="round" stroke-linejoin="round">
                <path d="M7 3v7"/>
                <path d="M4 3v4a3 3 0 0 0 6 0V3"/>
                <path d="M7 10v11"/>
                <path d="M17 3v18"/>
                <path d="M17 3c-3 3-3 7-3 10h3"/>
            </svg>
        </div>

        <div class="register-heading">
            <h1>Daftar Sebagai Penjual</h1>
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
                    <span class="register-input-icon">
                        <svg viewBox="0 0 24 24" width="19" height="19" fill="none"
                            stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 12a9 9 0 1 0 3-6.7L3 8"/>
                            <path d="M3 3v5h5"/>
                            <rect x="9" y="11" width="6" height="5" rx="1"/>
                            <path d="M10 11V9.5a2 2 0 0 1 4 0V11"/>
                        </svg>
                    </span>
                    <input type="password" id="password-confirmation" name="password_confirmation" placeholder="Ulangi kata sandi" required autocomplete="new-password">
                    <button type="button" class="toggle-password" data-target="password-confirmation" aria-label="Tampilkan konfirmasi kata sandi"><x-icon name="eye" :size="20" /></button>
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

    <div class="register-sso">
        <svg viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2"
            stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"/>
            <path d="m9 12 2 2 4-4"/>
        </svg>
        <span>Single Sign-On Terintegrasi UPNVJ</span>
    </div>

    <div class="register-copyright">
        © {{ date('Y') }} UPN Veteran Jakarta. Sistem Pemesanan Kantin Terpadu.
        <span>•</span>
        Pusat Bantuan Kampus
    </div>

</div>
<script>
    document.querySelectorAll('#jam_buka, #jam_tutup').forEach(function (input) {
        input.addEventListener('click', function () {
            try {
                input.showPicker();
            } catch (e) {
                // browser lama: jam tetap bisa diketik manual
            }
        });
    });
</script>
@endsection
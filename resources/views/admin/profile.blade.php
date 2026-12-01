@extends('layouts.admin')

@section('title', 'Profil Super Admin - Kantin UPNVJ')
@section('topbar', '1')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin-profile.css') }}">
@endpush

@section('content')

<header class="ad-head ap-page-head">
    <h1>Profil Super Admin</h1>
</header>

{{-- INFORMASI AKUN DAN KONTAK --}}
<section class="ap-card ap-contact-card">

    <div class="ap-card-heading">
        <span class="ap-heading-icon green">
            <svg viewBox="0 0 24 24">
                <rect x="4" y="5" width="16" height="16" rx="2"/>
                <path d="M9 5V3h6v2M8 11h8M8 15h3M15 15h1"/>
                <circle cx="12" cy="8" r="1"/>
            </svg>
        </span>

        <h2>Informasi Akun &amp; Kontak</h2>

        <button
            type="button"
            class="ap-edit-info"
            id="openProfileModal"
            title="Edit informasi akun"
            aria-label="Edit informasi akun"
        >
            <svg viewBox="0 0 24 24">
                <path d="M12 20h9"/>
                <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z"/>
            </svg>
        </button>
    </div>

    @if (session('contact_success'))
        <div class="ap-alert success">
            {{ session('contact_success') }}
        </div>
    @endif

    {{-- TAMPILAN INFORMASI AKUN --}}
    <div class="ap-contact-grid">

        {{-- NAMA --}}
        <div class="ap-field">
            <label for="ap-name">Nama Lengkap &amp; Gelar</label>

            <div class="ap-input-wrap">
                <svg viewBox="0 0 24 24">
                    <circle cx="12" cy="8" r="3.5"/>
                    <path d="M5 20c0-4 3-6 7-6s7 2 7 6"/>
                </svg>
                
                <input
                    type="text"
                    id="edit-username"
                    name="username"
                    value="{{ old('username', $user->username) }}"
                    placeholder="Masukkan username administrator"
                    maxlength="50"
                    required
                >
            </div>
        </div>

        {{-- USERNAME --}}
        <div class="ap-field">
            <label for="ap-username">Username Administrator</label>

            <div class="ap-input-wrap readonly-blue">
                <svg viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M15.5 9.5c-.5-1-1.5-1.5-3-1.5-2 0-3.5 1.2-3.5 3s1.5 3 3.5 3c1.5 0 2.5-.5 3-1.5"/>
                </svg>

                <input
                    id="ap-username"
                    type="text"
                    value="{{ $user->username }}"
                    readonly
                >
            </div>

            <small class="ap-field-note">
                Ditetapkan resmi oleh UPT TIK UPNVJ
            </small>
        </div>

        {{-- EMAIL --}}
        <div class="ap-field">
            <div class="ap-label-row">
                <label for="ap-email">Email Kedinasan UPNVJ</label>

                <span class="ap-verified">
                    <svg viewBox="0 0 24 24">
                        <path d="M12 3 14 5l3-.2.8 2.8 2.2 2-1.2 2.8.5 3-2.8 1-1.5 2.5-3-.8-3 .8-1.5-2.5-2.8-1 .5-3L4 11.6l2.2-2 .8-2.8 3 .2 2-2Z"/>
                        <path d="m9 12 2 2 4-4"/>
                    </svg>
                    Terverifikasi SSO
                </span>
            </div>

            <div class="ap-input-wrap">
                <svg viewBox="0 0 24 24">
                    <rect x="3" y="5" width="18" height="14" rx="2"/>
                    <path d="m4 7 8 6 8-6"/>
                </svg>

                <input
                    id="ap-email"
                    type="email"
                    value="{{ $user->email }}"
                    readonly
                >
            </div>
        </div>

        {{-- NOMOR KONTAK --}}
        <div class="ap-field">
            <label for="ap-phone">Nomor Kontak / WhatsApp Darurat</label>

            <div class="ap-input-wrap">
                <svg viewBox="0 0 24 24">
                    <path d="M5 3h4l2 5-3 2c1.5 3 3 4.5 6 6l2-3 5 2v4c0 1-1 2-2 2C10 20 4 14 3 5c0-1 1-2 2-2Z"/>
                </svg>

                <input
                    id="ap-phone"
                    type="text"
                    value="{{ $user->no_whatsapp }}"
                    readonly
                >
            </div>
        </div>

    </div>

    <div class="ap-contact-footer">
        <p class="ap-info-note">
            <svg viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="9"/>
                <path d="M12 11v5M12 8h.01"/>
            </svg>
            Perubahan informasi akun dapat dilakukan melalui tombol edit.
        </p>
    </div>

</section>


{{-- POPUP EDIT INFORMASI AKUN --}}
<div
    class="ap-modal"
    id="profileModal"
    aria-hidden="true"
    data-has-errors="{{ $errors->getBag('profile')->any() ? 'true' : 'false' }}"
>
    <div class="ap-modal-overlay" id="closeProfileModal"></div>

    <div
        class="ap-modal-content"
        role="dialog"
        aria-modal="true"
        aria-labelledby="profileModalTitle"
    >

        <div class="ap-modal-header">
            <div>
                <h2 id="profileModalTitle">Edit Informasi Akun</h2>
                <p>Perbarui informasi akun dan kontak administrator.</p>
            </div>

            <button
                type="button"
                class="ap-modal-close"
                id="closeProfileModalButton"
                aria-label="Tutup popup"
            >
                &times;
            </button>
        </div>

        @if ($errors->getBag('profile')->any())
            <div class="ap-alert error">
                @foreach ($errors->getBag('profile')->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form
            action="{{ route('admin.profil.informasi') }}"
            method="POST"
            id="profileEditForm"
        >
            @csrf
            @method('PUT')

            <div class="ap-modal-body">

                {{-- NAMA LENGKAP --}}
                <div class="ap-field">
                    <label for="edit-nama">Nama Lengkap &amp; Gelar</label>

                    <div class="ap-input-wrap">
                        <svg viewBox="0 0 24 24">
                            <circle cx="12" cy="8" r="3.5"/>
                            <path d="M5 20c0-4 3-6 7-6s7 2 7 6"/>
                        </svg>

                        <input
                            type="text"
                            id="edit-nama"
                            name="nama"
                            value="{{ old('nama', $user->nama) }}"
                            placeholder="Masukkan nama lengkap"
                            maxlength="255"
                            required
                        >
                    </div>
                </div>

                {{-- USERNAME --}}
                <div class="ap-field">
                    <label for="edit-username">Username Administrator</label>

                    <div class="ap-input-wrap">
                        <svg viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="9"/>
                            <path d="M15.5 9.5c-.5-1-1.5-1.5-3-1.5-2 0-3.5 1.2-3.5 3s1.5 3 3.5 3c1.5 0 2.5-.5 3-1.5"/>
                        </svg>

                        <input
                            type="text"
                            id="edit-username"
                            name="username"
                            value="{{ old('username', $user->username) }}"
                            placeholder="Masukkan username administrator"
                            maxlength="50"
                            required
                        >
                    </div>

                    <small class="ap-field-note">
                        Username hanya boleh menggunakan huruf, angka, tanda hubung, dan garis bawah.
                    </small>
                </div>

                {{-- EMAIL TIDAK DAPAT DIEDIT --}}
                <div class="ap-field">
                    <label for="edit-email">Email Kedinasan UPNVJ</label>

                    <div class="ap-input-wrap readonly-blue">
                        <svg viewBox="0 0 24 24">
                            <rect x="3" y="5" width="18" height="14" rx="2"/>
                            <path d="m4 7 8 6 8-6"/>
                        </svg>

                        <input
                            type="email"
                            id="edit-email"
                            value="{{ $user->email }}"
                            readonly
                        >
                    </div>

                    <small class="ap-field-note">
                        Email tidak dapat diubah karena terhubung dengan akun SSO.
                    </small>
                </div>

                {{-- NOMOR WHATSAPP --}}
                <div class="ap-field">
                    <label for="edit-no-whatsapp">Nomor Kontak / WhatsApp Darurat</label>

                    <div class="ap-input-wrap">
                        <svg viewBox="0 0 24 24">
                            <path d="M5 3h4l2 5-3 2c1.5 3 3 4.5 6 6l2-3 5 2v4c0 1-1 2-2 2C10 20 4 14 3 5c0-1 1-2 2-2Z"/>
                        </svg>

                        <input
                            type="text"
                            id="edit-no-whatsapp"
                            name="no_whatsapp"
                            value="{{ old('no_whatsapp', $user->no_whatsapp) }}"
                            placeholder="Masukkan nomor WhatsApp"
                            maxlength="20"
                            required
                        >
                    </div>
                </div>

            </div>

            <div class="ap-modal-footer">
                <button
                    type="button"
                    class="ap-modal-cancel"
                    id="cancelProfileModal"
                >
                    Batal
                </button>

                <button type="submit" class="ap-primary-button">
                    <svg viewBox="0 0 24 24">
                        <path d="M5 3h12l4 4v14H3V3h2Z"/>
                        <path d="M7 3v6h10V3M7 21v-7h10v7"/>
                    </svg>
                    Simpan Perubahan
                </button>
            </div>

        </form>

    </div>
</div>


{{-- KEAMANAN DAN GANTI KATA SANDI --}}
<section class="ap-card ap-security-card">

    <div class="ap-card-heading">
        <span class="ap-heading-icon gold">
            <svg viewBox="0 0 24 24">
                <path d="M4 12a8 8 0 1 0 2.3-5.6L4 8.5"/>
                <path d="M4 4v4.5h4.5"/>
                <circle cx="12" cy="12" r="2.5"/>
                <path d="M12 9.5V6"/>
            </svg>
        </span>

        <h2>Keamanan &amp; Ganti Kata Sandi</h2>
    </div>

    @if (session('password_success'))
        <div class="ap-alert success">
            {{ session('password_success') }}
        </div>
    @endif

    @if ($errors->getBag('password')->any())
        <div class="ap-alert error">
            @foreach ($errors->getBag('password')->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('admin.profil.password') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="ap-password-grid">

            {{-- KATA SANDI LAMA --}}
            <div class="ap-field">
                <label for="current_password">Kata Sandi Lama</label>

                <div class="ap-input-wrap password-wrap">
                    <svg viewBox="0 0 24 24">
                        <circle cx="8" cy="15" r="3"/>
                        <path d="m10.5 13 8-8 3 3-2 2-2-2-2 2 2 2-2 2"/>
                    </svg>

                    <input
                        id="current_password"
                        type="password"
                        name="current_password"
                        placeholder="••••••••••••"
                        autocomplete="current-password"
                        required
                    >

                    <button
                        type="button"
                        class="ap-eye"
                        data-toggle-password="current_password"
                        aria-label="Tampilkan kata sandi"
                    >
                        <svg viewBox="0 0 24 24">
                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>
            </div>

            {{-- KATA SANDI BARU --}}
            <div class="ap-field">
                <label for="password">Kata Sandi Baru</label>

                <div class="ap-input-wrap password-wrap">
                    <svg viewBox="0 0 24 24">
                        <rect x="4" y="10" width="16" height="11" rx="2"/>
                        <path d="M8 10V7a4 4 0 0 1 8 0v3"/>
                    </svg>

                    <input
                        id="password"
                        type="password"
                        name="password"
                        placeholder="Masukkan sandi baru"
                        autocomplete="new-password"
                        required
                    >

                    <button
                        type="button"
                        class="ap-eye"
                        data-toggle-password="password"
                        aria-label="Tampilkan kata sandi"
                    >
                        <svg viewBox="0 0 24 24">
                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>
            </div>

            {{-- KONFIRMASI KATA SANDI --}}
            <div class="ap-field">
                <label for="password_confirmation">Konfirmasi Sandi Baru</label>

                <div class="ap-input-wrap password-wrap">
                    <svg viewBox="0 0 24 24">
                        <circle cx="9" cy="12" r="7"/>
                        <path d="m6 12 2 2 4-4M16 8l4 4-4 4"/>
                    </svg>

                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        placeholder="Ulangi sandi baru"
                        autocomplete="new-password"
                        required
                    >

                    <button
                        type="button"
                        class="ap-eye"
                        data-toggle-password="password_confirmation"
                        aria-label="Tampilkan kata sandi"
                    >
                        <svg viewBox="0 0 24 24">
                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>
            </div>

        </div>

        <div class="ap-security-footer">

            <div class="ap-security-info">
                <span class="ap-shield">
                    <svg viewBox="0 0 24 24">
                        <path d="M12 3 20 6v5c0 5-3.5 8-8 10-4.5-2-8-5-8-10V6l8-3Z"/>
                    </svg>
                </span>

                <div>
                    <strong>Kriteria Keamanan Sandi</strong>
                    <p>Min. 8 karakter, kombinasi huruf besar, kecil, angka, dan simbol (@, #, $, !).</p>
                </div>
            </div>

            <button type="submit" class="ap-primary-button">
                <svg viewBox="0 0 24 24">
                    <circle cx="8" cy="15" r="3"/>
                    <path d="m10.5 13 8-8 3 3-2 2-2-2-2 2 2 2-2 2"/>
                </svg>
                Ganti Kata Sandi
            </button>

        </div>
    </form>

</section>

@endsection

@push('scripts')
    <script src="{{ asset('js/admin-profile.js') }}" defer></script>
@endpush

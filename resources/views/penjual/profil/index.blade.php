@extends('layouts.penjual')

@section('title', 'Profil Toko')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/penjual-profil.css') }}">
@endpush

@section('content')
@php
    $fmt = fn ($t) => $t ? str_replace(':', '.', substr($t, 0, 5)) : null;
    $jam = ($tenant->jam_buka && $tenant->jam_tutup)
        ? $fmt($tenant->jam_buka) . ' - ' . $fmt($tenant->jam_tutup) . ' WIB'
        : '-';

    // Buka popup otomatis kalau validasi informasi utama gagal
    $modalError = $errors->hasAny(['nama_stan', 'nama_pemilik', 'no_whatsapp', 'jam_buka', 'jam_tutup', 'foto']);
@endphp

<div class="pf-head"><h1>Profil Toko</h1></div>

@if (session('success'))
    <div class="pf-alert ok">{{ session('success') }}</div>
@endif

{{-- Kartu ringkasan --}}
<div class="pf-card">
    @if ($tenant->foto)
        <img src="{{ asset('storage/' . $tenant->foto) }}" alt="{{ $tenant->nama_stan }}">
    @else
        <div class="pf-noimg"></div>
    @endif
    <h2>{{ $tenant->nama_stan }}</h2>
</div>

{{-- ===== INFORMASI UTAMA (hanya tampil) ===== --}}
<h3 class="pf-section bar">
    Informasi Utama
    <button type="button" class="pf-edit" data-open="modalInfo" aria-label="Edit informasi utama">
        <svg class="pf-ico" viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
    </button>
</h3>

<div class="pf-grid">
    <div class="pf-field">
        <label>Nama Kantin <span class="req">*</span></label>
        <div class="pf-input">
            <x-icon name="store" :size="16" />
            <input type="text" value="{{ $tenant->nama_stan }}" readonly>
        </div>
    </div>

    <div class="pf-field">
        <label>Nama Pemilik <span class="req">*</span></label>
        <div class="pf-input">
            <x-icon name="user" :size="16" />
            <input type="text" value="{{ $user->nama }}" readonly>
        </div>
    </div>

    <div class="pf-field">
        <label>No. WhatsApp / HP <span class="req">*</span></label>
        <div class="pf-input">
            <svg class="pf-ico" viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
            <input type="text" value="{{ $user->no_whatsapp ?: '-' }}" readonly>
        </div>
    </div>

    <div class="pf-field">
        <label>Jam Operasional Pelayanan</label>
        <div class="pf-input">
            <x-icon name="clock" :size="16" />
            <input type="text" value="{{ $jam }}" readonly>
        </div>
    </div>
</div>

{{-- ===== GANTI KATA SANDI (form sendiri) ===== --}}
<form method="POST" action="{{ route('penjual.profil.password') }}">
    @csrf
    @method('PUT')

    <h3 class="pf-section plain">
        <svg class="pf-ico" viewBox="0 0 24 24"><rect width="18" height="11" x="3" y="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
        Ganti Kata Sandi
    </h3>

    <div class="pf-grid pf-pass">
        @php
            $pw = [
                ['name' => 'password_lama', 'label' => 'Kata Sandi Saat Ini', 'ph' => 'Masukkan kata sandi lama Anda', 'full' => true],
                ['name' => 'password_baru', 'label' => 'Kata Sandi Baru', 'ph' => 'Minimal 8 karakter kombinasi', 'full' => false],
                ['name' => 'password_baru_confirmation', 'label' => 'Konfirmasi Kata Sandi Baru', 'ph' => 'Ketik ulang kata sandi baru', 'full' => false],
            ];
        @endphp

        @foreach ($pw as $f)
            <div class="pf-field {{ $f['full'] ? 'full' : '' }}">
                <label for="{{ $f['name'] }}">{{ $f['label'] }}</label>
                <div class="pf-input">
                    <input id="{{ $f['name'] }}" type="password" name="{{ $f['name'] }}"
                           placeholder="{{ $f['ph'] }}" autocomplete="new-password">
                    <button type="button" class="pf-eye" data-toggle="{{ $f['name'] }}" aria-label="Tampilkan kata sandi">
                        <svg class="pf-ico" viewBox="0 0 24 24"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                </div>
                @if ($f['name'] !== 'password_baru_confirmation')
                    @error($f['name']) <div class="pf-err">{{ $message }}</div> @enderror
                @endif
            </div>
        @endforeach
    </div>

    <div class="pf-hint">
        <svg class="pf-ico" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
        Gunakan minimal 8 karakter dengan kombinasi huruf besar, huruf kecil, angka, dan simbol.
    </div>

    <div class="pf-actions">
        <a href="{{ route('penjual.dashboard') }}" class="pf-cancel">Batal</a>
        <button type="submit" class="pf-save">
            <x-icon name="check" :size="16" /> Simpan Perubahan
        </button>
    </div>
</form>

{{-- ===== POPUP EDIT INFORMASI UTAMA ===== --}}
<div class="pf-modal" id="modalInfo" role="dialog" aria-modal="true"
     aria-labelledby="modalInfoTitle" {{ $modalError ? '' : 'hidden' }}>
    <div class="pf-modal-card">
        <div class="pf-modal-head">
            <span class="pf-modal-icon"><x-icon name="store" :size="18" /></span>
            <h3 id="modalInfoTitle">Edit Informasi Utama</h3>
            <button type="button" class="pf-modal-close" data-close aria-label="Tutup">
                <svg class="pf-ico" viewBox="0 0 24 24"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
        </div>

        <form method="POST" action="{{ route('penjual.profil.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="pf-modal-body">

                {{-- Foto kantin --}}
                <div class="pf-field">
                    <label>Foto Kantin</label>
                    <div class="pf-photo">
                        <div class="pf-photo-thumb">
                            <img id="fotoPreview"
                                 src="{{ $tenant->foto ? asset('storage/' . $tenant->foto) : '' }}"
                                 alt="Foto kantin" {{ $tenant->foto ? '' : 'hidden' }}>
                            <svg id="fotoEmpty" class="pf-ico" style="width:28px;height:28px" viewBox="0 0 24 24" {{ $tenant->foto ? 'hidden' : '' }}><rect width="18" height="18" x="3" y="3" rx="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.1-3.1a2 2 0 0 0-2.8 0L6 21"/></svg>
                        </div>
                        <div class="pf-photo-info">
                            <strong id="fotoName">{{ $tenant->foto ? basename($tenant->foto) : 'Belum ada foto' }}</strong>
                            <small>Format JPG/PNG, maks. 2 MB. Disarankan rasio 4:3.</small>
                            <div class="pf-photo-btns">
                                <button type="button" class="pf-chip" id="fotoPick">Ganti Foto / Unggah Ulang</button>
                                <button type="button" class="pf-chip danger" id="fotoRemove">Hapus Foto</button>
                            </div>
                        </div>
                        <input type="file" name="foto" id="fotoInput" accept="image/png,image/jpeg" hidden>
                        <input type="hidden" name="hapus_foto" id="hapusFoto" value="0">
                    </div>
                    @error('foto') <div class="pf-err">{{ $message }}</div> @enderror
                </div>

                <div class="pf-field">
                    <label for="m_nama_stan">Nama Kantin <span class="req">*</span></label>
                    <div class="pf-input">
                        <x-icon name="store" :size="16" />
                        <input id="m_nama_stan" type="text" name="nama_stan"
                               value="{{ old('nama_stan', $tenant->nama_stan) }}" required>
                    </div>
                    @error('nama_stan') <div class="pf-err">{{ $message }}</div> @enderror
                </div>

                <div class="pf-field">
                    <label for="m_nama_pemilik">Nama Pemilik <span class="req">*</span></label>
                    <div class="pf-input">
                        <x-icon name="user" :size="16" />
                        <input id="m_nama_pemilik" type="text" name="nama_pemilik"
                               value="{{ old('nama_pemilik', $user->nama) }}" required>
                    </div>
                    @error('nama_pemilik') <div class="pf-err">{{ $message }}</div> @enderror
                </div>

                <div class="pf-field">
                    <label for="m_no_whatsapp">No. WhatsApp / HP <span class="req">*</span></label>
                    <div class="pf-input">
                        <svg class="pf-ico" viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                        <input id="m_no_whatsapp" type="text" name="no_whatsapp"
                               value="{{ old('no_whatsapp', $user->no_whatsapp) }}" required>
                    </div>
                    @error('no_whatsapp') <div class="pf-err">{{ $message }}</div> @enderror
                </div>

                <div class="pf-field">
                    <label>Jam Operasional Pelayanan</label>
                    <div class="pf-input">
                        <x-icon name="clock" :size="16" />
                        <div class="pf-time">
                            <input type="time" name="jam_buka"
                                   value="{{ old('jam_buka', substr($tenant->jam_buka ?? '', 0, 5)) }}">
                            <span>-</span>
                            <input type="time" name="jam_tutup"
                                   value="{{ old('jam_tutup', substr($tenant->jam_tutup ?? '', 0, 5)) }}">
                            <span>WIB</span>
                        </div>
                    </div>
                    @error('jam_buka')  <div class="pf-err">{{ $message }}</div> @enderror
                    @error('jam_tutup') <div class="pf-err">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="pf-modal-foot">
                <button type="button" class="pf-btn-light" data-close>Batal</button>
                <button type="submit" class="pf-save">
                    <x-icon name="check" :size="16" /> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        var modal = document.getElementById('modalInfo');

        function openModal()  { modal.hidden = false; document.body.style.overflow = 'hidden'; }
        function closeModal() { modal.hidden = true;  document.body.style.overflow = ''; }

        document.querySelectorAll('[data-open="modalInfo"]').forEach(function (b) {
            b.addEventListener('click', openModal);
        });
        modal.querySelectorAll('[data-close]').forEach(function (b) {
            b.addEventListener('click', closeModal);
        });
        modal.addEventListener('click', function (e) { if (e.target === modal) closeModal(); });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !modal.hidden) closeModal();
        });
        if (!modal.hidden) document.body.style.overflow = 'hidden';

        // Tombol mata di kolom kata sandi
        document.querySelectorAll('[data-toggle]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var input = document.getElementById(btn.dataset.toggle);
                input.type = input.type === 'password' ? 'text' : 'password';
            });
        });

        // Unggah / hapus foto
        var fotoInput   = document.getElementById('fotoInput');
        var fotoPreview = document.getElementById('fotoPreview');
        var fotoEmpty   = document.getElementById('fotoEmpty');
        var fotoName    = document.getElementById('fotoName');
        var hapusFoto   = document.getElementById('hapusFoto');

        document.getElementById('fotoPick').addEventListener('click', function () {
            fotoInput.click();
        });

        fotoInput.addEventListener('change', function () {
            var file = fotoInput.files[0];
            if (!file) return;
            fotoPreview.src = URL.createObjectURL(file);
            fotoPreview.hidden = false;
            fotoEmpty.hidden = true;
            fotoName.textContent = file.name + ' (' + (file.size / 1048576).toFixed(1) + ' MB)';
            hapusFoto.value = '0';
        });

        document.getElementById('fotoRemove').addEventListener('click', function () {
            fotoInput.value = '';
            fotoPreview.hidden = true;
            fotoPreview.removeAttribute('src');
            fotoEmpty.hidden = false;
            fotoName.textContent = 'Belum ada foto';
            hapusFoto.value = '1';
        });
    })();
</script>
@endpush
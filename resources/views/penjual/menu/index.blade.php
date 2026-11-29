@extends('layouts.penjual')

@section('title', 'Kelola Menu - Mitra Kantin UPNVJ')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/penjual-menu.css') }}">
@endpush

@section('content')

<header class="pm-page-title">
    <h1>Kelola Menu</h1>
</header>

@foreach (['success' => 'ok', 'error' => 'err'] as $kunci => $tipe)
    @if (session($kunci))
        <div class="pm-toast {{ $tipe }}" role="status" aria-live="polite">
            <span class="pm-toast-icon">
                @if ($tipe === 'ok')
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                @else
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M12 8v5M12 17h.01"/></svg>
                @endif
            </span>
            <span class="pm-toast-text">{{ session($kunci) }}</span>
            <button type="button" class="pm-toast-close" aria-label="Tutup">&times;</button>
        </div>
    @endif
@endforeach

@if($errors->any())
    <div class="pm-alert error">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

{{-- FILTER KATEGORI --}}
<nav class="pm-filter" id="menuFilter">

    <a href="{{ route('penjual.menu.index') }}"
       class="pm-filter-item {{ !$kategoriAktif || $kategoriAktif === 'semua' ? 'active' : '' }}">
        Semua Menu ({{ $jumlahSemua }})
    </a>

    @foreach($categories as $category)
        <a href="{{ route('penjual.menu.index', ['kategori' => $category->id]) }}"
           class="pm-filter-item {{ (string)$kategoriAktif === (string)$category->id ? 'active' : '' }}">
            {{ $category->nama_kategori }}
        </a>
    @endforeach

</nav>

{{-- DAFTAR MENU --}}
<div class="pm-menu-grid">

    @forelse($menus as $menu)

        @php
            $tersedia = $menu->status === 'tersedia' && $menu->stok > 0;
        @endphp

        <article class="pm-menu-card {{ !$tersedia ? 'pm-menu-unavailable' : '' }}">

            {{-- FOTO MENU --}}
            <div class="pm-menu-image">
                <img
                    src="{{ $menu->foto_url }}"
                    alt="{{ $menu->nama_menu }}"
                    onerror="this.src='{{ asset('images/logo-upnvj.png') }}'"
                >

                @unless($tersedia)
                    <div class="pm-image-overlay"></div>
                    <span class="pm-badge-empty">Habis Hari Ini</span>
                @endunless
            </div>

            {{-- INFORMASI MENU --}}
            <div class="pm-menu-content">

                <div class="pm-menu-category">
                    {{ $menu->category->nama_kategori ?? 'Tanpa Kategori' }}
                </div>

                <h2>{{ $menu->nama_menu }}</h2>

                <p class="pm-menu-description">
                    {{ $menu->deskripsi ?: 'Belum ada deskripsi menu.' }}
                </p>

                <div class="pm-menu-price-row">
                    <strong>Rp{{ number_format($menu->harga, 0, ',', '.') }}</strong>

                    <small>
                        Terjual {{ number_format($menu->total_terjual ?? 0, 0, ',', '.') }} hari ini
                    </small>
                </div>

            </div>

            {{-- AKSI MENU --}}
            <div class="pm-menu-actions">

                {{-- Toggle ketersediaan (kiri) --}}
                <form method="POST" action="{{ route('penjual.menu.toggle-status', $menu->id) }}">
                    @csrf
                    @method('PATCH')

                    <button type="submit"
                            class="pm-availability {{ $tersedia ? '' : 'unavailable' }}"
                            title="{{ $tersedia ? 'Tandai tidak tersedia' : 'Tandai tersedia' }}">
                        <span class="pm-toggle-circle"></span>
                        {{ $tersedia ? 'Tersedia' : 'Tidak Tersedia' }}
                    </button>
                </form>

                {{-- Edit lalu hapus (kanan) --}}
                <div class="pm-action-buttons">

                    <a href="{{ route('penjual.menu.edit', $menu->id) }}"
                       class="pm-edit-button js-edit-menu"
                       title="Edit Menu"
                       aria-label="Edit {{ $menu->nama_menu }}"
                       data-update-url="{{ route('penjual.menu.update', $menu->id) }}"
                       data-delete-url="{{ route('penjual.menu.destroy', $menu->id) }}"
                       data-nama="{{ $menu->nama_menu }}"
                       data-kategori="{{ $menu->category_id }}"
                       data-harga="{{ (int) $menu->harga }}"
                       data-deskripsi="{{ $menu->deskripsi }}"
                       data-stok="{{ $menu->stok }}"
                       data-foto="{{ $menu->foto_url }}">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/>
                        </svg>
                    </a>

                    <button type="button"
                            class="pm-delete-button js-delete-menu"
                            title="Hapus Menu"
                            aria-label="Hapus {{ $menu->nama_menu }}"
                            data-delete-url="{{ route('penjual.menu.destroy', $menu->id) }}"
                            data-nama="{{ $menu->nama_menu }}">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/>
                        </svg>
                    </button>

                </div>
            </div>

        </article>

    @empty

        <div class="pm-empty">
            <h2>Belum Ada Menu</h2>
            <p>Mulai tambahkan menu makanan atau minuman dari stan kamu.</p>
        </div>

    @endforelse

    {{-- TAMBAH MENU --}}
    <a href="{{ route('penjual.menu.create') }}" class="pm-add-card js-add-menu">

        <span class="pm-add-icon">+</span>

        <strong>Tambah Menu Lainnya</strong>

        <p>
            Upload foto makanan/minuman, tentukan harga
            dan deskripsi, dan langsung mulai terima pesanan.
        </p>

    </a>

</div>

{{-- ===== MODAL TAMBAH ===== --}}
<div class="pm-modal-backdrop" id="modalAdd" aria-hidden="true">
    <form class="pm-edit-modal" method="POST" action="{{ route('penjual.menu.store') }}" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="_modal" value="add">

        <div class="pm-edit-header">
            <span class="pm-edit-heading-icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 3v7a2 2 0 0 0 2 2v9M8 3v7M20 3c-2 0-4 2-4 6s2 5 4 5v7"/></svg>
            </span>
            <h2>Tambah Menu Baru</h2>
            <button type="button" class="pm-modal-x js-close-modal" aria-label="Tutup">&times;</button>
        </div>

        <div class="pm-edit-body">
            <div class="pm-field">
                <label>Foto Menu</label>
                <div class="pm-dropzone">
                    <div class="pm-drop-preview" id="addPreview">Rasio 4:3</div>
                    <div class="pm-current-photo-info">
                        <strong>Pilih Foto Menu</strong>
                        <small>Format JPG/PNG, ukuran maks 2 MB. Disarankan rasio 4:3 berpencahayaan cerah.</small>
                        <div class="pm-photo-actions">
                            <label class="pm-upload-trigger primary">
                                Pilih Foto dari Perangkat
                                <input type="file" name="foto" accept="image/png,image/jpeg" data-preview="addPreview">
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pm-field">
                <label>Nama Menu <span class="req">*</span></label>
                <input type="text" name="nama_menu" value="{{ old('_modal') === 'add' ? old('nama_menu') : '' }}" required>
            </div>

            <div class="pm-edit-two-col">
                <div class="pm-field">
                    <label>Kategori Menu <span class="req">*</span></label>
                    <select name="category_id" required>
                        @foreach($categories as $c)
                            <option value="{{ $c->id }}" @selected(old('_modal') === 'add' && old('category_id') == $c->id)>{{ $c->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="pm-field">
                    <label>Harga Jual Mahasiswa (Rupiah) <span class="req">*</span></label>
                    <div class="pm-price-input"><b>Rp</b><input type="number" name="harga" min="0" value="{{ old('_modal') === 'add' ? old('harga') : '' }}" required></div>
                </div>
            </div>

            <div class="pm-field">
                <label>Deskripsi Singkat</label>
                <textarea name="deskripsi" maxlength="255">{{ old('_modal') === 'add' ? old('deskripsi') : '' }}</textarea>
            </div>

            <div class="pm-field">
                <label>Jumlah Stok</label>
                <input type="number" name="stok" min="0" class="pm-stock-input" value="{{ old('_modal') === 'add' ? old('stok', 20) : 20 }}">
            </div>
        </div>

        <div class="pm-edit-footer pm-footer-right">
            <button type="button" class="pm-cancel-btn js-close-modal">Batal</button>
            <button type="submit" class="pm-save-btn">&#10003; Tambahkan Menu</button>
        </div>
    </form>
</div>

{{-- ===== MODAL EDIT ===== --}}
<div class="pm-modal-backdrop" id="modalEdit" aria-hidden="true">
    <form class="pm-edit-modal" method="POST" id="editForm" action="#" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <input type="hidden" name="_modal" value="edit">
        <input type="hidden" name="_id" id="editId" value="{{ old('_id') }}">

        <div class="pm-edit-header">
            <span class="pm-edit-heading-icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
            </span>
            <h2>Edit Menu</h2>
            <button type="button" class="pm-modal-x js-close-modal" aria-label="Tutup">&times;</button>
        </div>

        <div class="pm-edit-body">
            <div class="pm-field">
                <label>Foto Menu</label>
                <div class="pm-current-photo">
                    <img id="editPhoto" src="" alt="Foto menu">
                    <div class="pm-current-photo-info">
                        <small>Format JPG/PNG, ukuran maks 2 MB. Disarankan rasio 4:3 berpencahayaan cerah.</small>
                        <div class="pm-photo-actions">
                            <label class="pm-upload-trigger primary">
                                Ganti Foto / Unggah Ulang
                                <input type="file" name="foto" accept="image/png,image/jpeg" data-preview-img="editPhoto">
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pm-field">
                <label>Nama Menu <span class="req">*</span></label>
                <input type="text" name="nama_menu" id="editNama" required>
            </div>

            <div class="pm-edit-two-col">
                <div class="pm-field">
                    <label>Kategori Menu</label>
                    <select name="category_id" id="editKategori">
                        @foreach($categories as $c)
                            <option value="{{ $c->id }}">{{ $c->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="pm-field">
                    <label>Harga Jual Mahasiswa (Rupiah) <span class="req">*</span></label>
                    <div class="pm-price-input"><b>Rp</b><input type="number" name="harga" id="editHarga" min="0" required></div>
                </div>
            </div>

            <div class="pm-field">
                <label>Deskripsi Singkat</label>
                <textarea name="deskripsi" id="editDeskripsi" maxlength="255"></textarea>
            </div>

            <div class="pm-field">
                <label>Jumlah Stok</label>
                <input type="number" name="stok" id="editStok" min="0" class="pm-stock-input">
            </div>
        </div>

        <div class="pm-edit-footer">
            <button type="button" class="pm-link-danger" id="editDeleteBtn">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="M19 6l-1 14H6L5 6"/></svg>
                Hapus Menu
            </button>
            <span class="pm-footer-right">
                <button type="button" class="pm-cancel-btn js-close-modal">Batal</button>
                <button type="submit" class="pm-save-btn">&#10003; Simpan Perubahan</button>
            </span>
        </div>
    </form>
</div>

{{-- ===== MODAL HAPUS ===== --}}
<div class="pm-modal-backdrop" id="modalDelete" aria-hidden="true">
    <form class="pm-delete-modal" method="POST" id="deleteForm" action="#">
        @csrf
        @method('DELETE')

        <div class="pm-delete-symbol">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#c62828" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="M19 6l-1 14H6L5 6"/><path d="m10 11 4 5m0-5-4 5"/></svg>
        </div>
        <h2>Hapus Menu Ini?</h2>
        <p>Apakah Anda yakin ingin menghapus menu <b id="deleteName">ini</b>? Tindakan ini tidak dapat dibatalkan dan menu akan langsung hilang dari katalog mahasiswa.</p>

        <div class="pm-delete-footer">
            <button type="button" class="pm-cancel-btn js-close-modal">Batal</button>
            <button type="submit" class="pm-confirm-delete">Ya, Hapus Menu</button>
        </div>
    </form>
</div>

<script>
    window.PM_REOPEN = @json(['modal' => old('_modal'), 'id' => old('_id')]);
    window.PM_HAS_ERRORS = @json($errors->any());
    window.PM_UPDATE_URL = @json(route('penjual.menu.update', '__ID__'));
</script>

@endsection

@push('scripts')
    <script src="{{ asset('js/penjual-menu.js') }}" defer></script>
@endpush
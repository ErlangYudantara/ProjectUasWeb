@extends('layouts.penjual')

@section('title', 'Edit Menu - Mitra Kantin UPNVJ')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/penjual-menu.css') }}">
@endpush

@section('content')

<header class="pm-page-title">
    <h1>Edit Menu</h1>
</header>

<div class="pm-form-card">

    <form action="{{ route('penjual.menu.update', $menu->id) }}"
          method="POST"
          enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="pm-form-group">
            <label for="nama_menu">Nama Menu</label>
            <input type="text"
                   id="nama_menu"
                   name="nama_menu"
                   value="{{ old('nama_menu', $menu->nama_menu) }}"
                   required>
            @error('nama_menu') <small class="pm-error">{{ $message }}</small> @enderror
        </div>

        <div class="pm-form-group">
            <label for="category_id">Kategori Menu</label>
            <select name="category_id" id="category_id" required>
                <option value="">Pilih kategori</option>

                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ old('category_id', $menu->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->nama_kategori }}
                    </option>
                @endforeach
            </select>
            @error('category_id') <small class="pm-error">{{ $message }}</small> @enderror
        </div>

        <div class="pm-form-group">
            <label for="deskripsi">Deskripsi Menu</label>
            <textarea name="deskripsi"
                      id="deskripsi"
                      rows="4">{{ old('deskripsi', $menu->deskripsi) }}</textarea>
            @error('deskripsi') <small class="pm-error">{{ $message }}</small> @enderror
        </div>

        <div class="pm-form-row">
            <div class="pm-form-group">
                <label for="harga">Harga (Rp)</label>
                <input type="number"
                       name="harga"
                       id="harga"
                       min="0"
                       value="{{ old('harga', $menu->harga) }}"
                       required>
                @error('harga') <small class="pm-error">{{ $message }}</small> @enderror
            </div>

            <div class="pm-form-group">
                <label for="stok">Stok Menu</label>
                <input type="number"
                       name="stok"
                       id="stok"
                       min="0"
                       value="{{ old('stok', $menu->stok) }}"
                       required>
                @error('stok') <small class="pm-error">{{ $message }}</small> @enderror
            </div>
        </div>

        <div class="pm-form-group">
            <label>Foto Saat Ini</label>
            <div class="pm-current-image">
                <img src="{{ $menu->foto_url }}" alt="{{ $menu->nama_menu }}">
            </div>
        </div>

        <div class="pm-form-group">
            <label for="foto">Ganti Foto Menu (Opsional)</label>
            <input type="file"
                   name="foto"
                   id="foto"
                   accept="image/jpeg,image/png,image/webp">
            <small class="pm-form-hint">Kosongkan jika tidak ingin mengganti foto.</small>
            @error('foto') <small class="pm-error">{{ $message }}</small> @enderror
        </div>

        <div class="pm-form-actions">
            <a href="{{ route('penjual.menu.index') }}" class="pm-button-secondary">
                Batal
            </a>

            <button type="submit" class="pm-button-primary">
                Simpan Perubahan
            </button>
        </div>

    </form>

</div>

@endsection
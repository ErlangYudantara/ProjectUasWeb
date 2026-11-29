@extends('layouts.penjual')

@section('title', 'Tambah Menu - Mitra Kantin UPNVJ')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/penjual-menu.css') }}">
@endpush

@section('content')

<header class="pm-page-title">
    <h1>Tambah Menu</h1>
</header>

<div class="pm-form-card">

    <form action="{{ route('penjual.menu.store') }}"
          method="POST"
          enctype="multipart/form-data">
        @csrf

        <div class="pm-form-group">
            <label for="nama_menu">Nama Menu</label>
            <input type="text"
                   id="nama_menu"
                   name="nama_menu"
                   value="{{ old('nama_menu') }}"
                   placeholder="Contoh: Nasi Goreng Spesial"
                   required>
            @error('nama_menu') <small class="pm-error">{{ $message }}</small> @enderror
        </div>

        <div class="pm-form-group">
            <label for="category_id">Kategori Menu</label>
            <select name="category_id" id="category_id" required>
                <option value="">Pilih kategori</option>

                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ old('category_id') == $category->id ? 'selected' : '' }}>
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
                      rows="4"
                      placeholder="Jelaskan menu yang kamu jual...">{{ old('deskripsi') }}</textarea>
            @error('deskripsi') <small class="pm-error">{{ $message }}</small> @enderror
        </div>

        <div class="pm-form-row">
            <div class="pm-form-group">
                <label for="harga">Harga (Rp)</label>
                <input type="number"
                       name="harga"
                       id="harga"
                       min="0"
                       value="{{ old('harga') }}"
                       placeholder="15000"
                       required>
                @error('harga') <small class="pm-error">{{ $message }}</small> @enderror
            </div>

            <div class="pm-form-group">
                <label for="stok">Stok Menu</label>
                <input type="number"
                       name="stok"
                       id="stok"
                       min="0"
                       value="{{ old('stok', 10) }}"
                       required>
                @error('stok') <small class="pm-error">{{ $message }}</small> @enderror
            </div>
        </div>

        <div class="pm-form-group">
            <label for="foto">Foto Menu</label>
            <input type="file"
                   name="foto"
                   id="foto"
                   accept="image/jpeg,image/png,image/webp">
            <small class="pm-form-hint">Format JPG, PNG, atau WEBP. Maksimal 2 MB.</small>
            @error('foto') <small class="pm-error">{{ $message }}</small> @enderror
        </div>

        <div class="pm-form-actions">
            <a href="{{ route('penjual.menu.index') }}" class="pm-button-secondary">
                Batal
            </a>

            <button type="submit" class="pm-button-primary">
                Simpan Menu
            </button>
        </div>

    </form>

</div>

@endsection

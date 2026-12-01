@extends('layouts.admin')

@section('title', 'Status Stan - Super Admin Kantin UPNVJ')
@section('topbar', '1')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/status-stan.css') }}">
@endpush

@section('content')

@php
    $totalSemua = (int) $jumlah->sum();
    $totalAktif = (int) ($jumlah['aktif'] ?? 0);
    $totalNonaktif = (int) ($jumlah['nonaktif'] ?? 0);
@endphp

<header class="ad-head ss-page-head">
    <h1>Status Stan</h1>
</header>

@if (session('success'))
    <div class="ss-alert" role="status">
        {{ session('success') }}
    </div>
@endif

<section class="ss-card">

    {{-- FILTER DAN PENCARIAN --}}
    <div class="ss-toolbar">

        <nav class="ss-tabs" aria-label="Filter status stan">

            <a href="{{ route('admin.status-stan', ['filter' => 'semua', 'cari' => $keyword ?: null]) }}"
               class="{{ $filter === 'semua' ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <rect x="4" y="4" width="5" height="5" rx="1"/>
                    <rect x="15" y="4" width="5" height="5" rx="1"/>
                    <rect x="4" y="15" width="5" height="5" rx="1"/>
                    <rect x="15" y="15" width="5" height="5" rx="1"/>
                </svg>
                Semua Stan ({{ $totalSemua }})
            </a>

            <a href="{{ route('admin.status-stan', ['filter' => 'aktif', 'cari' => $keyword ?: null]) }}"
               class="{{ $filter === 'aktif' ? 'active' : '' }}">
                <span class="ss-dot green"></span>
                Buka ({{ $totalAktif }})
            </a>

            <a href="{{ route('admin.status-stan', ['filter' => 'nonaktif', 'cari' => $keyword ?: null]) }}"
               class="{{ $filter === 'nonaktif' ? 'active' : '' }}">
                <span class="ss-dot gray"></span>
                Tutup ({{ $totalNonaktif }})
            </a>

        </nav>

        <form action="{{ route('admin.status-stan') }}" method="GET" class="ss-search">
            <input type="hidden" name="filter" value="{{ $filter }}">

            <svg viewBox="0 0 24 24" aria-hidden="true">
                <circle cx="11" cy="11" r="7"/>
                <path d="m20 20-4-4"/>
            </svg>

            <input
                type="text"
                name="cari"
                value="{{ $keyword }}"
                placeholder="Cari nama stan atau pemilik..."
                aria-label="Cari nama stan atau pemilik"
            >
        </form>

    </div>

    {{-- TABEL STAN --}}
    <div class="ss-table-wrapper">
        <table class="ss-table">
            <thead>
                <tr>
                    <th class="ss-no">NO</th>
                    <th>NAMA STAN</th>
                    <th>NAMA PEMILIK</th>
                    <th class="ss-center">JUMLAH MENU</th>
                    <th class="ss-center">STATUS AKUN</th>
                    <th class="ss-center">AKSI</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($tenants as $tenant)
                    <tr>
                        <td class="ss-no">
                            {{ $tenants->firstItem() + $loop->index }}
                        </td>

                        <td>
                            <div class="ss-stan-info">
                                <span class="ss-stan-icon">
                                    <svg viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M3 10h18l-1.5-6h-15L3 10Z"/>
                                        <path d="M5 10v10h14V10"/>
                                        <path d="M9 20v-6h6v6"/>
                                        <path d="M3 10c0 2 3 2 3 0 0 2 3 2 3 0 0 2 3 2 3 0 0 2 3 2 3 0 0 2 3 2 3 0"/>
                                    </svg>
                                </span>

                                <strong>{{ $tenant->nama_stan }}</strong>
                            </div>
                        </td>

                        <td>
                            <strong class="ss-owner-name">
                                {{ $tenant->user->nama ?? '-' }}
                            </strong>

                            <span class="ss-owner-sub">
                                {{ $tenant->status === 'aktif' ? 'Mitra Resmi UPNVJ' : 'Mitra Nonaktif' }}
                            </span>
                        </td>

                        <td class="ss-center">
                            <span class="ss-menu-count">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="m3 3 18 18M7 3l14 14M3 7l14 14M14 3l7 7"/>
                                    <path d="M5 19 19 5"/>
                                </svg>
                                {{ $tenant->menus_count }} Menu
                            </span>
                        </td>

                        <td class="ss-center">
                            <span class="ss-status {{ $tenant->status === 'aktif' ? 'is-active' : 'is-inactive' }}">
                                {{ $tenant->status === 'aktif' ? 'AKTIF' : 'NONAKTIF' }}
                            </span>
                        </td>

                        <td class="ss-center">
                            <form
                                action="{{ route('admin.status-stan.toggle', $tenant) }}"
                                method="POST"
                                class="ss-toggle-form"
                                onsubmit="return confirm('Yakin ingin {{ $tenant->status === 'aktif' ? 'menonaktifkan' : 'mengaktifkan' }} stan {{ addslashes($tenant->nama_stan) }}?')"
                            >
                                @csrf
                                @method('PATCH')

                                <button
                                    type="submit"
                                    class="ss-toggle {{ $tenant->status === 'aktif' ? 'on' : 'off' }}"
                                    role="switch"
                                    aria-checked="{{ $tenant->status === 'aktif' ? 'true' : 'false' }}"
                                    aria-label="Ubah status {{ $tenant->nama_stan }}"
                                >
                                    <span></span>
                                </button>
                            </form>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="6" class="ss-empty">
                            Tidak ada stan yang ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- PAGINATION --}}
    <footer class="ss-footer">

        <p>
            Menampilkan
            <strong>{{ $tenants->firstItem() ?? 0 }}–{{ $tenants->lastItem() ?? 0 }}</strong>
            dari
            <strong>{{ $tenants->total() }}</strong>
            Stan
        </p>

        <nav class="ss-pagination" aria-label="Pagination">

            @if ($tenants->onFirstPage())
                <span class="disabled">‹ Previous</span>
            @else
                <a href="{{ $tenants->previousPageUrl() }}">‹ Previous</a>
            @endif

            @php
                $current = $tenants->currentPage();
                $last = $tenants->lastPage();

                $pages = collect([1, 2, 3, 4, $last])
                    ->filter(fn ($page) => $page >= 1 && $page <= $last)
                    ->unique()
                    ->sort()
                    ->values();
            @endphp

            @foreach ($pages as $index => $page)
                @if ($index > 0 && $page - $pages[$index - 1] > 1)
                    <span class="dots">...</span>
                @endif

                @if ($page === $current)
                    <span class="current">{{ $page }}</span>
                @else
                    <a href="{{ $tenants->url($page) }}">{{ $page }}</a>
                @endif
            @endforeach

            @if ($tenants->hasMorePages())
                <a href="{{ $tenants->nextPageUrl() }}">Next ›</a>
            @else
                <span class="disabled">Next ›</span>
            @endif

        </nav>
    </footer>

</section>
@endsection

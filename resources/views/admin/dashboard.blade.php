@extends('layouts.admin')

@section('title', 'Dashboard - Super Admin Kantin UPNVJ')

@section('content')
@php
    // Skala sumbu Y: kelipatan 4 supaya ada 5 garis bantu bulat (0, 1/4, 1/2, 3/4, penuh)
    $skala = max(4, (int) (ceil($maks / 4) * 4));
    $jumlahStan = max($stan->count(), 1);
@endphp

<header class="ad-head">
    <h1>Dashboard</h1>
    <a href="{{ route('admin.dashboard.unduh', ['periode' => $mode, 'tanggal' => $tanggal]) }}" class="ad-btn">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="m7 10 5 5 5-5"/><path d="M12 15V3"/></svg>
        Unduh
    </a>
</header>

<div class="ad-filter-row">
    <div class="ad-filter">
        <span>Filter Periode:</span>
        <a href="{{ route('admin.dashboard', ['periode' => 'mingguan', 'tanggal' => $tanggal]) }}" class="{{ $mode === 'mingguan' ? 'on' : '' }}">Mingguan</a>
        <a href="{{ route('admin.dashboard', ['periode' => 'bulanan', 'tanggal' => $tanggal]) }}" class="{{ $mode === 'bulanan' ? 'on' : '' }}">Bulanan</a>
    </div>

    <form method="GET" action="{{ route('admin.dashboard') }}" class="ad-picker" id="pickerForm">
        <input type="hidden" name="periode" value="{{ $mode }}">

        <span class="ad-date">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
            {{ $label }}
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
        </span>

        @if ($mode === 'bulanan')
            <input type="month" id="pickerInput" name="tanggal" value="{{ substr($tanggal, 0, 7) }}" class="ad-picker-input" aria-label="Pilih bulan">
        @else
            <input type="date" id="pickerInput" name="tanggal" value="{{ $tanggal }}" class="ad-picker-input" aria-label="Pilih tanggal dalam minggu yang diinginkan">
        @endif
    </form>
</div>

<div class="ad-grid">

    {{-- TREN PENJUALAN --}}
    <section class="ad-card">
        <h2>Tren Penjualan Stan</h2>

        <div class="ad-chart" style="--n: {{ $jumlahStan }}">
            <div class="ad-y" aria-hidden="true">
                @foreach ([4, 3, 2, 1, 0] as $i => $k)
                    <span style="bottom: {{ $k * 25 }}%">{{ (int) ($skala * $k / 4) }}</span>
                @endforeach
            </div>

            <div>
                <div class="ad-plot">
                    @foreach ([1, 2, 3, 4] as $k)
                        <i class="ad-gridline" style="bottom: {{ $k * 25 }}%"></i>
                    @endforeach

                    <div class="ad-cols">
                        @foreach ($stan as $s)
                            @php $pct = $s['porsi'] > 0 ? max(round($s['porsi'] / $skala * 100, 1), 3) : 0; @endphp
                            <div class="ad-col" tabindex="0" aria-label="{{ $s['nama'] }}: {{ $s['porsi'] }} porsi">
                                <span class="ad-bar" style="height: {{ $pct }}%"></span>
                                <span class="ad-tip" style="bottom: calc({{ $pct }}% + 10px)">
                                    <b>{{ $s['nama'] }}</b>
                                    {{ number_format($s['porsi'], 0, ',', '.') }} Porsi
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="ad-xlabels">
                    @foreach ($stan as $s)
                        <small>{{ $s['nama'] }}</small>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- TOP 3 --}}
    <section class="ad-card">
        <h2>Top 3 Stan Terlaris</h2>

        <ol class="ad-top">
            @forelse ($top as $i => $s)
                <li>
                    <span class="ad-rank {{ $i === 0 ? 'first' : '' }}">{{ $i + 1 }}</span>
                    <span class="ad-name">{{ $s['nama'] }}</span>
                    <span class="ad-qty">{{ number_format($s['porsi'], 0, ',', '.') }} Porsi</span>
                </li>
            @empty
                <li class="ad-none">Belum ada stan aktif.</li>
            @endforelse
        </ol>
    </section>

</div>
@endsection

@push('scripts')
<script>
    (function () {
        var input = document.getElementById('pickerInput');
        if (!input) return;
        input.addEventListener('click', function () {
            try { input.showPicker(); } catch (e) {}
        });
        input.addEventListener('change', function () {
            if (input.value) document.getElementById('pickerForm').submit();
        });
    })();
</script>
@endpush
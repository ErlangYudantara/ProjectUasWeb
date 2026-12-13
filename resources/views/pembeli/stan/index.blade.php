@extends('layouts.pembeli')

@section('title', 'Daftar Stan - Kantin UPNVJ')

@section('topnav')
    @include('layouts._topnav')
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/stan.css') }}">
@endpush

@section('content')

<section class="s-search">
    <form method="GET" action="{{ route('stan.index') }}" role="search" id="stan-search-form">
        <label class="s-input">
            <x-icon name="search" :size="20" />
            <input
                type="text"
                name="q"
                id="stan-search-input"
                value="{{ $q }}"
                placeholder="Cari nama stan..."
                autocomplete="off"
                aria-label="Cari stan"
            >
        </label>

        <button type="submit" class="btn btn-primary s-btn">
            <x-icon name="search" :size="16" />
            Cari
        </button>
    </form>
</section>

<div id="stan-results" aria-live="polite">
    @include('pembeli.stan._hasil')
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var form    = document.getElementById('stan-search-form');
    var input   = document.getElementById('stan-search-input');
    var results = document.getElementById('stan-results');
    if (!form || !input || !results) return;

    var timer = null;
    var controller = null;
    var terakhir = form.action + (input.value.trim() ? '?q=' + encodeURIComponent(input.value.trim()) : '');

    function cari() {
        var q = input.value.trim();
        var url = form.action + (q ? '?q=' + encodeURIComponent(q) : '');

        if (url === terakhir) return;
        terakhir = url;

        if (controller) controller.abort();
        controller = new AbortController();

        fetch(url, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            signal: controller.signal
        })
        .then(function (res) {
            if (!res.ok) throw new Error('HTTP ' + res.status);
            return res.text();
        })
        .then(function (html) {
            results.innerHTML = html;
            history.replaceState(null, '', url);
        })
        .catch(function (err) {
            if (err.name === 'AbortError') return;
            form.submit();
        });
    }

    input.addEventListener('input', function () {
        clearTimeout(timer);
        timer = setTimeout(cari, 120);
    });

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        clearTimeout(timer);
        cari();
    });

    results.addEventListener('click', function (e) {
        var reset = e.target.closest('#stan-reset');
        if (!reset) return;
        e.preventDefault();
        input.value = '';
        cari();
    });
});
</script>
@endpush
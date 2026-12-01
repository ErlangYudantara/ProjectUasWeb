@extends('layouts.admin')

@section('title', 'Validasi Akun Mitra - Super Admin Kantin UPNVJ')
@section('topbar', '1')

@section('content')
@php
    $menunggu  = (int) ($jumlah['menunggu'] ?? 0);
    $disetujui = (int) ($jumlah['disetujui'] ?? 0);
    $ditolak   = (int) ($jumlah['ditolak'] ?? 0);
    $keterangan = ['menunggu' => 'permohonan tertunda', 'disetujui' => 'stan disetujui', 'ditolak' => 'permohonan ditolak'][$tab];
    $status = ['menunggu' => 'Menunggu', 'disetujui' => 'Disetujui', 'ditolak' => 'Ditolak'];
@endphp

<header class="ad-head">
    <h1>Validasi Akun Mitra</h1>
    <span class="vm-pending">{{ $menunggu }} Menunggu Validasi</span>
</header>

<nav class="vm-tabs" aria-label="Status validasi">
    <a href="{{ route('admin.validasi', ['tab' => 'menunggu']) }}" class="{{ $tab === 'menunggu' ? 'on' : '' }}">Menunggu <span class="n hot">{{ $menunggu }}</span></a>
    <a href="{{ route('admin.validasi', ['tab' => 'disetujui']) }}" class="{{ $tab === 'disetujui' ? 'on' : '' }}">Disetujui <span class="n">{{ $disetujui }}</span></a>
    <a href="{{ route('admin.validasi', ['tab' => 'ditolak']) }}" class="{{ $tab === 'ditolak' ? 'on' : '' }}">Ditolak <span class="n">{{ $ditolak }}</span></a>
</nav>

<section class="vm-card">
    <div class="vm-scroll">
        <table class="vm-table">
            <thead>
                <tr>
                    <th class="c-no">No</th>
                    <th>Toko &amp; Pemilik</th>
                    <th>Email &amp; Kontak</th>
                    <th class="c-mid">Status</th>
                    <th class="c-mid">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($tenants as $t)
                    <tr>
                        <td class="c-no">{{ $tenants->firstItem() + $loop->index }}</td>
                        <td>
                            <strong class="vm-shop">{{ $t->nama_stan }}</strong>
                            <span class="vm-owner">{{ $t->user->nama ?? '-' }}</span>
                            <code class="vm-code">#REG-{{ ($t->created_at ?? now())->format('Y') }}-{{ str_pad($t->id, 3, '0', STR_PAD_LEFT) }}</code>
                            @if ($tab === 'ditolak' && $t->catatan_verifikasi)
                                <span class="vm-reason"><b>Alasan:</b> {{ $t->catatan_verifikasi }}</span>
                            @endif
                        </td>
                        <td>
                            @if (! empty($t->no_hp))
                                <span class="vm-phone"><x-icon name="smartphone" :size="14" /> {{ $t->no_hp }}</span>
                            @endif
                            <span class="vm-mail">{{ $t->user->email ?? '-' }}</span>
                        </td>
                        <td class="c-mid"><span class="vm-pill {{ $t->status_verifikasi }}">{{ $status[$t->status_verifikasi] }}</span></td>
                        <td class="c-mid">
                            <div class="vm-actions">
                                @if ($t->status_verifikasi === 'menunggu')
                                    <button type="button" class="vm-btn ghost" data-tolak
                                        data-action="{{ route('admin.validasi.tolak', $t) }}"
                                        data-nama="{{ $t->nama_stan }}">Tolak</button>
                                @endif

                                @if (in_array($t->status_verifikasi, ['menunggu', 'ditolak'], true))
                                    <form method="POST" action="{{ route('admin.validasi.setujui', $t->id) }}"
                                          class="vm-inline"
                                          data-confirm-judul="Setujui Mitra Ini?"
                                          data-confirm-teks="Stan {{ $t->nama_stan }} akan aktif dan bisa mulai berjualan."
                                          data-confirm-ok="Ya, Setujui"
                                          data-confirm-tipe="success">
                                        @csrf
                                        <button type="submit" class="vm-btn">Setujui</button>
                                    </form>
                                @else
                                    <span class="vm-dash">&mdash;</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="vm-empty">Tidak ada data untuk ditampilkan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <footer class="vm-foot">
        <span>Menampilkan <b>{{ $tenants->count() }}</b> {{ $keterangan }}</span>

        @if ($tenants->hasPages())
            @php
                $cur = $tenants->currentPage();
                $last = $tenants->lastPage();
                $set = collect([1, $last, $cur - 1, $cur, $cur + 1])->filter(fn ($p) => $p >= 1 && $p <= $last)->unique()->sort()->values();
            @endphp
            <nav class="vm-pager" aria-label="Halaman">
                @if ($tenants->onFirstPage())<span class="off">Sebelumnya</span>@else<a href="{{ $tenants->previousPageUrl() }}">Sebelumnya</a>@endif
                @foreach ($set as $i => $p)
                    @if ($i > 0 && $p - $set[$i - 1] > 1)<span class="dots">&hellip;</span>@endif
                    @if ($p == $cur)<span class="on" aria-current="page">{{ $p }}</span>@else<a href="{{ $tenants->url($p) }}">{{ $p }}</a>@endif
                @endforeach
                @if ($tenants->hasMorePages())<a href="{{ $tenants->nextPageUrl() }}">Berikutnya</a>@else<span class="off">Berikutnya</span>@endif
            </nav>
        @else
            <nav class="vm-pager" aria-label="Halaman">
                <span class="off">Sebelumnya</span><span class="on">1</span><span class="off">Berikutnya</span>
            </nav>
        @endif
    </footer>
</section>

{{-- Popup tolak pendaftaran (dengan alasan) --}}
<dialog id="tolakDialog" class="vm-dialog" aria-labelledby="tolakJudul">
    <form method="POST" id="tolakForm">
        @csrf
        <div class="ad-modal-icon danger">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m15 9-6 6M9 9l6 6"/></svg>
        </div>
        <h2 id="tolakJudul">Tolak Pendaftaran Ini?</h2>
        <p class="vm-dialog-sub">Pendaftaran <strong id="tolakNama"></strong> akan ditolak dan mitra akan diberi tahu.</p>

        <label for="alasan">Alasan penolakan <span>(akan dilihat penjual)</span></label>
        <textarea id="alasan" name="catatan" rows="4" minlength="5" maxlength="255" required placeholder="Contoh: Nama stan tidak sesuai dengan data kantin."></textarea>

        <div class="vm-dialog-actions">
            <button type="button" class="ad-m-btn ghost" data-close>Batal</button>
            <button type="submit" class="ad-m-btn danger">Ya, Tolak</button>
        </div>
    </form>
</dialog>
@endsection

@push('scripts')
<script>
    (function () {
        var dlg = document.getElementById('tolakDialog');
        var form = document.getElementById('tolakForm');
        var nama = document.getElementById('tolakNama');
        var alasan = document.getElementById('alasan');

        document.querySelectorAll('[data-tolak]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                form.action = btn.dataset.action;
                nama.textContent = btn.dataset.nama;
                alasan.value = '';
                dlg.showModal();
                alasan.focus();
            });
        });
        dlg.querySelectorAll('[data-close]').forEach(function (b) {
            b.addEventListener('click', function () { dlg.close(); });
        });
        dlg.addEventListener('click', function (e) { if (e.target === dlg) dlg.close(); });

        @if ($errors->has('catatan'))
            if (window.adToast) adToast(@json($errors->first('catatan')), { tipe: 'error' });
        @endif
    })();
</script>
@endpush
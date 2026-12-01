<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ValidasiController extends Controller
{
    private const TAB = ['menunggu', 'disetujui', 'ditolak'];

    public function index(Request $request)
    {
        $tab = in_array($request->query('tab'), self::TAB, true) ? $request->query('tab') : 'menunggu';

        $jumlah = Tenant::selectRaw('status_verifikasi, COUNT(*) as total')
            ->groupBy('status_verifikasi')
            ->pluck('total', 'status_verifikasi');

        $tenants = Tenant::with('user')
            ->where('status_verifikasi', $tab)
            ->when(
                $tab === 'menunggu',
                fn ($q) => $q->orderBy('id'),                       // pendaftar paling lama di atas
                fn ($q) => $q->orderByDesc('diverifikasi_pada')->orderByDesc('id')
            )
            ->paginate(10)
            ->withQueryString();

        return view('admin.validasi', [
            'tab'      => $tab,
            'tenants'  => $tenants,
            'jumlah'   => $jumlah,
            'adaNotif' => DB::table('notifications')
                ->where('user_id', $request->user()->id)
                ->where('status_baca', false)
                ->exists(),
        ]);
    }

    public function setujui(Request $request, Tenant $tenant)
    {
        if (! in_array($tenant->status_verifikasi, ['menunggu', 'ditolak'], true)) {
            return back()->with('error', $tenant->nama_stan . ' sudah disetujui.');
        }

        $this->putuskan($tenant, $request->user()->id, 'disetujui', null);

        return redirect()->route('admin.validasi', ['tab' => 'menunggu'])
            ->with('success', $tenant->nama_stan . ' berhasil disetujui.');
    }

    public function tolak(Request $request, Tenant $tenant)
    {
        $data = $request->validate([
            'catatan' => ['required', 'string', 'min:5', 'max:255'],
        ], [
            'catatan.required' => 'Alasan penolakan wajib diisi.',
            'catatan.min'      => 'Alasan penolakan minimal :min karakter.',
            'catatan.max'      => 'Alasan penolakan maksimal :max karakter.',
        ]);

        if ($tenant->status_verifikasi !== 'menunggu') {
            return back()->with('error', 'Hanya pendaftaran yang menunggu yang bisa ditolak.');
        }

        $this->putuskan($tenant, $request->user()->id, 'ditolak', $data['catatan']);

        return redirect()->route('admin.validasi', ['tab' => 'menunggu'])
            ->with('success', 'Pendaftaran ' . $tenant->nama_stan . ' ditolak.');
    }

    /** Simpan keputusan admin dan beri tahu penjual lewat notifikasi. */
    private function putuskan(Tenant $tenant, int $adminId, string $status, ?string $catatan): void
    {
        DB::transaction(function () use ($tenant, $adminId, $status, $catatan) {
            $now = now();

            $tenant->forceFill([
                'status_verifikasi'  => $status,
                'catatan_verifikasi' => $catatan,
                'diverifikasi_oleh'  => $adminId,
                'diverifikasi_pada'  => $now,
            ])->save();

            [$judul, $pesan] = $status === 'disetujui'
                ? ['Stan Anda disetujui', "Selamat! {$tenant->nama_stan} telah disetujui. Anda sekarang bisa mulai berjualan."]
                : ['Pendaftaran belum disetujui', "Pendaftaran {$tenant->nama_stan} belum dapat disetujui. Alasan: {$catatan}"];

            DB::table('notifications')->insert([
                'user_id'     => $tenant->user_id,
                'order_id'    => null,
                'judul'       => $judul,
                'pesan'       => $pesan,
                'status_baca' => false,
                'created_at'  => $now,
                'updated_at'  => $now,
            ]);
        });
    }
}
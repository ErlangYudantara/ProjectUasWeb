<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StatusStanController extends Controller
{
    public function index(Request $request)
    {
        // Filter status stan.
        $filter = $request->query('filter', 'semua');

        if (! in_array($filter, ['semua', 'aktif', 'nonaktif'], true)) {
            $filter = 'semua';
        }

        // Pencarian nama stan atau nama pemilik.
        $keyword = trim($request->query('cari', ''));

        // Jumlah seluruh stan berdasarkan status akun.
        $jumlah = Tenant::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        // Data stan sesuai filter dan pencarian.
        $tenants = Tenant::with('user')
            ->withCount('menus')
            ->when($filter !== 'semua', function ($query) use ($filter) {
                $query->where('status', $filter);
            })
            ->when($keyword !== '', function ($query) use ($keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('nama_stan', 'like', "%{$keyword}%")
                        ->orWhereHas('user', function ($userQuery) use ($keyword) {
                            $userQuery->where('nama', 'like', "%{$keyword}%");
                        });
                });
            })
            ->orderBy('id')
            ->paginate(5)
            ->withQueryString();

        return view('admin.status-stan', [
            'tenants' => $tenants,
            'filter' => $filter,
            'keyword' => $keyword,
            'jumlah' => $jumlah,
            'adaNotif' => DB::table('notifications')
                ->where('user_id', $request->user()->id)
                ->where('status_baca', false)
                ->exists(),
        ]);
    }

    public function toggleStatus(Tenant $tenant)
    {
        $statusBaru = $tenant->status === 'aktif'
            ? 'nonaktif'
            : 'aktif';

        $tenant->update([
            'status' => $statusBaru,
        ]);

        return back()->with(
            'success',
            $tenant->nama_stan . ' berhasil diubah menjadi '
            . ($statusBaru === 'aktif' ? 'Aktif' : 'Nonaktif') . '.'
        );
    }
}

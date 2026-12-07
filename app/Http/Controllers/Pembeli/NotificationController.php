<?php

namespace App\Http\Controllers\Pembeli;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class NotificationController extends Controller
{
    // Lonceng hanya menampilkan dua jenis notifikasi ini
    private const JUDUL_TAMPIL = ['Pesanan siap diambil', 'Pesanan selesai'];

    public function index(Request $request)
    {
        $uid = $request->user()->id;

        $items = DB::table('notifications')
            ->where('user_id', $uid)
            ->whereIn('judul', self::JUDUL_TAMPIL)
            ->orderByDesc('created_at')
            ->limit(10)
            ->get()
            ->map(fn ($n) => [
                'id'     => $n->id,
                'judul'  => $n->judul,
                'teks'   => $n->pesan,
                'url'    => route('status-pesanan.index'),
                'waktu'  => Carbon::parse($n->created_at)->diffForHumans(),
                'dibaca' => (bool) $n->status_baca,
            ]);

        $belum = DB::table('notifications')
            ->where('user_id', $uid)
            ->whereIn('judul', self::JUDUL_TAMPIL)
            ->where('status_baca', false)
            ->count();

        return response()->json(['belum_dibaca' => $belum, 'items' => $items]);
    }

    public function baca(Request $request)
    {
        DB::table('notifications')
            ->where('user_id', $request->user()->id)
            ->where('status_baca', false)
            ->update(['status_baca' => true, 'updated_at' => now()]);

        return response()->json(['ok' => true]);
    }

    public function hapus(Request $request, $id)
    {
        DB::table('notifications')
            ->where('user_id', $request->user()->id)
            ->where('id', $id)
            ->delete();

        return response()->json(['ok' => true]);
    }

    public function hapusSemua(Request $request)
    {
        DB::table('notifications')
            ->where('user_id', $request->user()->id)
            ->delete();

        return response()->json(['ok' => true]);
    }
}
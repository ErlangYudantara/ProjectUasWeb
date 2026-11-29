<?php

namespace App\Http\Middleware;

use App\Models\Tenant;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Penjual hanya boleh memakai fitur penjual kalau stannya sudah disetujui admin. */
class PenjualDisetujui
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        abort_unless($user && $user->role === 'penjual', 403);

        $tenant = Tenant::where('user_id', $user->id)->first();

        if (! $tenant || $tenant->status_verifikasi !== 'disetujui') {
            return redirect()->route('penjual.status');
        }

        return $next($request);
    }
}
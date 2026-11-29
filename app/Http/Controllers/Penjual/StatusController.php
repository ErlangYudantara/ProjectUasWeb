<?php

namespace App\Http\Controllers\Penjual;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use Illuminate\Http\Request;

class StatusController extends Controller
{
    public function show(Request $request)
    {
        $tenant = Tenant::where('user_id', $request->user()->id)->first();

        if ($tenant && $tenant->status_verifikasi === 'disetujui') {
            return redirect()->route('penjual.dashboard');
        }

        return view('penjual.status', ['tenant' => $tenant]);
    }
}
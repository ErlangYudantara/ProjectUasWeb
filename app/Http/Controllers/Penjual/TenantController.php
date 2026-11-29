<?php

namespace App\Http\Controllers\Penjual;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Storage;

class TenantController extends Controller
{
    public function edit()
    {
        $user   = auth()->user();
        $tenant = $user->tenant;

        return view('penjual.profil.index', compact('user', 'tenant'));
    }

    public function update(Request $request)
    {
        $user   = auth()->user();
        $tenant = $user->tenant;

        $data = $request->validate([
            'nama_stan'    => 'required|string|max:100',
            'nama_pemilik' => 'required|string|max:100',
            'no_whatsapp'  => 'required|string|max:20',
            'jam_buka'     => 'nullable|date_format:H:i',
            'jam_tutup'    => 'nullable|date_format:H:i|after:jam_buka',
            'foto'         => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'hapus_foto'   => 'nullable|boolean',
        ]);

        // Foto: ganti, hapus, atau biarkan seperti semula
        $foto = $tenant->foto;

        if ($request->hasFile('foto')) {
            if ($tenant->foto) {
                Storage::disk('public')->delete($tenant->foto);
            }
            $foto = $request->file('foto')->store('tenants', 'public');
        } elseif ($request->boolean('hapus_foto')) {
            if ($tenant->foto) {
                Storage::disk('public')->delete($tenant->foto);
            }
            $foto = null;
        }

        $tenant->update([
            'nama_stan' => $data['nama_stan'],
            'jam_buka'  => $data['jam_buka'] ?? null,
            'jam_tutup' => $data['jam_tutup'] ?? null,
            'foto'      => $foto,
        ]);

        $user->update([
            'nama'        => $data['nama_pemilik'],
            'no_whatsapp' => $data['no_whatsapp'],
        ]);

        return redirect()->route('penjual.profil.index')
            ->with('success', 'Informasi utama berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'password_lama' => ['required', 'current_password'],
            'password_baru' => ['required', 'confirmed',
                                Password::min(8)->mixedCase()->numbers()->symbols()],
        ], [
            'password_lama.current_password' => 'Kata sandi saat ini salah.',
            'password_baru.confirmed'        => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        $user = auth()->user();
        $user->password = $data['password_baru'];   // di-hash otomatis oleh casts di User.php
        $user->save();

        return redirect()->route('penjual.profil.index')
            ->with('success', 'Kata sandi berhasil diganti.');
    }
}
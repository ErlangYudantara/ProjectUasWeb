<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PenjualRegisterController extends Controller
{
    public function showRegister()
    {
        return view('auth.register-penjual');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'nama'            => ['required', 'string', 'max:100'],
            'email'           => ['required', 'email', 'max:100', 'unique:users,email'],
            'password'        => ['required', 'string', 'min:8', 'confirmed'],
            'nama_stan'       => ['required', 'string', 'max:100', 'unique:tenants,nama_stan'],
            'jam_buka'        => ['required', 'date_format:H:i'],
            'jam_tutup'       => ['required', 'date_format:H:i', 'after:jam_buka'],
            'terms'           => ['accepted'],
        ], [
            'required'     => ':attribute wajib diisi.',
            'email'        => 'Format email tidak valid.',
            'unique'       => ':attribute sudah terdaftar.',
            'min.string'   => ':attribute minimal :min karakter.',
            'max.string'   => ':attribute maksimal :max karakter.',
            'confirmed'    => 'Konfirmasi kata sandi tidak cocok.',
            'after'        => 'Jam tutup harus setelah jam buka.',
            'date_format'  => 'Format jam tidak valid.',
            'accepted'     => 'Anda harus menyetujui pernyataan ini.',
        ], [
            'nama'            => 'Nama lengkap',
            'email'           => 'Email',
            'password'        => 'Kata sandi',
            'nama_stan'       => 'Nama stan',
            'jam_buka'        => 'Jam buka',
            'jam_tutup'       => 'Jam tutup',
        ]);

        $user = DB::transaction(function () use ($data) {
            // Peran di-hardcode: tidak pernah dibaca dari input form
            $user = new User();
            $user->forceFill([
                'nama'            => $data['nama'],
                'email'           => $data['email'],
                'password'        => Hash::make($data['password']),
                'role'            => 'penjual',
            ])->save();

            Tenant::create([
                'user_id'           => $user->id,
                'nama_stan'         => $data['nama_stan'],
                'jam_buka'          => $data['jam_buka'],
                'jam_tutup'         => $data['jam_tutup'],
                'status'            => 'aktif',
                'status_verifikasi' => 'menunggu',
            ]);

            // Beri tahu semua admin ada pendaftar baru
            $now = now();
            $notif = User::where('role', 'admin')->pluck('id')->map(fn ($id) => [
                'user_id'     => $id,
                'judul'       => 'Pendaftaran stan baru',
                'pesan'       => $data['nama_stan'] . ' (' . $data['nama'] . ') menunggu verifikasi.',
                'status_baca' => false,
                'created_at'  => $now,
                'updated_at'  => $now,
            ])->all();
            if ($notif) {
                DB::table('notifications')->insert($notif);
            }

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('penjual.status')
            ->with('success', 'Pendaftaran berhasil. Stan Anda akan diverifikasi oleh admin.');
    }
}
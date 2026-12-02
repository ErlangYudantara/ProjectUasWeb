<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
class ProfileController extends Controller
{
    /**
     * Menampilkan halaman Profil Super Admin.
     */
    public function index(Request $request)
    {
        return view('admin.profile', [
            'user' => $request->user(),
            'adaNotif' => true,
        ]);
    }

    /**
     * Memperbarui nama, username, dan nomor WhatsApp.
     */

    public function updateInfo(Request $request)
    {
        $user = $request->user();

        $validated = $request->validateWithBag('profile', [
            'nama' => ['required', 'string', 'max:255'],

            'username' => [
                'required',
                'string',
                'max:50',
                'alpha_dash',
                Rule::unique('users', 'username')->ignore($user->id),
            ],

            'no_whatsapp' => ['required', 'string', 'max:20'],
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'nama.max' => 'Nama maksimal 255 karakter.',
            'username.required' => 'Username administrator wajib diisi.',
            'username.max' => 'Username maksimal 50 karakter.',
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, tanda hubung, dan garis bawah.',
            'username.unique' => 'Username sudah digunakan akun lain.',
            'no_whatsapp.required' => 'Nomor kontak wajib diisi.',
            'no_whatsapp.max' => 'Nomor kontak maksimal 20 karakter.',
        ]);

        // Simpan langsung ke tabel users
        DB::table('users')
            ->where('id', $user->id)
            ->update([
                'nama' => $validated['nama'],
                'username' => trim($validated['username']),
                'no_whatsapp' => $validated['no_whatsapp'],
            ]);

        return redirect()
            ->route('admin.profil')
            ->with('contact_success', 'Informasi akun berhasil diperbarui.');
    }

    /**
     * Memperbarui kata sandi Super Admin.
     */
    public function updatePassword(Request $request)
    {
        $validated = $request->validateWithBag('password', [
            'current_password' => [
                'required',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'regex:/[A-Z]/',
                'regex:/[a-z]/',
                'regex:/[0-9]/',
                'regex:/[^A-Za-z0-9]/',
                'confirmed',
            ],
        ], [
            'current_password.required' => 'Kata sandi lama wajib diisi.',

            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.regex' => 'Kata sandi harus memiliki huruf besar, huruf kecil, angka, dan simbol.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $user = $request->user();

        // Periksa kata sandi lama
        if (!Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors([
                'current_password' => 'Kata sandi lama yang dimasukkan salah.',
            ], 'password');
        }

        // Simpan kata sandi baru
        $user->password = $validated['password'];
        $user->save();

        return redirect()
            ->route('admin.profil')
            ->with('password_success', 'Kata sandi berhasil diperbarui.');
    }
}

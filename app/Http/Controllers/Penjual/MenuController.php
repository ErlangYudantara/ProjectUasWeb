<?php

namespace App\Http\Controllers\Penjual;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Menu;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class MenuController extends Controller
{
    /**
     * Mengambil stan milik penjual yang sedang login.
     */
    private function tenant()
    {
        return Tenant::where('user_id', auth()->id())->firstOrFail();
    }

    /**
     * Menampilkan seluruh menu milik stan penjual.
     */
    public function index(Request $request)
    {
        $tenant = $this->tenant();

        $kategoriAktif = $request->query('kategori', 'semua');

        // Query dasar seluruh menu milik stan.
        $queryMenu = Menu::with('category')
            ->withSum('orderDetails as total_terjual', 'jumlah')
            ->where('tenant_id', $tenant->id);

        // Jumlah seluruh menu sebelum filter kategori.
        $jumlahSemua = (clone $queryMenu)->count();

        // Mengambil jumlah menu berdasarkan kategori.
        $categories = Category::withCount([
            'menus' => function ($query) use ($tenant) {
                $query->where('tenant_id', $tenant->id);
            }
        ])
            ->orderBy('id')
            ->get();

        // Mengambil menu sesuai kategori yang dipilih.
        $menus = (clone $queryMenu)
            ->when(
                $kategoriAktif !== 'semua',
                function ($query) use ($kategoriAktif) {
                    $query->where('category_id', $kategoriAktif);
                }
            )
            ->latest()
            ->get();

        return view('penjual.menu.index', compact(
            'tenant',
            'menus',
            'categories',
            'kategoriAktif',
            'jumlahSemua'
        ));
    }

    /**
     * Menampilkan form tambah menu.
     */
    public function create()
    {
        $tenant = $this->tenant();
        $categories = Category::orderBy('id')->get();

        return view('penjual.menu.create', compact(
            'tenant',
            'categories'
        ));
    }

    /**
     * Menyimpan menu baru.
     */
    public function store(Request $request)
    {
        $tenant = $this->tenant();

        $validated = $request->validate([
            'nama_menu' => ['required', 'string', 'max:255'],
            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id'),
            ],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'harga' => ['required', 'numeric', 'min:0', 'max:999999999'],
            'stok' => ['required', 'integer', 'min:0'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'nama_menu.required' => 'Nama menu wajib diisi.',
            'category_id.required' => 'Silakan pilih kategori menu.',
            'category_id.exists' => 'Kategori yang dipilih tidak tersedia.',
            'harga.required' => 'Harga menu wajib diisi.',
            'harga.numeric' => 'Harga harus berupa angka.',
            'stok.required' => 'Stok menu wajib diisi.',
            'stok.integer' => 'Stok harus berupa bilangan bulat.',
            'foto.image' => 'File foto harus berupa gambar.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $fotoPath = null;

        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('menus', 'public');
        }

        Menu::create([
            'tenant_id' => $tenant->id,
            'category_id' => $validated['category_id'],
            'nama_menu' => $validated['nama_menu'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'harga' => $validated['harga'],
            'stok' => $validated['stok'],
            'foto' => $fotoPath,
            'status' => $validated['stok'] > 0 ? 'tersedia' : 'habis',
        ]);

        return redirect()
            ->route('penjual.menu.index')
            ->with('success', 'Menu berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit menu.
     */
    public function edit($id)
    {
        $tenant = $this->tenant();

        $menu = Menu::where('tenant_id', $tenant->id)
            ->findOrFail($id);

        $categories = Category::orderBy('id')->get();

        return view('penjual.menu.edit', compact(
            'tenant',
            'menu',
            'categories'
        ));
    }

    /**
     * Memperbarui menu.
     */
    public function update(Request $request, $id)
    {
        $tenant = $this->tenant();

        $menu = Menu::where('tenant_id', $tenant->id)
            ->findOrFail($id);

        $validated = $request->validate([
            'nama_menu' => ['required', 'string', 'max:255'],
            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id'),
            ],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'harga' => ['required', 'numeric', 'min:0', 'max:999999999'],
            'stok' => ['required', 'integer', 'min:0'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $data = [
            'category_id' => $validated['category_id'],
            'nama_menu' => $validated['nama_menu'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'harga' => $validated['harga'],
            'stok' => $validated['stok'],
        ];

        if ($request->hasFile('foto')) {
            if ($menu->foto && !str_starts_with($menu->foto, 'images/')) {
                Storage::disk('public')->delete($menu->foto);
            }

            $data['foto'] = $request->file('foto')
                ->store('menus', 'public');
        }

        if ($validated['stok'] <= 0) {
            $data['status'] = 'habis';
        } elseif ($menu->status === 'habis') {
            $data['status'] = 'tersedia';
        }

        $menu->update($data);

        return redirect()
            ->route('penjual.menu.index')
            ->with('success', 'Menu berhasil diperbarui.');
    }

    /**
     * Mengubah ketersediaan menu.
     */
    public function toggleStatus($id)
    {
        $tenant = $this->tenant();

        $menu = Menu::where('tenant_id', $tenant->id)
            ->findOrFail($id);

        if ($menu->stok <= 0) {
            return back()->with(
                'error',
                'Stok menu habis. Tambahkan stok terlebih dahulu.'
            );
        }

        $menu->update([
            'status' => $menu->status === 'tersedia' ? 'habis' : 'tersedia',
        ]);

        return back()->with(
            'success',
            'Status ketersediaan menu berhasil diubah.'
        );
    }

    /**
     * Menghapus menu.
     */
    public function destroy($id)
{
    $tenant = $this->tenant();

    $menu = Menu::where('tenant_id', $tenant->id)->findOrFail($id);

    // withTrashed: hitung juga riwayat pada menu yang sudah soft delete
    if ($menu->orderDetails()->exists()) {
        // Sudah pernah dipesan: soft delete supaya riwayat pesanan tetap utuh
        $menu->delete();
    } else {
        // Belum pernah dipesan: hapus permanen beserta fotonya
        if ($menu->foto && ! str_starts_with($menu->foto, 'images/')) {
            Storage::disk('public')->delete($menu->foto);
        }
        $menu->forceDelete();
    }

    return redirect()
        ->route('penjual.menu.index')
        ->with('success', 'Menu berhasil dihapus.');
}
}
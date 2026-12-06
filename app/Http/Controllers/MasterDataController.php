<?php

namespace App\Http\Controllers;

use App\Models\KategoriMobil;
use App\Models\Merek;
use Illuminate\Http\Request;

class MasterDataController extends Controller
{
    public function index()
    {
        $daftarMerek = Merek::withCount('mobil')
            ->orderBy('nama_merek')
            ->get();

        $daftarKategori = KategoriMobil::withCount('mobil')
            ->orderBy('nama_kategori')
            ->get();

        return view('admin.master.index', compact('daftarMerek', 'daftarKategori'));
    }

    public function storeMerek(Request $request)
    {
        $validated = $request->validate([
            'nama_merek' => ['required', 'string', 'max:60', 'unique:merek,nama_merek'],
        ], [
            'nama_merek.required' => 'Nama merek wajib diisi.',
            'nama_merek.unique' => 'Merek tersebut sudah terdaftar.',
        ]);

        Merek::create(['nama_merek' => $validated['nama_merek']]);

        return redirect()->route('master.index')
            ->with('success', "Merek \"{$validated['nama_merek']}\" berhasil ditambahkan.");
    }

    public function updateMerek(Request $request, Merek $merek)
    {
        $validated = $request->validate([
            'nama_merek' => ['required', 'string', 'max:60', 'unique:merek,nama_merek,' . $merek->id],
        ], [
            'nama_merek.required' => 'Nama merek wajib diisi.',
            'nama_merek.unique' => 'Merek tersebut sudah terdaftar.',
        ]);

        $merek->update(['nama_merek' => $validated['nama_merek']]);

        return redirect()->route('master.index')
            ->with('success', 'Data merek berhasil diperbarui.');
    }

    public function destroyMerek(Merek $merek)
    {
        if ($merek->mobil()->exists()) {
            return back()->with('error', "Merek \"{$merek->nama_merek}\" tidak dapat dihapus karena masih digunakan oleh data mobil.");
        }

        $nama = $merek->nama_merek;
        $merek->delete();

        return redirect()->route('master.index')
            ->with('success', "Merek \"{$nama}\" berhasil dihapus.");
    }

    public function storeKategori(Request $request)
    {
        $validated = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:60', 'unique:kategori_mobil,nama_kategori'],
        ], [
            'nama_kategori.required' => 'Nama kategori mobil wajib diisi.',
            'nama_kategori.unique' => 'Kategori mobil tersebut sudah terdaftar.',
        ]);

        KategoriMobil::create(['nama_kategori' => $validated['nama_kategori']]);

        return redirect()->route('master.index')
            ->with('success', "Kategori \"{$validated['nama_kategori']}\" berhasil ditambahkan.");
    }

    public function updateKategori(Request $request, KategoriMobil $kategori)
    {
        $validated = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:60', 'unique:kategori_mobil,nama_kategori,' . $kategori->id],
        ], [
            'nama_kategori.required' => 'Nama kategori mobil wajib diisi.',
            'nama_kategori.unique' => 'Kategori mobil tersebut sudah terdaftar.',
        ]);

        $kategori->update(['nama_kategori' => $validated['nama_kategori']]);

        return redirect()->route('master.index')
            ->with('success', 'Data kategori mobil berhasil diperbarui.');
    }

    public function destroyKategori(KategoriMobil $kategori)
    {
        if ($kategori->mobil()->exists()) {
            return back()->with('error', "Kategori \"{$kategori->nama_kategori}\" tidak dapat dihapus karena masih digunakan oleh data mobil.");
        }

        $nama = $kategori->nama_kategori;
        $kategori->delete();

        return redirect()->route('master.index')
            ->with('success', "Kategori \"{$nama}\" berhasil dihapus.");
    }
}
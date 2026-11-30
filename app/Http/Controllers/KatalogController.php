<?php

namespace App\Http\Controllers;

use App\Models\KategoriMobil;
use App\Models\Merek;
use App\Models\Mobil;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $baseQuery = Mobil::whereHas('status', fn ($q) => $q->where('kode', 'siap_dipasarkan'));

        $query = (clone $baseQuery)->with(['merek', 'kategori', 'fotoUtama', 'foto']);

        // Pencarian kata kunci (tipe, merek, warna, deskripsi)
        if ($request->filled('q')) {
            $keyword = $request->q;
            $query->where(function ($q) use ($keyword) {
                $q->where('tipe', 'like', "%{$keyword}%")
                    ->orWhere('warna', 'like', "%{$keyword}%")
                    ->orWhere('deskripsi', 'like', "%{$keyword}%")
                    ->orWhereHas('merek', fn ($m) => $m->where('nama_merek', 'like', "%{$keyword}%"));
            });
        }

        // Filter Merek, Kategori, dan Tahun
        if ($request->filled('merek_id')) {
            $query->where('merek_id', $request->merek_id);
        }
        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }
        if ($request->filled('tahun')) {
            $query->where('tahun', $request->tahun);
        }

        // Pengurutan katalog
        switch ($request->input('urut', 'terbaru')) {
            case 'harga_asc':
                $query->orderByRaw('harga_jual IS NULL, harga_jual ASC');
                break;
            case 'harga_desc':
                $query->orderByRaw('harga_jual IS NULL, harga_jual DESC');
                break;
            case 'tahun_desc':
                $query->orderByDesc('tahun')->latest('id');
                break;
            default:
                $query->latest('tanggal_siap_dipasarkan')->latest('id');
                break;
        }

        $daftarMobil = $query->paginate(9)->withQueryString();
        $mereks = Merek::orderBy('nama_merek')->get();
        $kategoris = KategoriMobil::orderBy('nama_kategori')->get();

        // Daftar tahun unik dari mobil yang tersedia untuk dropdown filter
        $daftarTahun = (clone $baseQuery)
            ->select('tahun')
            ->distinct()
            ->orderByDesc('tahun')
            ->pluck('tahun');

        return view('public.katalog', compact('daftarMobil', 'mereks', 'kategoris', 'daftarTahun'));
    }

    public function show(Mobil $mobil)
    {
        $mobil->load(['merek', 'kategori', 'status', 'foto']);

        // Cegah akses publik ke mobil yang belum siap dipasarkan atau sudah terjual
        if (! $mobil->status || $mobil->status->kode !== 'siap_dipasarkan') {
            abort(404);
        }

        // Rekomendasi 3 mobil siap dipasarkan lainnya
        $mobilLainnya = Mobil::with(['merek', 'fotoUtama', 'foto'])
            ->where('id', '!=', $mobil->id)
            ->whereHas('status', fn ($q) => $q->where('kode', 'siap_dipasarkan'))
            ->latest('tanggal_siap_dipasarkan')
            ->take(3)
            ->get();

        return view('public.detail', compact('mobil', 'mobilLainnya'));
    }
}
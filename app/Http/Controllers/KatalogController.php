<?php

namespace App\Http\Controllers;

use App\Models\KategoriMobil;
use App\Models\Merek;
use App\Models\Mobil;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $baseQuery = Mobil::whereHas('status', fn ($q) => $q->where('kode', 'siap_dipasarkan'));

        $query = (clone $baseQuery)->with(['merek', 'kategori', 'fotoUtama', 'foto']);

        if ($request->filled('q')) {
            $keyword = $request->q;
            $query->where(function ($q) use ($keyword) {
                $q->where('tipe', 'like', "%{$keyword}%")
                    ->orWhere('warna', 'like', "%{$keyword}%")
                    ->orWhere('deskripsi', 'like', "%{$keyword}%")
                    ->orWhereHas('merek', fn ($m) => $m->where('nama_merek', 'like', "%{$keyword}%"));
            });
        }

        if ($request->filled('merek_id')) {
            $query->where('merek_id', $request->merek_id);
        }
        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }
        if ($request->filled('tahun')) {
            $query->where('tahun', $request->tahun);
        }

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

        $daftarTahun = (clone $baseQuery)
            ->select('tahun')
            ->distinct()
            ->orderByDesc('tahun')
            ->pluck('tahun');

        return view('public.katalog', compact('daftarMobil', 'mereks', 'kategoris', 'daftarTahun'));
    }

    public function show(Mobil $mobil, WhatsAppService $whatsAppService)
    {
        $mobil->load(['merek', 'kategori', 'status', 'foto']);

        if (! $mobil->status || $mobil->status->kode !== 'siap_dipasarkan') {
            abort(404);
        }

        $mobilLainnya = Mobil::with(['merek', 'fotoUtama', 'foto'])
            ->where('id', '!=', $mobil->id)
            ->whereHas('status', fn ($q) => $q->where('kode', 'siap_dipasarkan'))
            ->latest('tanggal_siap_dipasarkan')
            ->take(3)
            ->get();

        $infoJamLayanan = $whatsAppService->cekJamLayanan();

        return view('public.detail', compact('mobil', 'mobilLainnya', 'infoJamLayanan'));
    }
}
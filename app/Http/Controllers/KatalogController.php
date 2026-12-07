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
        $baseQuery = Mobil::whereHas('status', fn ($q) =>$q->where('kode', 'siap_dipasarkan'));

        $query = (clone$baseQuery)->with(['merek', 'kategori', 'fotoUtama', 'foto']);

        if ($request->filled('q')) {
            $keyword =$request->q;
            $query->where(function ($q) use ($keyword) {
                $q->where('tipe', 'like', "\%{$keyword}%")
                    ->orWhere('warna', 'like', "%{$keyword}%")
                    ->orWhere('deskripsi', 'like', "%{$keyword}%")
                    ->orWhereHas('merek', fn ($m) => $m->where('nama_merek', 'like', "\%{$keyword}%"));
            });
        }

        if ($request->filled('merek_id')) {
            $query->where('merek_id',$request->merek_id);
        }
        if ($request->filled('kategori_id')) {
            $query->where('kategori_id',$request->kategori_id);
        }
        if ($request->filled('tahun')) {
            $query->where('tahun',$request->tahun);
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

        $daftarMobil =$query->paginate(9)->withQueryString();
        $mereks = Merek::orderBy('nama_merek')->get();$kategoris = KategoriMobil::orderBy('nama_kategori')->get();

        $daftarTahun = (clone$baseQuery)
            ->select('tahun')
            ->distinct()
            ->orderByDesc('tahun')
            ->pluck('tahun');

        return view('public.katalog', compact('daftarMobil', 'mereks', 'kategoris', 'daftarTahun'));
    }

    public function show(Mobil $mobil, WhatsAppService$whatsAppService)
    {
        $mobil->load(['merek', 'kategori', 'status', 'foto']);

        if (! $mobil->status || $mobil->status->kode !== 'siap_dipasarkan') {
            abort(404);
        }

        $mobilLainnya = Mobil::with(['merek', 'fotoUtama', 'foto'])
            ->where('id', '!=', $mobil->id)
            ->whereHas('status', fn ($q) =>$q->where('kode', 'siap_dipasarkan'))
            ->latest('tanggal_siap_dipasarkan')
            ->take(3)
            ->get();

        $infoJamLayanan =$whatsAppService->cekJamLayanan();

        return view('public.detail', compact('mobil', 'mobilLainnya', 'infoJamLayanan'));
    }

    public function about(WhatsAppService $whatsAppService)
    {
        $pengaturan =$whatsAppService->getPengaturan();
        $infoJamLayanan =$whatsAppService->cekJamLayanan();

        $jumlahSiapDipasarkan = Mobil::whereHas('status', fn ($q) =>$q->where('kode', 'siap_dipasarkan'))->count();

        $waUmumUrl =$whatsAppService->buatTautan(
            'Halo Showroom Bintang Jaya Motor Palembang, saya ingin bertanya mengenai ketersediaan unit mobil bekas.'
        );

        // Format nomor WhatsApp untuk ditampilkan di layar (misal 62813... -> 0813-6799-9919)
        $angkaWa = preg_replace('/[^0-9]/', '', (string)$pengaturan->nomor_whatsapp);
        $nomorLokal = str_starts_with($angkaWa, '62') ? '0' . substr($angkaWa, 2) :$angkaWa;
        $nomorWaTampil = strlen($nomorLokal) >= 10
            ? substr($nomorLokal, 0, 4) . '-' . substr($nomorLokal, 4, 4) . '-' . substr($nomorLokal, 8) :$nomorLokal;

        return view('public.about', compact(
            'pengaturan',
            'infoJamLayanan',
            'jumlahSiapDipasarkan',
            'waUmumUrl',
            'nomorWaTampil'
        ));
    }
}
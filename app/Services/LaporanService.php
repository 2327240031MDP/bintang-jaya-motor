<?php

namespace App\Services;

use App\Models\Mobil;
use App\Models\MobilKeluar;
use App\Models\PengajuanPemasaran;
use App\Models\PersiapanMobil;
use Carbon\Carbon;

class LaporanService
{
    public function __construct(private AgingStockService $agingStockService)
    {
    }

    public function getLaporanOperasional(Carbon $tanggalMulai, Carbon$tanggalSelesai): array
    {
        $mulaiDate =$tanggalMulai->toDateString();
        $selesaiDate =$tanggalSelesai->toDateString();
        $mulaiDateTime =$tanggalMulai->copy()->startOfDay();
        $selesaiDateTime =$tanggalSelesai->copy()->endOfDay();

        // 1. Posisi Stok Saat Ini (Snapshot Keseluruhan)
        $stokSaatIni = [
            'baru_masuk' => Mobil::whereHas('status', fn ($q) =>$q->where('kode', 'baru_masuk'))->count(),
            'dalam_servis' => Mobil::whereHas('status', fn ($q) =>$q->where('kode', 'dalam_servis'))->count(),
            'siap_dipasarkan' => Mobil::whereHas('status', fn ($q) =>$q->where('kode', 'siap_dipasarkan'))->count(),
            'terjual' => Mobil::whereHas('status', fn ($q) =>$q->where('kode', 'terjual'))->count(),
        ];
        $stokSaatIni['total_aktif'] =$stokSaatIni['baru_masuk']
            + $stokSaatIni['dalam_servis']
            + $stokSaatIni['siap_dipasarkan'];

        // 2. Aktivitas Inventaris pada Periode Terpilih
        $daftarMobilMasuk = Mobil::with(['merek', 'kategori', 'status'])
            ->whereBetween('tanggal_masuk', [$mulaiDate,$selesaiDate])
            ->orderByDesc('tanggal_masuk')
            ->orderByDesc('id')
            ->get();

        $daftarServisSelesai = PersiapanMobil::with(['mobil.merek', 'detail'])
            ->where('status_persiapan', 'selesai')
            ->whereNotNull('tanggal_selesai')
            ->whereBetween('tanggal_selesai', [$mulaiDate,$selesaiDate])
            ->orderByDesc('tanggal_selesai')
            ->get()
            ->map(function (PersiapanMobil $servis) {$mulai = $servis->tanggal_mulai->copy()->startOfDay();$selesai = $servis->tanggal_selesai->copy()->startOfDay();$servis->durasi_servis_hari = (int) max(0, round($mulai->diffInDays($selesai)));

                return $servis;
            });

        $rataRataDurasiServis =$daftarServisSelesai->isNotEmpty()
            ? round($daftarServisSelesai->avg('durasi_servis_hari'), 1)
            : 0;

        // Durasi rata-rata dari tanggal masuk hingga tanggal siap dipasarkan (pada periode terpilih)
        $daftarSiapPeriode = Mobil::whereNotNull('tanggal_siap_dipasarkan')
            ->whereBetween('tanggal_siap_dipasarkan', [$mulaiDate,$selesaiDate])
            ->get()
            ->map(function (Mobil $mobil) {$masuk = $mobil->tanggal_masuk->copy()->startOfDay();$siap = $mobil->tanggal_siap_dipasarkan->copy()->startOfDay();$mobil->durasi_masuk_ke_siap_hari = (int) max(0, round($masuk->diffInDays($siap)));

                return $mobil;
            });

        $rataRataMasukKeSiap =$daftarSiapPeriode->isNotEmpty()
            ? round($daftarSiapPeriode->avg('durasi_masuk_ke_siap_hari'), 1)
            : 0;

        $daftarMobilKeluar = MobilKeluar::with(['mobil.merek', 'mobil.kategori', 'pelanggan', 'user'])
            ->whereBetween('tanggal_keluar', [$mulaiDate,$selesaiDate])
            ->orderByDesc('tanggal_keluar')
            ->orderByDesc('id')
            ->get()
            ->map(function (MobilKeluar $item) {$acuan = ($item->mobil->tanggal_siap_dipasarkan ?? $item->mobil->tanggal_masuk)
                    ->copy()
                    ->startOfDay();
                $keluar =$item->tanggal_keluar->copy()->startOfDay();

                $item->lama_terjual_hari = (int) max(0, round($acuan->diffInDays($keluar)));

                return $item;
            });

        $rataRataLamaTerjual =$daftarMobilKeluar->isNotEmpty()
            ? round($daftarMobilKeluar->avg('lama_terjual_hari'), 1)
            : 0;

        // 3. Merek Terlaris pada Periode Terpilih (Non-Finansial: berdasarkan jumlah unit keluar)
        $merekTerlaris =$daftarMobilKeluar
            ->groupBy(fn ($item) =>$item->mobil->merek->nama_merek ?? 'Lainnya')
            ->map(fn ($group,$namaMerek) => [
                'nama_merek' => $namaMerek,
                'jumlah' => $group->count(),
            ])
            ->sortByDesc('jumlah')
            ->values()
            ->take(5);

        // 4. Rekap Efektivitas Pemasaran (Lead Minat Beli & Penawaran Jual) pada Periode Terpilih
        $daftarPengajuan = PengajuanPemasaran::with(['mobil.merek', 'penanggungJawab'])
            ->whereBetween('created_at', [$mulaiDateTime,$selesaiDateTime])
            ->orderByDesc('created_at')
            ->get();

        $totalPengajuan =$daftarPengajuan->count();
        $totalMinatBeli =$daftarPengajuan->where('jenis', 'minat_beli')->count();
        $totalPenawaranJual =$daftarPengajuan->where('jenis', 'penawaran_jual')->count();
        $totalDitindaklanjuti =$daftarPengajuan->where('status', 'sudah_ditindaklanjuti')->count();
        $rasioTindakLanjut =$totalPengajuan > 0
            ? round(($totalDitindaklanjuti / $totalPengajuan) * 100, 1)
            : 0;

        // Unit paling banyak diminati pada periode terpilih
        $unitTerfavorit =$daftarPengajuan
            ->where('jenis', 'minat_beli')
            ->filter(fn ($p) =>$p->mobil !== null)
            ->groupBy('mobil_id')
            ->map(function ($group) {
                $mobil =$group->first()->mobil;

                return [
                    'nama_unit' => $mobil->merek->nama_merek . ' ' . $mobil->tipe . ' (' .$mobil->tahun . ')',
                    'nopol' => $mobil->nopol ?? '-',
                    'jumlah_minat' => $group->count(),
                ];
            })
            ->sortByDesc('jumlah_minat')
            ->values()
            ->take(5);

        // 5. Ringkasan Aging Stock Aktif
        $agingData =$this->agingStockService->getDaftarSiapDipasarkan();

        return [
            'periode' => [
                'mulai' => $tanggalMulai,
                'selesai' => $tanggalSelesai,
            ],
            'stok_saat_ini' => $stokSaatIni,
            'ringkasan_periode' => [
                'mobil_masuk' => $daftarMobilMasuk->count(),
                'servis_selesai' => $daftarServisSelesai->count(),
                'mobil_terjual' => $daftarMobilKeluar->count(),
                'rata_rata_durasi_servis' => $rataRataDurasiServis,
                'rata_rata_masuk_ke_siap' => $rataRataMasukKeSiap,
                'rata_rata_lama_terjual' => $rataRataLamaTerjual,
            ],
            'pemasaran' => [
                'total' => $totalPengajuan,
                'minat_beli' => $totalMinatBeli,
                'penawaran_jual' => $totalPenawaranJual,
                'baru' => $totalPengajuan -$totalDitindaklanjuti,
                'ditindaklanjuti' => $totalDitindaklanjuti,
                'rasio_tindak_lanjut' => $rasioTindakLanjut,
                'unit_terfavorit' => $unitTerfavorit,
            ],
            'aging' => [
                'batas_hari' => $agingData['batas_hari'],
                'total_aging' => $agingData['aging']->count(),
                'total_mendekati' => $agingData['mendekati']->count(),
                'daftar_aging' => $agingData['aging'],
            ],
            'merek_terlaris' => $merekTerlaris,
            'daftar_mobil_masuk' => $daftarMobilMasuk,
            'daftar_mobil_keluar' => $daftarMobilKeluar,
            'daftar_pengajuan' => $daftarPengajuan,
        ];
    }
}
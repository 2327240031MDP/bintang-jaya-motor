<?php

namespace App\Services;

use App\Models\Mobil;
use App\Models\Pengaturan;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class AgingStockService
{
    public function getPengaturan(): Pengaturan
    {
        return Pengaturan::firstOrCreate(
            ['id' => 1],
            [
                'batas_aging_stock_hari' => 30,
                'nomor_whatsapp' => '6281367999919',
                'jam_buka_wa' => '08:00:00',
                'jam_tutup_wa' => '17:00:00',
            ]
        );
    }

    /**
     * Mengambil seluruh unit berstatus 'siap_dipasarkan' beserta perhitungan lama hari & status Aging Stock.
     */
    public function getDaftarSiapDipasarkan(?string $keyword = null): array
    {
        $pengaturan = $this->getPengaturan();
        $batasHari = max(1, (int) $pengaturan->batas_aging_stock_hari);
        $hariIni = Carbon::now('Asia/Jakarta')->startOfDay();

        $query = Mobil::with(['merek', 'kategori', 'status', 'fotoUtama'])
            ->whereHas('status', fn ($q) => $q->where('kode', 'siap_dipasarkan'));

        if (! empty($keyword)) {
            $query->where(function ($q) use ($keyword) {
                $q->where('tipe', 'like', "%{$keyword}%")
                    ->orWhere('nopol', 'like', "%{$keyword}%")
                    ->orWhere('warna', 'like', "%{$keyword}%")
                    ->orWhereHas('merek', fn ($m) => $m->where('nama_merek', 'like', "%{$keyword}%"));
            });
        }

        $items = $query->get()->map(function (Mobil $mobil) use ($batasHari, $hariIni) {
            $tanggalAcuan = ($mobil->tanggal_siap_dipasarkan ?? $mobil->tanggal_masuk)
                ->copy()
                ->timezone('Asia/Jakarta')
                ->startOfDay();

            $lamaHari = (int) max(0, $tanggalAcuan->diffInDays($hariIni));
            $melewatiBatas = $lamaHari > $batasHari;
            $mendekatiBatas = ! $melewatiBatas && $lamaHari >= (int) ceil($batasHari * 0.8);

            $mobil->aging_tanggal_acuan = $tanggalAcuan;
            $mobil->aging_lama_hari = $lamaHari;
            $mobil->aging_melewati_batas = $melewatiBatas;
            $mobil->aging_mendekati_batas = $mendekatiBatas;
            $mobil->aging_selisih_hari = $melewatiBatas
                ? ($lamaHari - $batasHari)
                : ($batasHari - $lamaHari);

            return $mobil;
        })->sortByDesc('aging_lama_hari')->values();

        return [
            'pengaturan' => $pengaturan,
            'batas_hari' => $batasHari,
            'semua' => $items,
            'aging' => $items->where('aging_melewati_batas', true)->values(),
            'mendekati' => $items->where('aging_mendekati_batas', true)->values(),
            'aman' => $items->filter(fn ($m) => ! $m->aging_melewati_batas && ! $m->aging_mendekati_batas)->values(),
        ];
    }

    public function getRingkasanDashboard(): array
    {
        $data = $this->getDaftarSiapDipasarkan();

        return [
            'batas_hari' => $data['batas_hari'],
            'total_aging' => $data['aging']->count(),
            'total_mendekati' => $data['mendekati']->count(),
            'daftar_aging' => $data['aging']->take(5),
        ];
    }
}
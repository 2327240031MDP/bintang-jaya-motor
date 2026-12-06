<?php

namespace App\Http\Controllers;

use App\Models\Mobil;
use App\Models\PengajuanPemasaran;
use App\Services\AgingStockService;

class DashboardController extends Controller
{
    public function __construct(private AgingStockService $agingStockService)
    {
    }

    public function index()
    {
        $jumlahPerStatus = [
            'baru_masuk' => Mobil::whereHas('status', fn ($q) => $q->where('kode', 'baru_masuk'))->count(),
            'dalam_servis' => Mobil::whereHas('status', fn ($q) => $q->where('kode', 'dalam_servis'))->count(),
            'siap_dipasarkan' => Mobil::whereHas('status', fn ($q) => $q->where('kode', 'siap_dipasarkan'))->count(),
            'terjual' => Mobil::whereHas('status', fn ($q) => $q->where('kode', 'terjual'))->count(),
        ];

        $pengajuanBaru = PengajuanPemasaran::where('status', 'baru')->count();
        $agingRingkasan = $this->agingStockService->getRingkasanDashboard();

        return view('admin.dashboard', compact('jumlahPerStatus', 'pengajuanBaru', 'agingRingkasan'));
    }
}
<?php

namespace App\Http\Controllers;

use App\Services\AgingStockService;
use Illuminate\Http\Request;

class AgingStockController extends Controller
{
    public function __construct(private AgingStockService $agingStockService)
    {
    }

    public function index(Request $request)
    {
        $filter = $request->input('filter', 'semua');
        $keyword = $request->input('q');

        $hasil = $this->agingStockService->getDaftarSiapDipasarkan($keyword);

        $daftarMobil = match ($filter) {
            'aging' => $hasil['aging'],
            'mendekati' => $hasil['mendekati'],
            'aman' => $hasil['aman'],
            default => $hasil['semua'],
        };

        return view('admin.aging_stock.index', [
            'daftarMobil' => $daftarMobil,
            'batasHari' => $hasil['batas_hari'],
            'totalSiap' => $hasil['semua']->count(),
            'totalAging' => $hasil['aging']->count(),
            'totalMendekati' => $hasil['mendekati']->count(),
            'totalAman' => $hasil['aman']->count(),
            'filter' => $filter,
        ]);
    }
}
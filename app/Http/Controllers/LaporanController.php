<?php

namespace App\Http\Controllers;

use App\Services\LaporanService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function __construct(private LaporanService $laporanService)
    {
    }

    public function index(Request $request)
    {
        $defaultMulai = Carbon::now('Asia/Jakarta')->startOfMonth()->toDateString();
        $defaultSelesai = Carbon::now('Asia/Jakarta')->toDateString();

        $validated = $request->validate([
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
        ], [
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.',
        ]);

        $tanggalMulai = Carbon::parse($validated['tanggal_mulai'] ?? $defaultMulai, 'Asia/Jakarta');
        $tanggalSelesai = Carbon::parse($validated['tanggal_selesai'] ?? $defaultSelesai, 'Asia/Jakarta');

        $laporan = $this->laporanService->getLaporanOperasional($tanggalMulai, $tanggalSelesai);

        return view('admin.laporan.index', compact('laporan'));
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Pengaturan;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;

class PengaturanController extends Controller
{
    public function __construct(private WhatsAppService $whatsAppService)
    {
    }

    public function edit()
    {
        $pengaturan = Pengaturan::firstOrCreate(
            ['id' => 1],
            [
                'batas_aging_stock_hari' => 30,
                'nomor_whatsapp' => '6281367999919',
                'jam_buka_wa' => '08:00:00',
                'jam_tutup_wa' => '17:00:00',
            ]
        );

        $infoJamLayanan = $this->whatsAppService->cekJamLayanan();

        return view('admin.pengaturan.edit', compact('pengaturan', 'infoJamLayanan'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'batas_aging_stock_hari' => ['required', 'integer', 'min:1', 'max:3650'],
            'nomor_whatsapp' => ['required', 'string', 'min:9', 'max:25', 'regex:/^[0-9+\-\s]+$/'],
            'jam_buka_wa' => ['required', 'date_format:H:i'],
            'jam_tutup_wa' => ['required', 'date_format:H:i', 'after:jam_buka_wa'],
        ], [
            'batas_aging_stock_hari.required' => 'Batas hari Aging Stock wajib diisi.',
            'batas_aging_stock_hari.min' => 'Batas hari Aging Stock minimal 1 hari.',
            'nomor_whatsapp.required' => 'Nomor WhatsApp tujuan wajib diisi.',
            'nomor_whatsapp.regex' => 'Nomor WhatsApp hanya boleh berisi angka, tanda +, -, atau spasi.',
            'jam_buka_wa.date_format' => 'Format jam buka harus HH:MM (contoh: 08:00).',
            'jam_tutup_wa.date_format' => 'Format jam tutup harus HH:MM (contoh: 17:00).',
            'jam_tutup_wa.after' => 'Jam tutup layanan harus lebih akhir daripada jam buka.',
        ]);

        $nomorBersih = $this->whatsAppService->formatNomor($validated['nomor_whatsapp']);

        if (strlen($nomorBersih) < 10) {
            return back()
                ->withErrors(['nomor_whatsapp' => 'Nomor WhatsApp terlalu pendek. Pastikan memasukkan nomor aktif yang valid.'])
                ->withInput();
        }

        $pengaturan = Pengaturan::firstOrCreate(
            ['id' => 1],
            [
                'batas_aging_stock_hari' => 30,
                'nomor_whatsapp' => '6281367999919',
                'jam_buka_wa' => '08:00:00',
                'jam_tutup_wa' => '17:00:00',
            ]
        );

        $pengaturan->update([
            'batas_aging_stock_hari' => (int) $validated['batas_aging_stock_hari'],
            'nomor_whatsapp' => $nomorBersih,
            'jam_buka_wa' => $validated['jam_buka_wa'] . ':00',
            'jam_tutup_wa' => $validated['jam_tutup_wa'] . ':00',
        ]);

        return redirect()->route('pengaturan.edit')
            ->with('success', 'Pengaturan sistem berhasil diperbarui. Parameter Aging Stock dan WhatsApp langsung aktif.');
    }
}
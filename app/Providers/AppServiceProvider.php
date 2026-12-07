<?php

namespace App\Providers;

use App\Services\WhatsAppService;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('layouts.public', function ($view) {
            try {
                /** @var WhatsAppService $whatsAppService */
                $whatsAppService = app(WhatsAppService::class);
                $pengaturan = $whatsAppService->getPengaturan();
                $infoJamLayanan = $whatsAppService->cekJamLayanan();

                $angkaWa = preg_replace('/[^0-9]/', '', (string) $pengaturan->nomor_whatsapp);
                $nomorLokal = str_starts_with($angkaWa, '62') ? '0' . substr($angkaWa, 2) : $angkaWa;
                $nomorWaTampil = strlen($nomorLokal) >= 10
                    ? substr($nomorLokal, 0, 4) . '-' . substr($nomorLokal, 4, 4) . '-' . substr($nomorLokal, 8)
                    : $nomorLokal;

                $footerInfo = [
                    'jam_buka' => $infoJamLayanan['jam_buka'],
                    'jam_tutup' => $infoJamLayanan['jam_tutup'],
                    'dalam_jam_layanan' => $infoJamLayanan['dalam_jam_layanan'],
                    'nomor_wa_tampil' => $nomorWaTampil,
                    'wa_umum_url' => $whatsAppService->buatTautan(
                        'Halo Showroom Bintang Jaya Motor Palembang, saya ingin bertanya mengenai ketersediaan unit mobil bekas.'
                    ),
                ];
            } catch (\Throwable $e) {
                $footerInfo = [
                    'jam_buka' => '08:00',
                    'jam_tutup' => '17:00',
                    'dalam_jam_layanan' => true,
                    'nomor_wa_tampil' => '0813-6799-9919',
                    'wa_umum_url' => null,
                ];
            }

            $view->with('footerInfo', $footerInfo);
        });
    }
}
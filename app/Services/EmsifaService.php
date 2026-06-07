<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class EmsifaService
{
    private const BASE_URL = 'https://www.emsifa.com/api-wilayah-indonesia/api';

    private const FALLBACK_PROVINCES = [
        ['id' => '11', 'name' => 'ACEH'],
        ['id' => '12', 'name' => 'SUMATERA UTARA'],
        ['id' => '13', 'name' => 'SUMATERA BARAT'],
        ['id' => '14', 'name' => 'RIAU'],
        ['id' => '15', 'name' => 'JAMBI'],
        ['id' => '16', 'name' => 'SUMATERA SELATAN'],
        ['id' => '17', 'name' => 'BENGKULU'],
        ['id' => '18', 'name' => 'LAMPUNG'],
        ['id' => '19', 'name' => 'KEPULAUAN BANGKA BELITUNG'],
        ['id' => '21', 'name' => 'KEPULAUAN RIAU'],
        ['id' => '31', 'name' => 'DKI JAKARTA'],
        ['id' => '32', 'name' => 'JAWA BARAT'],
        ['id' => '33', 'name' => 'JAWA TENGAH'],
        ['id' => '34', 'name' => 'DI YOGYAKARTA'],
        ['id' => '35', 'name' => 'JAWA TIMUR'],
        ['id' => '36', 'name' => 'BANTEN'],
        ['id' => '51', 'name' => 'BALI'],
        ['id' => '52', 'name' => 'NUSA TENGGARA BARAT'],
        ['id' => '53', 'name' => 'NUSA TENGGARA TIMUR'],
        ['id' => '61', 'name' => 'KALIMANTAN BARAT'],
        ['id' => '62', 'name' => 'KALIMANTAN TENGAH'],
        ['id' => '63', 'name' => 'KALIMANTAN SELATAN'],
        ['id' => '64', 'name' => 'KALIMANTAN TIMUR'],
        ['id' => '65', 'name' => 'KALIMANTAN UTARA'],
        ['id' => '71', 'name' => 'SULAWESI UTARA'],
        ['id' => '72', 'name' => 'SULAWESI TENGAH'],
        ['id' => '73', 'name' => 'SULAWESI SELATAN'],
        ['id' => '74', 'name' => 'SULAWESI TENGGARA'],
        ['id' => '75', 'name' => 'GORONTALO'],
        ['id' => '76', 'name' => 'SULAWESI BARAT'],
        ['id' => '81', 'name' => 'MALUKU'],
        ['id' => '82', 'name' => 'MALUKU UTARA'],
        ['id' => '91', 'name' => 'PAPUA BARAT'],
        ['id' => '94', 'name' => 'PAPUA'],
    ];

    private const FALLBACK_CITIES = [
        ['id' => '3101', 'province_id' => '31', 'name' => 'KAB. KEPULAUAN SERIBU'],
        ['id' => '3171', 'province_id' => '31', 'name' => 'KOTA JAKARTA PUSAT'],
        ['id' => '3172', 'province_id' => '31', 'name' => 'KOTA JAKARTA UTARA'],
        ['id' => '3173', 'province_id' => '31', 'name' => 'KOTA JAKARTA BARAT'],
        ['id' => '3174', 'province_id' => '31', 'name' => 'KOTA JAKARTA SELATAN'],
        ['id' => '3175', 'province_id' => '31', 'name' => 'KOTA JAKARTA TIMUR'],
    ];

    private const FALLBACK_DISTRICTS = [
        ['id' => '3171010', 'regency_id' => '3171', 'name' => 'GAMBIR'],
        ['id' => '3171020', 'regency_id' => '3171', 'name' => 'SAWAH BESAR'],
        ['id' => '3171030', 'regency_id' => '3171', 'name' => 'KEMAYORAN'],
        ['id' => '3171040', 'regency_id' => '3171', 'name' => 'SENEN'],
        ['id' => '3171050', 'regency_id' => '3171', 'name' => 'CEMPAKA PUTIH'],
        ['id' => '3171060', 'regency_id' => '3171', 'name' => 'MENTENG'],
        ['id' => '3171070', 'regency_id' => '3171', 'name' => 'TANAH ABANG'],
        ['id' => '3171080', 'regency_id' => '3171', 'name' => 'JOHAR BARU'],
    ];

    /**
     * @return array<int, array<string, string>>
     */
    public function provinces(): array
    {
        if ($this->isDemoMode()) {
            return self::FALLBACK_PROVINCES;
        }

        return Cache::remember('emsifa:provinces', now()->addHours(24), function () {
            try {
                $response = Http::withoutVerifying()
                    ->timeout(10)
                    ->get(self::BASE_URL . '/provinces.json');

                if ($response->ok() && is_array($response->json())) {
                    return $response->json();
                }
            } catch (Throwable) {
                // fall through to fallback
            }

            return self::FALLBACK_PROVINCES;
        });
    }

    /**
     * @return array<int, array<string, string>>
     */
    public function cities(string $provinceId): array
    {
        if ($this->isDemoMode()) {
            return array_values(array_filter(
                self::FALLBACK_CITIES,
                fn ($c) => $c['province_id'] === $provinceId
            )) ?: self::FALLBACK_CITIES;
        }

        return Cache::remember("emsifa:cities:{$provinceId}", now()->addHours(24), function () use ($provinceId) {
            try {
                $response = Http::withoutVerifying()
                    ->timeout(10)
                    ->get(self::BASE_URL . "/regencies/{$provinceId}.json");

                if ($response->ok() && is_array($response->json())) {
                    return $response->json();
                }
            } catch (Throwable) {
                // fall through to fallback
            }

            return self::FALLBACK_CITIES;
        });
    }

    /**
     * @return array<int, array<string, string>>
     */
    public function districts(string $cityId): array
    {
        if ($this->isDemoMode()) {
            return array_values(array_filter(
                self::FALLBACK_DISTRICTS,
                fn ($d) => $d['regency_id'] === $cityId
            )) ?: self::FALLBACK_DISTRICTS;
        }

        return Cache::remember("emsifa:districts:{$cityId}", now()->addHours(24), function () use ($cityId) {
            try {
                $response = Http::withoutVerifying()
                    ->timeout(10)
                    ->get(self::BASE_URL . "/districts/{$cityId}.json");

                if ($response->ok() && is_array($response->json())) {
                    return $response->json();
                }
            } catch (Throwable) {
                // fall through to fallback
            }

            return self::FALLBACK_DISTRICTS;
        });
    }

    private function isDemoMode(): bool
    {
        return (bool) env('DEMO_MOCK_EXTERNAL_API', false);
    }
}

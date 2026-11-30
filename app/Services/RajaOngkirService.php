<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class RajaOngkirService
{
    protected string $apiKey;

    protected string $package;

    protected string $baseUrl;

    protected string $originCityId;

    protected string $originType;

    /** @var array<string> */
    protected array $couriers;

    protected int $defaultWeight;

    protected int $cacheTtl;

    protected mixed $curlVerify;

    public function __construct()
    {
        $this->apiKey = (string) config('services.rajaongkir.api_key', '');
        $this->package = (string) config('services.rajaongkir.package', 'starter');
        $this->baseUrl = (string) config('services.rajaongkir.base_url', 'https://api.rajaongkir.com/starter/');
        $this->originCityId = (string) config('services.rajaongkir.origin', '256'); // 256 = Kota Malang
        $this->originType = (string) config('services.rajaongkir.origin_type', 'city');
        $this->couriers = (array) config('services.rajaongkir.couriers', ['jne', 'pos', 'tiki']);
        $this->defaultWeight = (int) config('services.rajaongkir.default_weight', 1000);
        $this->cacheTtl = (int) config('services.rajaongkir.cache_ttl', 604800); // 7 days
        $this->curlVerify = config('services.rajaongkir.curl_verify', true);
    }

    /**
     * Memeriksa apakah API Key RajaOngkir telah dikonfigurasi.
     */
    public function isConfigured(): bool
    {
        return ! empty($this->apiKey);
    }

    /**
     * Mendapatkan base URL lengkap dengan endpoint yang mendukung Komerce maupun Classic RajaOngkir.
     */
    protected function endpoint(string $path): string
    {
        if (str_contains($this->baseUrl, 'komerce.id') && $path === 'cost') {
            $path = 'calculate/domestic-cost';
        }

        return rtrim($this->baseUrl, '/').'/'.ltrim($path, '/');
    }

    /**
     * Mengambil daftar seluruh provinsi di Indonesia.
     * Menggunakan cache untuk menghemat kuota hit RajaOngkir.
     *
     * @return array<int, array{province_id: string, province: string}>
     */
    public function getProvinces(): array
    {
        if (! $this->isConfigured()) {
            return $this->getFallbackProvinces();
        }

        return Cache::remember('rajaongkir_provinces', $this->cacheTtl, function () {
            try {
                $response = Http::withHeaders(['key' => $this->apiKey])
                    ->connectTimeout(3)
                    ->timeout(8)
                    ->withOptions(['verify' => $this->curlVerify])
                    ->get($this->endpoint('province'));

                if ($response->successful()) {
                    $results = $response->json('rajaongkir.results');
                    if (is_array($results) && ! empty($results)) {
                        return $results;
                    }
                }

                Log::warning('RajaOngkir getProvinces failed or empty: '.$response->body());
            } catch (Throwable $e) {
                Log::warning('RajaOngkir getProvinces exception: '.$e->getMessage());
            }

            return $this->getFallbackProvinces();
        });
    }

    /**
     * Mengambil daftar kota/kabupaten, opsional difilter berdasarkan ID provinsi.
     *
     * @return array<int, array{city_id: string, province_id: string, province: string, type: string, city_name: string, postal_code: string}>
     */
    public function getCities(?int $provinceId = null): array
    {
        if (! $this->isConfigured()) {
            return $this->getFallbackCities($provinceId);
        }

        $cacheKey = 'rajaongkir_cities_'.($provinceId ?? 'all');

        return Cache::remember($cacheKey, $this->cacheTtl, function () use ($provinceId) {
            try {
                $params = [];
                if ($provinceId) {
                    $params['province'] = $provinceId;
                }

                $response = Http::withHeaders(['key' => $this->apiKey])
                    ->connectTimeout(3)
                    ->timeout(8)
                    ->withOptions(['verify' => $this->curlVerify])
                    ->get($this->endpoint('city'), $params);

                if ($response->successful()) {
                    $results = $response->json('rajaongkir.results');
                    if (is_array($results) && ! empty($results)) {
                        return $results;
                    }
                }

                Log::warning('RajaOngkir getCities failed or empty: '.$response->body());
            } catch (Throwable $e) {
                Log::warning('RajaOngkir getCities exception: '.$e->getMessage());
            }

            return $this->getFallbackCities($provinceId);
        });
    }

    /**
     * Menghitung ongkir dari kota asal toko (Malang) ke kota tujuan pelanggan.
     *
     * @param  array<string>|null  $couriers
     * @return array{origin: string, destination: string, weight: int, is_live: bool, services: array<int, mixed>}
     */
    public function calculateCost(int|string $destinationCityId, int $weight = 1000, ?array $couriers = null): array
    {
        $weight = max(1, $weight);
        $couriers = $couriers ?: $this->couriers;
        $destinationIdStr = (string) $destinationCityId;

        $services = [];

        // 1. Opsi Kurir Khusus Malang Raya (Gratis Ongkir)
        // City ID 256 = Kota Malang, 255 = Kab. Malang, 254 = Kota Batu
        $isMalangRaya = in_array($destinationIdStr, ['256', '255', '254'], true)
            || stripos($destinationIdStr, 'malang') !== false
            || stripos($destinationIdStr, 'batu') !== false;

        if ($isMalangRaya) {
            $services[] = [
                'code' => 'instan_malang',
                'courier' => 'YMW Express',
                'service' => 'Lokal Malang Raya',
                'name' => 'Kurir Lokal YMW (Wilayah Malang Raya)',
                'description' => 'Estimasi 1 hari kerja • Gratis ongkir khusus area Malang & Batu',
                'cost' => 0,
                'formatted_cost' => 'GRATIS',
                'etd' => '1 hari',
                'is_free' => true,
            ];
        }

        $isLiveSuccess = false;

        // 2. Hitung Ongkir melalui API RajaOngkir jika API key tersedia
        if ($this->isConfigured()) {
            $isKomerce = str_contains($this->baseUrl, 'komerce.id');

            // Untuk Komerce, bisa query semua kurir sekaligus dalam 1 request cepat (misal: jne:jnt:sicepat:pos:tiki)
            $courierGroups = $isKomerce
                ? [implode(':', array_map('strtolower', $couriers))]
                : $couriers;

            foreach ($courierGroups as $courierCode) {
                $courierCode = strtolower(trim($courierCode));
                if (empty($courierCode)) {
                    continue;
                }

                $cacheKey = "rajaongkir_cost_{$this->originCityId}_{$destinationIdStr}_{$weight}_{$courierCode}";

                $courierCosts = Cache::remember($cacheKey, 3600, function () use ($destinationIdStr, $weight, $courierCode) {
                    try {
                        $response = Http::asForm()
                            ->withHeaders(['key' => $this->apiKey])
                            ->connectTimeout(3)
                            ->timeout(10)
                            ->withOptions(['verify' => $this->curlVerify])
                            ->post($this->endpoint('cost'), [
                                'origin' => $this->originCityId,
                                'destination' => $destinationIdStr,
                                'weight' => $weight,
                                'courier' => $courierCode,
                            ]);

                        if ($response->successful()) {
                            $results = $response->json('rajaongkir.results') ?? $response->json('data');
                            if (is_array($results) && ! empty($results)) {
                                return $results;
                            }
                        }

                        // Jika endpoint default gagal dan base URL adalah api.rajaongkir.com, coba via gateway Komerce
                        if (! str_contains($this->baseUrl, 'komerce.id')) {
                            $komerceUrl = 'https://rajaongkir.komerce.id/api/v1/calculate/domestic-cost';
                            $komerceRes = Http::asForm()
                                ->withHeaders(['key' => $this->apiKey])
                                ->connectTimeout(3)
                                ->timeout(8)
                                ->withOptions(['verify' => $this->curlVerify])
                                ->post($komerceUrl, [
                                    'origin' => $this->originCityId,
                                    'destination' => $destinationIdStr,
                                    'weight' => $weight,
                                    'courier' => $courierCode,
                                ]);

                            if ($komerceRes->successful()) {
                                $komerceResults = $komerceRes->json('data') ?? $komerceRes->json('rajaongkir.results');
                                if (is_array($komerceResults) && ! empty($komerceResults)) {
                                    return $komerceResults;
                                }
                            }
                        }

                        Log::warning("RajaOngkir cost calculation for {$courierCode} failed: ".$response->body());
                    } catch (Throwable $e) {
                        Log::warning("RajaOngkir cost calculation for {$courierCode} exception: ".$e->getMessage());
                    }

                    return null;
                });

                if (! empty($courierCosts)) {
                    $isLiveSuccess = true;
                    foreach ($courierCosts as $courierResult) {
                        // 1. Format Flat Komerce (data langsung berisi array layanan kurir)
                        if (isset($courierResult['cost']) || isset($courierResult['service'])) {
                            $courierCodeResolved = strtolower($courierResult['code'] ?? 'kurir');
                            $courierName = $courierResult['name'] ?? strtoupper($courierCodeResolved);
                            $serviceName = $courierResult['service'] ?? 'REG';
                            $description = $courierResult['description'] ?? "Layanan {$serviceName}";
                            $costValue = (int) ($courierResult['cost'] ?? 0);
                            $etdRaw = (string) ($courierResult['etd'] ?? '');
                            $etdFormatted = $this->formatEtd($etdRaw);

                            $services[] = [
                                'code' => strtolower($courierCodeResolved.'_'.$serviceName),
                                'courier' => strtoupper($courierCodeResolved),
                                'service' => $serviceName,
                                'name' => "{$courierName} ({$serviceName})",
                                'description' => "Estimasi {$etdFormatted} • {$description}",
                                'cost' => $costValue,
                                'formatted_cost' => 'Rp '.number_format($costValue, 0, ',', '.'),
                                'etd' => $etdFormatted,
                                'is_free' => $costValue === 0,
                            ];

                            continue;
                        }

                        // 2. Format Nested Classic RajaOngkir
                        $courierCodeResolved = strtolower($courierResult['code'] ?? $courierCode);
                        $courierName = $courierResult['name'] ?? strtoupper($courierCodeResolved);
                        $costs = $courierResult['costs'] ?? [];

                        foreach ($costs as $costItem) {
                            $serviceName = $costItem['service'] ?? 'REG';
                            $description = $costItem['description'] ?? "Layanan {$serviceName}";

                            // Dukung format angka langsung (Komerce) maupun array (Classic RajaOngkir)
                            if (isset($costItem['cost']) && is_numeric($costItem['cost'])) {
                                $costValue = (int) $costItem['cost'];
                                $etdRaw = (string) ($costItem['etd'] ?? '');
                            } else {
                                $priceData = $costItem['cost'][0] ?? [];
                                $costValue = (int) ($priceData['value'] ?? 0);
                                $etdRaw = (string) ($priceData['etd'] ?? '');
                            }

                            $etdFormatted = $this->formatEtd($etdRaw);

                            $services[] = [
                                'code' => strtolower($courierCodeResolved.'_'.$serviceName),
                                'courier' => strtoupper($courierCodeResolved),
                                'service' => $serviceName,
                                'name' => "{$courierName} ({$serviceName})",
                                'description' => "Estimasi {$etdFormatted} • {$description}",
                                'cost' => $costValue,
                                'formatted_cost' => 'Rp '.number_format($costValue, 0, ',', '.'),
                                'etd' => $etdFormatted,
                                'is_free' => $costValue === 0,
                            ];
                        }
                    }
                }
            }
        }

        // 3. Fallback jika API belum dikonfigurasi atau sedang limit/gagal
        if (! $isLiveSuccess) {
            $fallbackServices = $this->getFallbackShippingRates($destinationIdStr, $weight, $isMalangRaya);
            $services = array_merge($services, $fallbackServices);
        }

        return [
            'origin' => $this->originCityId,
            'destination' => $destinationIdStr,
            'weight' => $weight,
            'is_live' => $isLiveSuccess,
            'services' => $services,
        ];
    }

    /**
     * Memformat estimasi waktu pengiriman (ETD).
     */
    protected function formatEtd(string $etd): string
    {
        $trimmed = trim(str_ireplace(['HARI', 'DAYS', 'DAY'], '', $etd));
        if (empty($trimmed)) {
            return '2-3 hari kerja';
        }

        return $trimmed.' hari kerja';
    }

    /**
     * Data fallback tarif estimasi jika API RajaOngkir offline atau belum diberi API key.
     *
     * @return array<int, array<string, mixed>>
     */
    protected function getFallbackShippingRates(string $destinationId, int $weight, bool $isMalangRaya): array
    {
        // Hitung pengali berat (misal: 1kg = 1, 2kg = 2)
        $weightMultiplier = max(1, (int) ceil($weight / 1000));

        // Tentukan tarif dasar berdasarkan kedekatan lokasi
        // Jawa Timur luar Malang: ~Rp 11.000 - 14.000
        // Jabodetabek / Jawa Barat / Jawa Tengah: ~Rp 15.000 - 19.000
        // Luar Jawa: ~Rp 25.000 - 35.000
        $isJatim = in_array($destinationId, ['444', '419', '338', '178', '66', '246', '368', '289', '133'], true)
            || stripos($destinationId, 'surabaya') !== false
            || stripos($destinationId, 'sidoarjo') !== false;

        $baseRates = [
            'jne' => $isMalangRaya ? 8000 : ($isJatim ? 12000 : 18000),
            'jnt' => $isMalangRaya ? 8000 : ($isJatim ? 11000 : 15000),
            'sicepat' => $isMalangRaya ? 9000 : ($isJatim ? 12000 : 16000),
            'pos' => $isMalangRaya ? 7000 : ($isJatim ? 10000 : 14000),
            'tiki' => $isMalangRaya ? 9000 : ($isJatim ? 13000 : 17000),
        ];

        return [
            [
                'code' => 'jnt_express',
                'courier' => 'J&T',
                'service' => 'EZ / Reguler',
                'name' => 'J&T Express (Reguler)',
                'description' => 'Estimasi 2-3 hari kerja • Pengiriman nasional cepat',
                'cost' => $baseRates['jnt'] * $weightMultiplier,
                'formatted_cost' => 'Rp '.number_format($baseRates['jnt'] * $weightMultiplier, 0, ',', '.'),
                'etd' => '2-3 hari kerja',
                'is_free' => false,
            ],
            [
                'code' => 'sicepat_reg',
                'courier' => 'SICEPAT',
                'service' => 'REG',
                'name' => 'SiCepat REG',
                'description' => 'Estimasi 2-3 hari kerja • Jangkauan seluruh Indonesia',
                'cost' => $baseRates['sicepat'] * $weightMultiplier,
                'formatted_cost' => 'Rp '.number_format($baseRates['sicepat'] * $weightMultiplier, 0, ',', '.'),
                'etd' => '2-3 hari kerja',
                'is_free' => false,
            ],
            [
                'code' => 'jne_reg',
                'courier' => 'JNE',
                'service' => 'REG',
                'name' => 'JNE Reguler',
                'description' => 'Estimasi 2-4 hari kerja • Termasuk asuransi pengiriman',
                'cost' => $baseRates['jne'] * $weightMultiplier,
                'formatted_cost' => 'Rp '.number_format($baseRates['jne'] * $weightMultiplier, 0, ',', '.'),
                'etd' => '2-4 hari kerja',
                'is_free' => false,
            ],
            [
                'code' => 'pos_kilat',
                'courier' => 'POS',
                'service' => 'Pos Reguler',
                'name' => 'POS Indonesia (Pos Reguler)',
                'description' => 'Estimasi 2-4 hari kerja • Layanan pos nasional terpercaya',
                'cost' => $baseRates['pos'] * $weightMultiplier,
                'formatted_cost' => 'Rp '.number_format($baseRates['pos'] * $weightMultiplier, 0, ',', '.'),
                'etd' => '2-4 hari kerja',
                'is_free' => false,
            ],
        ];
    }

    /**
     * Daftar provinsi bawaan jika offline atau API key belum disetel.
     *
     * @return array<int, array{province_id: string, province: string}>
     */
    protected function getFallbackProvinces(): array
    {
        return [
            ['province_id' => '11', 'province' => 'Jawa Timur'],
            ['province_id' => '9', 'province' => 'Jawa Barat'],
            ['province_id' => '10', 'province' => 'Jawa Tengah'],
            ['province_id' => '6', 'province' => 'DKI Jakarta'],
            ['province_id' => '5', 'province' => 'DI Yogyakarta'],
            ['province_id' => '3', 'province' => 'Banten'],
            ['province_id' => '1', 'province' => 'Bali'],
            ['province_id' => '2', 'province' => 'Bangka Belitung'],
            ['province_id' => '4', 'province' => 'Bengkulu'],
            ['province_id' => '7', 'province' => 'Gorontalo'],
            ['province_id' => '8', 'province' => 'Jambi'],
            ['province_id' => '12', 'province' => 'Kalimantan Barat'],
            ['province_id' => '13', 'province' => 'Kalimantan Selatan'],
            ['province_id' => '14', 'province' => 'Kalimantan Tengah'],
            ['province_id' => '15', 'province' => 'Kalimantan Timur'],
            ['province_id' => '16', 'province' => 'Kalimantan Utara'],
            ['province_id' => '17', 'province' => 'Kepulauan Riau'],
            ['province_id' => '18', 'province' => 'Lampung'],
            ['province_id' => '19', 'province' => 'Maluku'],
            ['province_id' => '20', 'province' => 'Maluku Utara'],
            ['province_id' => '21', 'province' => 'Nusa Tenggara Barat'],
            ['province_id' => '22', 'province' => 'Nusa Tenggara Timur'],
            ['province_id' => '23', 'province' => 'Papua'],
            ['province_id' => '24', 'province' => 'Papua Barat'],
            ['province_id' => '25', 'province' => 'Riau'],
            ['province_id' => '26', 'province' => 'Sulawesi Barat'],
            ['province_id' => '27', 'province' => 'Sulawesi Selatan'],
            ['province_id' => '28', 'province' => 'Sulawesi Tengah'],
            ['province_id' => '29', 'province' => 'Sulawesi Tenggara'],
            ['province_id' => '30', 'province' => 'Sulawesi Utara'],
            ['province_id' => '31', 'province' => 'Sumatera Barat'],
            ['province_id' => '32', 'province' => 'Sumatera Selatan'],
            ['province_id' => '33', 'province' => 'Sumatera Utara'],
            ['province_id' => '34', 'province' => 'Aceh'],
        ];
    }

    /**
     * Daftar kota/kabupaten populer bawaan dengan ID resmi RajaOngkir.
     *
     * @return array<int, array{city_id: string, province_id: string, province: string, type: string, city_name: string, postal_code: string}>
     */
    protected function getFallbackCities(?int $provinceId = null): array
    {
        $allCities = [
            // Jawa Timur (ID 11)
            ['city_id' => '256', 'province_id' => '11', 'province' => 'Jawa Timur', 'type' => 'Kota', 'city_name' => 'Malang', 'postal_code' => '65112'],
            ['city_id' => '255', 'province_id' => '11', 'province' => 'Jawa Timur', 'type' => 'Kabupaten', 'city_name' => 'Malang', 'postal_code' => '65163'],
            ['city_id' => '254', 'province_id' => '11', 'province' => 'Jawa Timur', 'type' => 'Kota', 'city_name' => 'Batu', 'postal_code' => '65311'],
            ['city_id' => '444', 'province_id' => '11', 'province' => 'Jawa Timur', 'type' => 'Kota', 'city_name' => 'Surabaya', 'postal_code' => '60119'],
            ['city_id' => '419', 'province_id' => '11', 'province' => 'Jawa Timur', 'type' => 'Kabupaten', 'city_name' => 'Sidoarjo', 'postal_code' => '61219'],
            ['city_id' => '133', 'province_id' => '11', 'province' => 'Jawa Timur', 'type' => 'Kabupaten', 'city_name' => 'Gresik', 'postal_code' => '61115'],
            ['city_id' => '338', 'province_id' => '11', 'province' => 'Jawa Timur', 'type' => 'Kota', 'city_name' => 'Pasuruan', 'postal_code' => '67118'],
            ['city_id' => '178', 'province_id' => '11', 'province' => 'Jawa Timur', 'type' => 'Kota', 'city_name' => 'Kediri', 'postal_code' => '64125'],
            ['city_id' => '66', 'province_id' => '11', 'province' => 'Jawa Timur', 'type' => 'Kota', 'city_name' => 'Blitar', 'postal_code' => '66113'],
            ['city_id' => '246', 'province_id' => '11', 'province' => 'Jawa Timur', 'type' => 'Kota', 'city_name' => 'Madiun', 'postal_code' => '63122'],
            ['city_id' => '368', 'province_id' => '11', 'province' => 'Jawa Timur', 'type' => 'Kota', 'city_name' => 'Probolinggo', 'postal_code' => '67215'],
            ['city_id' => '289', 'province_id' => '11', 'province' => 'Jawa Timur', 'type' => 'Kota', 'city_name' => 'Mojokerto', 'postal_code' => '61316'],

            // DKI Jakarta (ID 6)
            ['city_id' => '152', 'province_id' => '6', 'province' => 'DKI Jakarta', 'type' => 'Kota', 'city_name' => 'Jakarta Pusat', 'postal_code' => '10540'],
            ['city_id' => '153', 'province_id' => '6', 'province' => 'DKI Jakarta', 'type' => 'Kota', 'city_name' => 'Jakarta Selatan', 'postal_code' => '12230'],
            ['city_id' => '151', 'province_id' => '6', 'province' => 'DKI Jakarta', 'type' => 'Kota', 'city_name' => 'Jakarta Barat', 'postal_code' => '11220'],
            ['city_id' => '154', 'province_id' => '6', 'province' => 'DKI Jakarta', 'type' => 'Kota', 'city_name' => 'Jakarta Timur', 'postal_code' => '13330'],
            ['city_id' => '155', 'province_id' => '6', 'province' => 'DKI Jakarta', 'type' => 'Kota', 'city_name' => 'Jakarta Utara', 'postal_code' => '14140'],

            // Jawa Barat (ID 9)
            ['city_id' => '23', 'province_id' => '9', 'province' => 'Jawa Barat', 'type' => 'Kota', 'city_name' => 'Bandung', 'postal_code' => '40115'],
            ['city_id' => '22', 'province_id' => '9', 'province' => 'Jawa Barat', 'type' => 'Kabupaten', 'city_name' => 'Bandung', 'postal_code' => '40311'],
            ['city_id' => '55', 'province_id' => '9', 'province' => 'Jawa Barat', 'type' => 'Kota', 'city_name' => 'Bekasi', 'postal_code' => '17121'],
            ['city_id' => '78', 'province_id' => '9', 'province' => 'Jawa Barat', 'type' => 'Kota', 'city_name' => 'Bogor', 'postal_code' => '16119'],
            ['city_id' => '108', 'province_id' => '9', 'province' => 'Jawa Barat', 'type' => 'Kota', 'city_name' => 'Depok', 'postal_code' => '16416'],
            ['city_id' => '109', 'province_id' => '9', 'province' => 'Jawa Barat', 'type' => 'Kota', 'city_name' => 'Cirebon', 'postal_code' => '45116'],
            ['city_id' => '104', 'province_id' => '9', 'province' => 'Jawa Barat', 'type' => 'Kota', 'city_name' => 'Cimahi', 'postal_code' => '40512'],

            // Jawa Tengah (ID 10)
            ['city_id' => '399', 'province_id' => '10', 'province' => 'Jawa Tengah', 'type' => 'Kota', 'city_name' => 'Semarang', 'postal_code' => '50135'],
            ['city_id' => '427', 'province_id' => '10', 'province' => 'Jawa Tengah', 'type' => 'Kota', 'city_name' => 'Surakarta (Solo)', 'postal_code' => '57113'],
            ['city_id' => '248', 'province_id' => '10', 'province' => 'Jawa Tengah', 'type' => 'Kota', 'city_name' => 'Magelang', 'postal_code' => '56133'],
            ['city_id' => '473', 'province_id' => '10', 'province' => 'Jawa Tengah', 'type' => 'Kota', 'city_name' => 'Tegal', 'postal_code' => '52114'],

            // DI Yogyakarta (ID 5)
            ['city_id' => '501', 'province_id' => '5', 'province' => 'DI Yogyakarta', 'type' => 'Kota', 'city_name' => 'Yogyakarta', 'postal_code' => '55111'],
            ['city_id' => '418', 'province_id' => '5', 'province' => 'DI Yogyakarta', 'type' => 'Kabupaten', 'city_name' => 'Sleman', 'postal_code' => '55513'],
            ['city_id' => '39', 'province_id' => '5', 'province' => 'DI Yogyakarta', 'type' => 'Kabupaten', 'city_name' => 'Bantul', 'postal_code' => '55711'],

            // Banten (ID 3)
            ['city_id' => '455', 'province_id' => '3', 'province' => 'Banten', 'type' => 'Kota', 'city_name' => 'Tangerang', 'postal_code' => '15111'],
            ['city_id' => '457', 'province_id' => '3', 'province' => 'Banten', 'type' => 'Kota', 'city_name' => 'Tangerang Selatan', 'postal_code' => '15411'],
            ['city_id' => '403', 'province_id' => '3', 'province' => 'Banten', 'type' => 'Kota', 'city_name' => 'Serang', 'postal_code' => '42111'],

            // Bali (ID 1)
            ['city_id' => '114', 'province_id' => '1', 'province' => 'Bali', 'type' => 'Kota', 'city_name' => 'Denpasar', 'postal_code' => '80227'],
            ['city_id' => '17', 'province_id' => '1', 'province' => 'Bali', 'type' => 'Kabupaten', 'city_name' => 'Badung', 'postal_code' => '80351'],

            // Sumatera Utara (ID 33)
            ['city_id' => '278', 'province_id' => '33', 'province' => 'Sumatera Utara', 'type' => 'Kota', 'city_name' => 'Medan', 'postal_code' => '20111'],

            // Sumatera Selatan (ID 32)
            ['city_id' => '327', 'province_id' => '32', 'province' => 'Sumatera Selatan', 'type' => 'Kota', 'city_name' => 'Palembang', 'postal_code' => '30111'],

            // Sulawesi Selatan (ID 27)
            ['city_id' => '252', 'province_id' => '27', 'province' => 'Sulawesi Selatan', 'type' => 'Kota', 'city_name' => 'Makassar', 'postal_code' => '90111'],
        ];

        if ($provinceId !== null) {
            $provinceIdStr = (string) $provinceId;

            return array_values(array_filter($allCities, fn ($item) => (string) $item['province_id'] === $provinceIdStr));
        }

        return $allCities;
    }
}

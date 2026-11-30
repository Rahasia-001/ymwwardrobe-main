<?php

namespace App\Http\Controllers;

use App\Services\RajaOngkirService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ShippingController extends Controller
{
    public function __construct(
        protected RajaOngkirService $rajaOngkirService
    ) {}

    /**
     * Dapatkan daftar seluruh provinsi (didukung cache).
     */
    public function provinces(): JsonResponse
    {
        $provinces = $this->rajaOngkirService->getProvinces();

        return response()->json([
            'success' => true,
            'is_live' => $this->rajaOngkirService->isConfigured(),
            'data' => $provinces,
        ]);
    }

    /**
     * Dapatkan daftar kota/kabupaten berdasarkan ID provinsi.
     */
    public function cities(Request $request): JsonResponse
    {
        $provinceId = $request->query('province_id');
        $cities = $this->rajaOngkirService->getCities($provinceId !== null ? (int) $provinceId : null);

        return response()->json([
            'success' => true,
            'is_live' => $this->rajaOngkirService->isConfigured(),
            'data' => $cities,
        ]);
    }

    /**
     * Hitung ongkos kirim ke kota tujuan berdasarkan berat keranjang belanja.
     */
    public function calculateCost(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'destination_city_id' => 'required',
            'weight' => 'nullable|integer|min:1',
            'couriers' => 'nullable|array',
            'couriers.*' => 'string',
        ]);

        $destinationCityId = $validated['destination_city_id'];
        $weight = (int) ($validated['weight'] ?? config('services.rajaongkir.default_weight', 1000));
        $couriers = $validated['couriers'] ?? null;

        $calculation = $this->rajaOngkirService->calculateCost($destinationCityId, $weight, $couriers);

        return response()->json([
            'success' => true,
            'is_live' => $calculation['is_live'],
            'origin' => $calculation['origin'],
            'destination' => $calculation['destination'],
            'weight' => $calculation['weight'],
            'data' => $calculation['services'],
        ]);
    }
}

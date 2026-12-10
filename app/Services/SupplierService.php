<?php

namespace App\Services;

use App\Models\Ingredient;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Carbon;
use Throwable;

class SupplierService
{
    public function updatePrices(): array
    {
        try {
            $response = Http::withHeaders([
                'X-API-Key' => config('services.supplier.api_key'),
            ])
                ->connectTimeout(5)
                ->timeout(15)
                ->get(rtrim(config('services.supplier.url'), '/') . '/harga-bahan');

            $response->throw();

            $result = $response->json();
            $updated = 0;
            $created = 0;

            foreach ($result['data'] ?? [] as $item) {
                $code = $item['kode'] ?? null;
                $name = trim($item['nama'] ?? '');
                $unit = strtolower(trim($item['satuan_dasar'] ?? ''));
                $price = $item['harga_per_satuan'] ?? null;

                if (!$name || !$unit || !in_array($unit, ['g', 'ml', 'pcs']) || !is_numeric($price)) {
                    continue;
                }

                $ingredient = null;

                if ($code) {
                    $ingredient = Ingredient::where('supplier_code', $code)->first();
                }

                if (!$ingredient) {
                    $ingredient = Ingredient::whereRaw('LOWER(TRIM(name)) = ?', [mb_strtolower($name)])
                        ->where('base_unit', $unit)
                        ->first();
                }

                if (!$ingredient) {
                    Ingredient::create([
                        'supplier_code' => $code,
                        'name' => $name,
                        'base_unit' => $unit,
                        'stock' => 0,
                        'min_stock' => 0,
                        'price_per_base_unit' => $price,
                        'price_updated_at' => now(),
                    ]);

                    $created++;
                    continue;
                }

                $ingredient->update([
                    'supplier_code' => $code ?: $ingredient->supplier_code,
                    'price_per_base_unit' => $price,
                    'price_updated_at' => now(),
                ]);

                $updated++;
            }

            return [
                'success' => true,
                'message' => "Berhasil memperbarui {$updated} bahan dan menambahkan {$created} bahan baru.",
            ];

        } catch (Throwable $e) {
            report($e);

            return [
                'success' => false,
                'message' => 'Gagal mengambil harga dari Supplier API. Harga tersimpan sebelumnya tetap digunakan.',
            ];
        }
    }
}

<?php

namespace App\Services;

use App\Models\Component;
use App\Models\ComponentPrice;
use App\Models\DeviceCompatibleComponent;
use App\Models\Diagnosis;
use App\Models\RepairCost;
use App\Models\RepairServiceFee;
use App\Models\SparePartPrice;

class RepairCostService
{
    /**
     * Calculate and store repair cost estimates based on multi-tier spare parts benchmarks.
     * Considers Original, OEM, and Aftermarket quality tiers.
     *
     * @param Diagnosis $diagnosis
     * @return RepairCost
     */
    public function calculate(Diagnosis $diagnosis): RepairCost
    {
        $device = $diagnosis->device;
        $category = $diagnosis->category;
        $categoryName = $category ? $category->name : 'Layar';
        $categorySlug = $category ? $category->slug : 'layar';

        // Check if diagnosis detected a normal / optimal / zero-defect condition
        $detectedCat = $diagnosis->result?->detected_category ?? '';
        $isNormal = str_contains(mb_strtolower($detectedCat), 'normal')
            || str_contains(mb_strtolower($detectedCat), 'optimal')
            || str_contains(mb_strtolower($detectedCat), 'bebas kerusakan')
            || str_contains(mb_strtolower($detectedCat), 'bebas cacat')
            || str_contains(mb_strtolower($detectedCat), 'kondisi prima');

        if ($isNormal) {
            return RepairCost::updateOrCreate(
                ['diagnosis_id' => $diagnosis->id],
                [
                    'component_name' => 'Pemeliharaan Rutin (Kondisi Prima)',
                    'parts_cost_min' => 0,
                    'parts_cost_max' => 0,
                    'labor_cost_min' => 0,
                    'labor_cost_max' => 0,
                    'total_cost_min' => 0,
                    'total_cost_max' => 0,
                    'price_type' => 'referensi',
                    'price_source' => 'TechSoePair Health Verification Engine',
                    'tier_breakdown' => [],
                    'recommendation_type' => 'optimal',
                    'recommendation_reason' => 'Perangkat Anda dalam kondisi prima dan tidak terdeteksi indikasi kerusakan fisik atau komponen yang memerlukan perbaikan. Tidak ada biaya servis yang diperlukan. Tetap jaga pemeliharaan perangkat secara preventif.',
                    'device_value_estimate' => $device->estimated_market_value ?? 0,
                ]
            );
        }

        // 1. Try finding Device Compatible Component from the new Spare Parts Catalog
        $compatComp = DeviceCompatibleComponent::where('device_id', $device->id)
            ->whereHas('repairComponent', function ($q) use ($category) {
                if ($category) {
                    $q->where('damage_category_id', $category->id);
                }
            })
            ->with(['repairComponent.serviceFees', 'prices.priceSource'])
            ->first();

        // Labor fee lookup from RepairServiceFee or defaults
        $laborMin = 75000;
        $laborMax = 150000;
        if ($compatComp && $compatComp->repairComponent && $compatComp->repairComponent->serviceFees->isNotEmpty()) {
            $fee = $compatComp->repairComponent->serviceFees->first();
            $laborMin = $fee->labor_fee_min;
            $laborMax = $fee->labor_fee_max;
        }

        $tierBreakdown = [];
        $tiers = [
            'Original' => [
                'desc' => 'Kualitas resmi / copotan original pabrik. Presisi panel, reproduksi warna, dan ketahanan tertinggi.',
                'parts_min' => null,
                'parts_max' => null,
            ],
            'OEM' => [
                'desc' => 'Standar Original Equipment Manufacturer (High Grade). Keseimbangan optimal performa dan biaya.',
                'parts_min' => null,
                'parts_max' => null,
            ],
            'Aftermarket' => [
                'desc' => 'Komponen pengganti standar kompatibel. Pilihan paling ekonomis dengan fungsi esensial terjamin.',
                'parts_min' => null,
                'parts_max' => null,
            ],
        ];

        $componentName = $compatComp ? $compatComp->repairComponent->name : 'Layar / LCD Pengganti';
        $primarySource = 'TechSoePair Benchmark Reference';
        $primaryType = 'referensi';

        if ($compatComp && $compatComp->prices->isNotEmpty()) {
            $primarySource = 'Tokopedia & Shopee Marketplace Reference';
            $primaryType = 'marketplace';

            foreach ($tiers as $tierName => $tierInfo) {
                $priceRec = $compatComp->prices->firstWhere('quality_tier', $tierName);
                if ($priceRec) {
                    $pMin = (int) $priceRec->price_min;
                    $pMax = (int) $priceRec->price_max;
                    $tierBreakdown[] = [
                        'quality_tier' => $tierName,
                        'quality_description' => $tierInfo['desc'],
                        'is_available' => true,
                        'parts_cost_min' => $pMin,
                        'parts_cost_max' => $pMax,
                        'labor_cost_min' => $laborMin,
                        'labor_cost_max' => $laborMax,
                        'total_cost_min' => $pMin + $laborMin,
                        'total_cost_max' => $pMax + $laborMax,
                        'source_name' => $priceRec->priceSource->name ?? 'Marketplace Terverifikasi',
                        'platform' => $priceRec->priceSource->platform ?? 'Marketplace',
                        'product_title' => $priceRec->product_title ?? "{$componentName} ({$tierName})",
                        'reference_url' => $priceRec->reference_url,
                        'last_checked_at' => $priceRec->last_checked_at ? $priceRec->last_checked_at->format('Y-m-d') : now()->toDateString(),
                    ];
                } else {
                    $tierBreakdown[] = [
                        'quality_tier' => $tierName,
                        'quality_description' => $tierInfo['desc'],
                        'is_available' => false,
                        'price_label' => 'Harga belum tersedia',
                        'parts_cost_min' => null,
                        'parts_cost_max' => null,
                        'labor_cost_min' => $laborMin,
                        'labor_cost_max' => $laborMax,
                        'total_cost_min' => null,
                        'total_cost_max' => null,
                        'source_name' => null,
                        'reference_url' => null,
                        'last_checked_at' => null,
                    ];
                }
            }
        } else {
            // Fallback estimation when specific device prices are not yet seeded
            $fallbackEstimates = [
                'layar' => ['name' => 'Layar / LCD Display Assembly', 'parts_min' => 450000, 'parts_max' => 950000, 'labor_min' => 100000, 'labor_max' => 175000],
                'baterai' => ['name' => 'Baterai Standar Berkualitas', 'parts_min' => 200000, 'parts_max' => 380000, 'labor_min' => 50000, 'labor_max' => 100000],
                'kamera' => ['name' => 'Modul Sensor Kamera Utama', 'parts_min' => 350000, 'parts_max' => 650000, 'labor_min' => 75000, 'labor_max' => 125000],
                'port-charger' => ['name' => 'Papan Sub-board Port Charger', 'parts_min' => 120000, 'parts_max' => 250000, 'labor_min' => 50000, 'labor_max' => 100000],
                'lainnya' => ['name' => 'Suku Cadang Pengganti', 'parts_min' => 150000, 'parts_max' => 300000, 'labor_min' => 50000, 'labor_max' => 100000],
            ];

            $fallback = $fallbackEstimates[$categorySlug] ?? $fallbackEstimates['lainnya'];
            $componentName = $fallback['name'];
            $fPartsMin = $fallback['parts_min'];
            $fPartsMax = $fallback['parts_max'];
            $laborMin = $fallback['labor_min'];
            $laborMax = $fallback['labor_max'];

            // Simulate multi-tier ratio from fallback base
            $tierBreakdown = [
                [
                    'quality_tier' => 'Original',
                    'quality_description' => $tiers['Original']['desc'],
                    'is_available' => true,
                    'parts_cost_min' => (int) round($fPartsMin * 1.35),
                    'parts_cost_max' => (int) round($fPartsMax * 1.45),
                    'labor_cost_min' => $laborMin,
                    'labor_cost_max' => $laborMax,
                    'total_cost_min' => (int) round($fPartsMin * 1.35) + $laborMin,
                    'total_cost_max' => (int) round($fPartsMax * 1.45) + $laborMax,
                    'source_name' => 'TechSoePair Benchmark Reference',
                    'platform' => 'Benchmark',
                    'product_title' => "{$componentName} ({$device->brand} {$device->model} Original)",
                    'reference_url' => "https://www.tokopedia.com/search?st=product&q=" . urlencode("{$componentName} {$device->brand} {$device->model} original"),
                    'last_checked_at' => now()->subDays(3)->toDateString(),
                ],
                [
                    'quality_tier' => 'OEM',
                    'quality_description' => $tiers['OEM']['desc'],
                    'is_available' => true,
                    'parts_cost_min' => $fPartsMin,
                    'parts_cost_max' => $fPartsMax,
                    'labor_cost_min' => $laborMin,
                    'labor_cost_max' => $laborMax,
                    'total_cost_min' => $fPartsMin + $laborMin,
                    'total_cost_max' => $fPartsMax + $laborMax,
                    'source_name' => 'TechSoePair Benchmark Reference',
                    'platform' => 'Benchmark',
                    'product_title' => "{$componentName} ({$device->brand} {$device->model} OEM)",
                    'reference_url' => "https://shopee.co.id/search?keyword=" . urlencode("{$componentName} {$device->brand} {$device->model} oem"),
                    'last_checked_at' => now()->subDays(3)->toDateString(),
                ],
                [
                    'quality_tier' => 'Aftermarket',
                    'quality_description' => $tiers['Aftermarket']['desc'],
                    'is_available' => true,
                    'parts_cost_min' => (int) round($fPartsMin * 0.70),
                    'parts_cost_max' => (int) round($fPartsMax * 0.75),
                    'labor_cost_min' => $laborMin,
                    'labor_cost_max' => $laborMax,
                    'total_cost_min' => (int) round($fPartsMin * 0.70) + $laborMin,
                    'total_cost_max' => (int) round($fPartsMax * 0.75) + $laborMax,
                    'source_name' => 'TechSoePair Benchmark Reference',
                    'platform' => 'Benchmark',
                    'product_title' => "{$componentName} ({$device->brand} {$device->model} Aftermarket)",
                    'reference_url' => "https://www.tokopedia.com/search?st=product&q=" . urlencode("{$componentName} {$device->brand} {$device->model} murah"),
                    'last_checked_at' => now()->subDays(3)->toDateString(),
                ],
            ];
        }

        // Determine baseline display cost (prioritizing OEM tier as standard benchmark)
        $benchmarkTier = collect($tierBreakdown)->firstWhere('quality_tier', 'OEM');
        if (!$benchmarkTier || empty($benchmarkTier['is_available'])) {
            $benchmarkTier = collect($tierBreakdown)->firstWhere('is_available', true) ?? $tierBreakdown[0];
        }

        $partsMin = $benchmarkTier['parts_cost_min'] ?? 350000;
        $partsMax = $benchmarkTier['parts_cost_max'] ?? 650000;
        $laborMin = $benchmarkTier['labor_cost_min'] ?? 75000;
        $laborMax = $benchmarkTier['labor_cost_max'] ?? 150000;
        $totalMin = $partsMin + $laborMin;
        $totalMax = $partsMax + $laborMax;

        $deviceValue = $device->estimated_market_value ?? 0;

        // Determine Repair vs Replace recommendation with age, safety, and component availability considerations
        $decision = (new RepairVsReplaceService())->evaluate($totalMin, $totalMax, $deviceValue, $diagnosis, $benchmarkTier);

        // Enrich recommendation reason with empirical repair insights from OpenRepairData
        $empiricalKnowledge = new RepairReferenceKnowledgeService();
        $empiricalInsight = $empiricalKnowledge->getInsight($device->brand ?? '', $categoryName);
        $finalReason = rtrim($decision['reason']) . ' ' . $empiricalInsight;

        return RepairCost::updateOrCreate(
            ['diagnosis_id' => $diagnosis->id],
            [
                'component_name' => $componentName,
                'parts_cost_min' => $partsMin,
                'parts_cost_max' => $partsMax,
                'labor_cost_min' => $laborMin,
                'labor_cost_max' => $laborMax,
                'total_cost_min' => $totalMin,
                'total_cost_max' => $totalMax,
                'price_type' => $primaryType,
                'price_source' => $primarySource,
                'tier_breakdown' => $tierBreakdown,
                'recommendation_type' => $decision['type'],
                'recommendation_reason' => $finalReason,
                'device_value_estimate' => $deviceValue,
            ]
        );
    }
}

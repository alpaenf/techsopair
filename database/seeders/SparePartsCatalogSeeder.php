<?php

namespace Database\Seeders;

use App\Models\DamageCategory;
use App\Models\Device;
use App\Models\DeviceCompatibleComponent;
use App\Models\PriceSource;
use App\Models\RepairComponent;
use App\Models\RepairServiceFee;
use App\Models\SparePartPrice;
use Illuminate\Database\Seeder;

class SparePartsCatalogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Price Sources
        $sources = [
            [
                'name' => 'Tokopedia Official & Power Merchant',
                'slug' => 'tokopedia',
                'platform' => 'Tokopedia',
                'website_url' => 'https://www.tokopedia.com',
                'is_verified' => true,
            ],
            [
                'name' => 'Shopee Mall & Star+ Seller',
                'slug' => 'shopee',
                'platform' => 'Shopee',
                'website_url' => 'https://shopee.co.id',
                'is_verified' => true,
            ],
            [
                'name' => 'Pusat Distribusi Suku Cadang OEM',
                'slug' => 'oem-distributor',
                'platform' => 'Distributor',
                'website_url' => null,
                'is_verified' => true,
            ],
            [
                'name' => 'Benchmark Servis Resmi & Mitra Teknisi',
                'slug' => 'authorized-benchmark',
                'platform' => 'Official / Service Center',
                'website_url' => null,
                'is_verified' => true,
            ],
        ];

        $sourceModels = [];
        foreach ($sources as $s) {
            $sourceModels[$s['slug']] = PriceSource::updateOrCreate(['slug' => $s['slug']], $s);
        }

        // 2. Repair Components linked to Damage Categories
        $categories = DamageCategory::all()->keyBy('slug');

        $components = [
            [
                'name' => 'Layar Display Assembly (Panel + Touchscreen)',
                'slug' => 'display-assembly',
                'category_slug' => 'layar',
                'description' => 'Modul layar lengkap terdiri dari kaca luar, panel digitizer sentuh, dan panel display (LCD/OLED). Mengatasi layar retak, bercak hitam, atau garis vertikal.',
                'difficulty_level' => 'Sedang',
                'estimated_repair_time_minutes' => 45,
            ],
            [
                'name' => 'Kaca Depan Luar (Glass Only Replacement)',
                'slug' => 'glass-only',
                'category_slug' => 'layar',
                'description' => 'Penggantian kaca terluar menggunakan mesin laminasi pemisah OCA. Hanya berlaku jika panel display dan sensor sentuh di bawahnya masih berfungsi normal.',
                'difficulty_level' => 'Tinggi',
                'estimated_repair_time_minutes' => 90,
            ],
            [
                'name' => 'Baterai Li-Ion / Li-Po Pengganti',
                'slug' => 'battery-replacement',
                'category_slug' => 'baterai',
                'description' => 'Sel baterai baru berkapasitas penuh sesuai spesifikasi daya perangkat. Mengatasi baterai boros, kembung, atau mati mendadak.',
                'difficulty_level' => 'Mudah',
                'estimated_repair_time_minutes' => 30,
            ],
            [
                'name' => 'Modul Kamera Belakang Utama',
                'slug' => 'rear-camera-module',
                'category_slug' => 'kamera',
                'description' => 'Modul sensor optik kamera belakang lengkap dengan motor fokus (AF/OIS). Mengatasi kamera buram, bergetar, atau blank hitam.',
                'difficulty_level' => 'Sedang',
                'estimated_repair_time_minutes' => 45,
            ],
            [
                'name' => 'Kaca Pelindung Lensa Kamera Luar',
                'slug' => 'camera-glass-lens',
                'category_slug' => 'kamera',
                'description' => 'Kaca sapphire / tempered pelindung modul kamera belakang. Mengatasi retak fisik kaca pelindung tanpa mengganti modul sensor.',
                'difficulty_level' => 'Mudah',
                'estimated_repair_time_minutes' => 20,
            ],
            [
                'name' => 'Papan Sub-board Port Charger (USB-C / Lightning)',
                'slug' => 'charging-port-subboard',
                'category_slug' => 'port-charger',
                'description' => 'Papan bawah fleksibel tempat pin konektor pengisian daya dan mikrofon bawah. Mengatasi kabel longgar atau tidak mengisi daya.',
                'difficulty_level' => 'Sedang',
                'estimated_repair_time_minutes' => 40,
            ],
            [
                'name' => 'Backdoor / Kaca Belakang',
                'slug' => 'back-cover-glass',
                'category_slug' => 'lainnya',
                'description' => 'Penutup bodi belakang ponsel. Mengatasi bodi belakang retak, pecah, atau renggang.',
                'difficulty_level' => 'Mudah',
                'estimated_repair_time_minutes' => 30,
            ],
        ];

        $componentModels = [];
        foreach ($components as $c) {
            $catId = isset($categories[$c['category_slug']]) ? $categories[$c['category_slug']]->id : null;
            $componentModels[$c['slug']] = RepairComponent::updateOrCreate(
                ['slug' => $c['slug']],
                [
                    'damage_category_id' => $catId,
                    'name' => $c['name'],
                    'description' => $c['description'],
                    'difficulty_level' => $c['difficulty_level'],
                    'estimated_repair_time_minutes' => $c['estimated_repair_time_minutes'],
                ]
            );
        }

        // 3. Service Fees Benchmarks per Component
        $serviceFees = [
            'display-assembly' => [
                ['tier' => 'Standar', 'min' => 100000, 'max' => 175000, 'desc' => 'Pemasangan rapi dengan lem perekat khusus dan garansi fungsi 14-30 hari.'],
                ['tier' => 'Express', 'min' => 150000, 'max' => 250000, 'desc' => 'Pemasangan cepat ditunggu (30-45 menit) termasuk pembersihan interior.'],
            ],
            'glass-only' => [
                ['tier' => 'Standar', 'min' => 200000, 'max' => 350000, 'desc' => 'Proses laminasi pemanas vacuum OCA berisiko tinggi dengan jaminan panel aman.'],
            ],
            'battery-replacement' => [
                ['tier' => 'Standar', 'min' => 50000, 'max' => 100000, 'desc' => 'Penggantian baterai dengan perekat pull-tab original dan kalibrasi pengisian.'],
            ],
            'rear-camera-module' => [
                ['tier' => 'Standar', 'min' => 75000, 'max' => 150000, 'desc' => 'Pemasangan modul kamera dengan pembersihan ruang optik anti-debu.'],
            ],
            'camera-glass-lens' => [
                ['tier' => 'Standar', 'min' => 35000, 'max' => 75000, 'desc' => 'Pelepasan serpihan kaca lama dan pemasangan kaca lensa baru.'],
            ],
            'charging-port-subboard' => [
                ['tier' => 'Standar', 'min' => 50000, 'max' => 100000, 'desc' => 'Penggantian papan sub-board konektor daya bawah.'],
            ],
            'back-cover-glass' => [
                ['tier' => 'Standar', 'min' => 50000, 'max' => 100000, 'desc' => 'Pemasangan backdoor dengan lem perekat waterproof tahan debu.'],
            ],
        ];

        foreach ($serviceFees as $compSlug => $feeList) {
            $comp = $componentModels[$compSlug] ?? null;
            if (!$comp) continue;

            foreach ($feeList as $fee) {
                RepairServiceFee::updateOrCreate(
                    [
                        'repair_component_id' => $comp->id,
                        'service_tier' => $fee['tier'],
                    ],
                    [
                        'labor_fee_min' => $fee['min'],
                        'labor_fee_max' => $fee['max'],
                        'description' => $fee['desc'],
                    ]
                );
            }
        }

        // 4. Map Device Compatible Components and Multi-Tier Marketplace Prices
        $devices = Device::all();

        // Price matrices by device model and component
        $catalogPricing = [
            'iPhone 11' => [
                'display-assembly' => [
                    'Original' => ['min' => 650000, 'max' => 850000, 'shopee_query' => 'lcd+iphone+11+original+copotan', 'tokopedia_query' => 'lcd+iphone+11+original'],
                    'OEM' => ['min' => 400000, 'max' => 550000, 'shopee_query' => 'lcd+iphone+11+oem+high+grade', 'tokopedia_query' => 'lcd+iphone+11+oem'],
                    'Aftermarket' => ['min' => 280000, 'max' => 380000, 'shopee_query' => 'lcd+iphone+11+incell+aftermarket', 'tokopedia_query' => 'lcd+iphone+11+incell'],
                ],
                'battery-replacement' => [
                    'Original' => ['min' => 450000, 'max' => 650000, 'shopee_query' => 'baterai+iphone+11+original+apple', 'tokopedia_query' => 'baterai+iphone+11+original'],
                    'OEM' => ['min' => 250000, 'max' => 380000, 'shopee_query' => 'baterai+iphone+11+oem+vizz+hippoh', 'tokopedia_query' => 'baterai+iphone+11+oem'],
                    'Aftermarket' => ['min' => 160000, 'max' => 240000, 'shopee_query' => 'baterai+iphone+11+standard', 'tokopedia_query' => 'baterai+iphone+11+murah'],
                ],
                'rear-camera-module' => [
                    'Original' => ['min' => 550000, 'max' => 850000, 'shopee_query' => 'kamera+belakang+iphone+11+original', 'tokopedia_query' => 'kamera+belakang+iphone+11+original'],
                    'OEM' => ['min' => 350000, 'max' => 500000, 'shopee_query' => 'kamera+belakang+iphone+11+oem', 'tokopedia_query' => 'kamera+belakang+iphone+11+oem'],
                ],
                'charging-port-subboard' => [
                    'Original' => ['min' => 200000, 'max' => 320000, 'shopee_query' => 'port+charger+iphone+11+original', 'tokopedia_query' => 'port+charger+iphone+11+original'],
                    'OEM' => ['min' => 120000, 'max' => 190000, 'shopee_query' => 'port+charger+iphone+11+oem', 'tokopedia_query' => 'flexibel+charger+iphone+11'],
                ],
            ],
            'iPhone 12' => [
                'display-assembly' => [
                    'Original' => ['min' => 1400000, 'max' => 2200000, 'shopee_query' => 'lcd+iphone+12+oled+original', 'tokopedia_query' => 'lcd+iphone+12+oled+original'],
                    'OEM' => ['min' => 850000, 'max' => 1300000, 'shopee_query' => 'lcd+iphone+12+oled+oem+hard+soft', 'tokopedia_query' => 'lcd+iphone+12+oem+oled'],
                    'Aftermarket' => ['min' => 550000, 'max' => 750000, 'shopee_query' => 'lcd+iphone+12+incell', 'tokopedia_query' => 'lcd+iphone+12+incell'],
                ],
                'battery-replacement' => [
                    'Original' => ['min' => 500000, 'max' => 750000, 'shopee_query' => 'baterai+iphone+12+original', 'tokopedia_query' => 'baterai+iphone+12+original'],
                    'OEM' => ['min' => 300000, 'max' => 450000, 'shopee_query' => 'baterai+iphone+12+oem+high', 'tokopedia_query' => 'baterai+iphone+12+oem'],
                ],
            ],
            'iPhone 13' => [
                'display-assembly' => [
                    'Original' => ['min' => 1800000, 'max' => 2800000, 'shopee_query' => 'lcd+iphone+13+oled+original', 'tokopedia_query' => 'lcd+iphone+13+original'],
                    'OEM' => ['min' => 1100000, 'max' => 1600000, 'shopee_query' => 'lcd+iphone+13+oled+oem', 'tokopedia_query' => 'lcd+iphone+13+oem'],
                    'Aftermarket' => ['min' => 700000, 'max' => 950000, 'shopee_query' => 'lcd+iphone+13+incell', 'tokopedia_query' => 'lcd+iphone+13+incell'],
                ],
                'battery-replacement' => [
                    'Original' => ['min' => 550000, 'max' => 850000, 'shopee_query' => 'baterai+iphone+13+original', 'tokopedia_query' => 'baterai+iphone+13+original'],
                    'OEM' => ['min' => 350000, 'max' => 500000, 'shopee_query' => 'baterai+iphone+13+oem', 'tokopedia_query' => 'baterai+iphone+13+oem'],
                ],
            ],
            'Galaxy S21 5G' => [
                'display-assembly' => [
                    'Original' => ['min' => 1400000, 'max' => 2100000, 'shopee_query' => 'lcd+samsung+s21+5g+original+frame', 'tokopedia_query' => 'lcd+samsung+s21+5g+original'],
                    'OEM' => ['min' => 950000, 'max' => 1350000, 'shopee_query' => 'lcd+samsung+s21+5g+oem+amoled', 'tokopedia_query' => 'lcd+samsung+s21+5g+oem'],
                    'Aftermarket' => ['min' => 600000, 'max' => 850000, 'shopee_query' => 'lcd+samsung+s21+5g+tft+incell', 'tokopedia_query' => 'lcd+samsung+s21+5g+incell'],
                ],
                'battery-replacement' => [
                    'Original' => ['min' => 350000, 'max' => 550000, 'shopee_query' => 'baterai+samsung+s21+original+sein', 'tokopedia_query' => 'baterai+samsung+s21+original'],
                    'OEM' => ['min' => 200000, 'max' => 320000, 'shopee_query' => 'baterai+samsung+s21+oem', 'tokopedia_query' => 'baterai+samsung+s21+oem'],
                ],
            ],
            'Galaxy A54 5G' => [
                'display-assembly' => [
                    'Original' => ['min' => 900000, 'max' => 1350000, 'shopee_query' => 'lcd+samsung+a54+5g+original+sein', 'tokopedia_query' => 'lcd+samsung+a54+original'],
                    'OEM' => ['min' => 650000, 'max' => 850000, 'shopee_query' => 'lcd+samsung+a54+5g+oem+amoled', 'tokopedia_query' => 'lcd+samsung+a54+oem'],
                    'Aftermarket' => ['min' => 380000, 'max' => 550000, 'shopee_query' => 'lcd+samsung+a54+incell', 'tokopedia_query' => 'lcd+samsung+a54+incell'],
                ],
                'battery-replacement' => [
                    'Original' => ['min' => 300000, 'max' => 450000, 'shopee_query' => 'baterai+samsung+a54+original+sein', 'tokopedia_query' => 'baterai+samsung+a54+original'],
                    'OEM' => ['min' => 180000, 'max' => 280000, 'shopee_query' => 'baterai+samsung+a54+oem', 'tokopedia_query' => 'baterai+samsung+a54+oem'],
                ],
            ],
            'Redmi Note 12' => [
                'display-assembly' => [
                    'Original' => ['min' => 450000, 'max' => 650000, 'shopee_query' => 'lcd+redmi+note+12+original+amoled', 'tokopedia_query' => 'lcd+redmi+note+12+original'],
                    'OEM' => ['min' => 320000, 'max' => 420000, 'shopee_query' => 'lcd+redmi+note+12+oem+amoled', 'tokopedia_query' => 'lcd+redmi+note+12+oem'],
                    'Aftermarket' => ['min' => 220000, 'max' => 300000, 'shopee_query' => 'lcd+redmi+note+12+incell', 'tokopedia_query' => 'lcd+redmi+note+12+incell'],
                ],
                'battery-replacement' => [
                    'Original' => ['min' => 200000, 'max' => 320000, 'shopee_query' => 'baterai+redmi+note+12+bn5e+original', 'tokopedia_query' => 'baterai+redmi+note+12+original'],
                    'OEM' => ['min' => 130000, 'max' => 190000, 'shopee_query' => 'baterai+redmi+note+12+oem', 'tokopedia_query' => 'baterai+redmi+note+12+oem'],
                ],
            ],
        ];

        // Generic fallback for any other device
        $genericTiers = [
            'display-assembly' => [
                'Original' => ['min' => 700000, 'max' => 1100000],
                'OEM' => ['min' => 450000, 'max' => 650000],
                'Aftermarket' => ['min' => 290000, 'max' => 420000],
            ],
            'battery-replacement' => [
                'Original' => ['min' => 280000, 'max' => 450000],
                'OEM' => ['min' => 170000, 'max' => 260000],
            ],
            'rear-camera-module' => [
                'Original' => ['min' => 450000, 'max' => 750000],
                'OEM' => ['min' => 280000, 'max' => 420000],
            ],
            'charging-port-subboard' => [
                'Original' => ['min' => 150000, 'max' => 250000],
                'OEM' => ['min' => 90000, 'max' => 140000],
            ],
        ];

        foreach ($devices as $device) {
            $deviceModelName = $device->model;
            $devicePricing = $catalogPricing[$deviceModelName] ?? $genericTiers;

            foreach ($componentModels as $compSlug => $compModel) {
                // Link device to component
                $compatComp = DeviceCompatibleComponent::updateOrCreate(
                    [
                        'device_id' => $device->id,
                        'repair_component_id' => $compModel->id,
                    ],
                    [
                        'part_number' => strtoupper(substr($device->brand, 0, 2)) . '-' . substr(md5($device->model . $compSlug), 0, 8),
                        'compatibility_notes' => "Suku cadang terverifikasi presisi untuk {$device->brand} {$device->model}.",
                    ]
                );

                // If pricing exists for this component
                if (isset($devicePricing[$compSlug])) {
                    $tiers = $devicePricing[$compSlug];
                    foreach ($tiers as $quality => $priceData) {
                        // Alternate between Tokopedia and Shopee sources for realistic marketplace references
                        $sourceSlug = ($quality === 'Original') ? 'tokopedia' : 'shopee';
                        $source = $sourceModels[$sourceSlug] ?? $sourceModels['tokopedia'];

                        $queryTerm = $priceData['tokopedia_query'] ?? ($priceData['shopee_query'] ?? urlencode("{$compModel->name} {$device->brand} {$device->model} {$quality}"));
                        $refUrl = $sourceSlug === 'tokopedia' 
                            ? "https://www.tokopedia.com/search?st=product&q={$queryTerm}"
                            : "https://shopee.co.id/search?keyword={$queryTerm}";

                        SparePartPrice::updateOrCreate(
                            [
                                'device_compatible_component_id' => $compatComp->id,
                                'quality_tier' => $quality,
                            ],
                            [
                                'price_source_id' => $source->id,
                                'price_min' => $priceData['min'],
                                'price_max' => $priceData['max'],
                                'product_title' => "{$compModel->name} {$device->brand} {$device->model} ({$quality} Grade)",
                                'reference_url' => $refUrl,
                                'last_checked_at' => now()->subDays(rand(1, 14))->toDateString(),
                                'in_stock' => true,
                            ]
                        );
                    }
                }
            }
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\DamageCategory;
use App\Models\Device;
use App\Models\Diagnosis;
use App\Models\RepairConfirmation;
use App\Models\RepairCost;
use App\Models\User;
use Illuminate\Database\Seeder;

class SdgsImpactDemoSeeder extends Seeder
{
    /**
     * Seed sample realistic confirmations clearly labeled as DEMO DATA.
     */
    public function run(): void
    {
        $user = User::first() ?? User::factory()->create(['name' => 'Demo User', 'email' => 'demo@techsoepair.com']);
        $devices = Device::all();
        $categories = DamageCategory::all();

        if ($devices->isEmpty() || $categories->isEmpty()) {
            return;
        }

        $sampleOutcomes = [
            [
                'brand' => 'Apple',
                'model' => 'iPhone 13',
                'cat' => 'layar',
                'repaired' => true,
                'components' => ['Display Assembly OLED OEM', 'Kaca Tempered'],
                'cost' => 1250000,
                'still_in_use' => true,
                'cancelled_replacement' => true,
                'disposition' => 'active_daily',
                'tech_type' => 'independent_repair_shop',
                'rating' => 5,
                'notes' => 'Perbaikan layar di BEC Bandung sangat memuaskan, tampilan kembali jernih dan batal beli HP baru.',
                'days_ago' => 4,
            ],
            [
                'brand' => 'Samsung',
                'model' => 'Galaxy S21 5G',
                'cat' => 'baterai',
                'repaired' => true,
                'components' => ['Baterai Original 4000mAh'],
                'cost' => 380000,
                'still_in_use' => true,
                'cancelled_replacement' => true,
                'disposition' => 'active_daily',
                'tech_type' => 'independent_repair_shop',
                'rating' => 5,
                'notes' => 'Ganti baterai di Purwokerto, sekarang baterai bertahan seharian kembali normal.',
                'days_ago' => 8,
            ],
            [
                'brand' => 'Xiaomi',
                'model' => 'Redmi Note 11',
                'cat' => 'port-charger',
                'repaired' => true,
                'components' => ['Sub-board USB-C Charging Port'],
                'cost' => 180000,
                'still_in_use' => true,
                'cancelled_replacement' => true,
                'disposition' => 'active_daily',
                'tech_type' => 'independent_repair_shop',
                'rating' => 4,
                'notes' => 'Hanya konektor charger yang kotor dan longgar, diservis di Purbalingga murah meriah.',
                'days_ago' => 12,
            ],
            [
                'brand' => 'Apple',
                'model' => 'iPhone 11',
                'cat' => 'layar',
                'repaired' => true,
                'components' => ['LCD In-cell Grade A+'],
                'cost' => 750000,
                'still_in_use' => true,
                'cancelled_replacement' => true,
                'disposition' => 'active_daily',
                'tech_type' => 'independent_repair_shop',
                'rating' => 5,
                'notes' => 'Bisa hemat jutaan dibanding beli iPhone baru.',
                'days_ago' => 15,
            ],
            [
                'brand' => 'Samsung',
                'model' => 'Galaxy A52',
                'cat' => 'kamera',
                'repaired' => true,
                'components' => ['Kaca Lensa Kamera Belakang'],
                'cost' => 120000,
                'still_in_use' => true,
                'cancelled_replacement' => true,
                'disposition' => 'active_daily',
                'tech_type' => 'diy_self_repair',
                'rating' => 4,
                'notes' => 'Pasang sendiri kaca lensa dengan panduan TechSoePair.',
                'days_ago' => 18,
            ],
            [
                'brand' => 'Oppo',
                'model' => 'Reno 6',
                'cat' => 'baterai',
                'repaired' => true,
                'components' => ['Baterai High Capacity OEM'],
                'cost' => 290000,
                'still_in_use' => true,
                'cancelled_replacement' => true,
                'disposition' => 'active_daily',
                'tech_type' => 'independent_repair_shop',
                'rating' => 4,
                'notes' => 'Ponsel masih sangat enak dipakai gaming, tidak perlu ganti unit.',
                'days_ago' => 22,
            ],
            [
                'brand' => 'Xiaomi',
                'model' => 'POCO F3',
                'cat' => 'layar',
                'repaired' => true,
                'components' => ['OLED Assembly 120Hz'],
                'cost' => 1100000,
                'still_in_use' => true,
                'cancelled_replacement' => true,
                'disposition' => 'active_daily',
                'tech_type' => 'independent_repair_shop',
                'rating' => 5,
                'notes' => 'Performa Snapdragon 870 masih sangat kencang, layar baru mantap.',
                'days_ago' => 26,
            ],
            [
                'brand' => 'Samsung',
                'model' => 'Galaxy J7 Prime',
                'cat' => 'layar',
                'repaired' => false,
                'components' => [],
                'cost' => 0,
                'still_in_use' => false,
                'cancelled_replacement' => false,
                'disposition' => 'recycled_ewaste',
                'tech_type' => 'other',
                'rating' => 5,
                'notes' => 'Ponsel sudah sangat tua dan biaya servis melebihi nilai gawai. Diserahkan ke drop-off e-waste untuk didaur ulang secara ramah lingkungan.',
                'days_ago' => 30,
            ],
        ];

        foreach ($sampleOutcomes as $idx => $sample) {
            $device = $devices->firstWhere('model', $sample['model']) ?? $devices->first();
            $category = $categories->firstWhere('slug', $sample['cat']) ?? $categories->first();

            // Create simulated diagnosis
            $diagnosis = Diagnosis::create([
                'user_id' => $user->id,
                'device_id' => $device->id,
                'damage_category_id' => $category->id,
                'description' => "Simulasi pemeriksaan {$device->brand} {$device->model} untuk pencatatan demo SDGs.",
                'status' => 'completed',
                'analysis_mode' => 'simulation',
                'is_simulation' => true,
                'created_at' => now()->subDays($sample['days_ago']),
                'updated_at' => now()->subDays($sample['days_ago']),
            ]);

            // Create corresponding repair cost record
            $marketVal = $device->estimated_market_value > 0 ? $device->estimated_market_value : 2500000;
            $partsCost = max(100000, (int) round($sample['cost'] * 0.75));
            $laborCost = max(50000, (int) round($sample['cost'] * 0.25));

            RepairCost::create([
                'diagnosis_id' => $diagnosis->id,
                'component_name' => $sample['components'][0] ?? 'Suku Cadang Pengganti',
                'parts_cost_min' => $partsCost,
                'parts_cost_max' => (int) round($partsCost * 1.2),
                'labor_cost_min' => $laborCost,
                'labor_cost_max' => (int) round($laborCost * 1.3),
                'total_cost_min' => $partsCost + $laborCost,
                'total_cost_max' => (int) round(($partsCost * 1.2) + ($laborCost * 1.3)),
                'price_type' => 'referensi',
                'price_source' => 'TechSoePair Benchmark Reference',
                'recommendation_type' => $sample['repaired'] ? 'repair' : 'replace',
                'recommendation_reason' => $sample['repaired']
                    ? 'Rekomendasi perbaikan ekonomis terbukti berhasil memperpanjang usia pakai perangkat (SDG 12.5).'
                    : 'Perangkat diarahkan ke fasilitas daur ulang e-waste karena biaya perbaikan tidak ekonomis.',
                'device_value_estimate' => $marketVal,
                'created_at' => now()->subDays($sample['days_ago']),
                'updated_at' => now()->subDays($sample['days_ago']),
            ]);

            // Create confirmed outcome with is_demo = true
            RepairConfirmation::create([
                'diagnosis_id' => $diagnosis->id,
                'user_id' => $user->id,
                'is_repaired' => $sample['repaired'],
                'replaced_components' => $sample['components'],
                'actual_cost' => $sample['cost'],
                'is_still_in_use' => $sample['still_in_use'],
                'replacement_cancelled' => $sample['cancelled_replacement'],
                'device_disposition' => $sample['disposition'],
                'technician_type' => $sample['tech_type'],
                'rating' => $sample['rating'],
                'feedback_notes' => $sample['notes'],
                'is_demo' => true,
                'confirmed_at' => now()->subDays($sample['days_ago']),
                'created_at' => now()->subDays($sample['days_ago']),
                'updated_at' => now()->subDays($sample['days_ago']),
            ]);
        }
    }
}

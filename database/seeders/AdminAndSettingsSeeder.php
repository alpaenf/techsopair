<?php

namespace Database\Seeders;

use App\Models\CatalogSource;
use App\Models\RepairDecisionRule;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminAndSettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Create default Admin user
        User::updateOrCreate(
            ['email' => 'admin@techsoepair.com'],
            [
                'name' => 'Administrator TechSoePair',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        // Promote existing personal dev user if present
        User::where('email', 'alfaenf23@gmail.com')->update([
            'role' => 'admin',
            'is_active' => true,
        ]);

        // 2. Default Repair Decision Rules
        $rules = [
            [
                'rule_key' => 'repair_threshold_ratio_strong',
                'rule_name' => 'Batas Rasio Layak Diperbaiki (Sangat Tinggi)',
                'rule_value' => '35',
                'value_type' => 'float',
                'description' => 'Rasio biaya servis terhadap nilai pasar (<= 35%) di mana perbaikan sangat direkomendasikan karena nilai ekonomis tinggi.',
            ],
            [
                'rule_key' => 'repair_threshold_ratio_standard',
                'rule_name' => 'Batas Rasio Layak Diperbaiki (Standar)',
                'rule_value' => '55',
                'value_type' => 'float',
                'description' => 'Rasio biaya servis terhadap nilai pasar (<= 55%) yang masih direkomendasikan untuk diperbaiki.',
            ],
            [
                'rule_key' => 'replace_threshold_ratio',
                'rule_name' => 'Batas Rasio Pertimbangkan Penggantian',
                'rule_value' => '65',
                'value_type' => 'float',
                'description' => 'Rasio biaya servis terhadap nilai pasar (> 65%) di mana penggantian gawai baru mulai disarankan.',
            ],
            [
                'rule_key' => 'device_age_threshold_years',
                'rule_name' => 'Ambang Batas Usia Gawai Tua',
                'rule_value' => '6',
                'value_type' => 'integer',
                'description' => 'Usia gawai (dalam tahun sejak tahun rilis) yang dianggap telah melewati masa siklus pembaruan OS dan keamanan.',
            ],
            [
                'rule_key' => 'device_age_ratio_threshold',
                'rule_name' => 'Batas Rasio Biaya untuk Gawai Tua',
                'rule_value' => '40',
                'value_type' => 'float',
                'description' => 'Batas rasio biaya servis pada gawai tua (> 6 tahun) yang memicu rekomendasi penggantian unit.',
            ],
            [
                'rule_key' => 'critical_hazard_keywords',
                'rule_name' => 'Kata Kunci Gejala Kritis Hardware',
                'rule_value' => 'air, cairan, korslet, hangus, mati total, terbakar, kembung, minyak, oli, korosi',
                'value_type' => 'string',
                'description' => 'Daftar kata kunci gejala risiko kelistrikan/cairan yang otomatis mewajibkan Pemeriksaan Lebih Lanjut (Further Inspection).',
            ],
        ];

        foreach ($rules as $rule) {
            RepairDecisionRule::updateOrCreate(
                ['rule_key' => $rule['rule_key']],
                $rule
            );
        }

        // 3. Default Catalog Sources
        $sources = [
            [
                'name' => 'Katalog Benchmark Internal TechSoePair',
                'format' => 'csv',
                'source_url' => 'local://catalog/benchmark-devices.csv',
                'connection_status' => 'connected',
                'last_synced_at' => now(),
                'sync_summary' => ['total' => 15, 'success' => 15, 'failed' => 0],
                'is_active' => true,
            ],
            [
                'name' => 'GSMArena Open Specification Feed',
                'format' => 'json',
                'source_url' => 'https://api.techsoepair.test/v1/devices/catalog.json',
                'connection_status' => 'idle',
                'last_synced_at' => null,
                'sync_summary' => null,
                'is_active' => true,
            ],
            [
                'name' => 'OEM Supplier & Service Center API',
                'format' => 'api',
                'source_url' => 'https://partner-api.techsoepair.test/catalog/sync',
                'connection_status' => 'idle',
                'last_synced_at' => null,
                'sync_summary' => null,
                'is_active' => false,
            ],
            [
                'name' => 'Kaggle Mobile Phone Defect Segmentation Dataset (girish17019)',
                'format' => 'dataset',
                'source_url' => 'kagglehub:girish17019/mobile-phone-defect-segmentation-dataset',
                'connection_status' => 'connected',
                'last_synced_at' => now(),
                'sync_summary' => [
                    'total_images' => 2420,
                    'classes' => ['scratch', 'stain', 'oil', 'good'],
                    'masks' => 1200,
                    'purpose' => 'Computer Vision Defect Segmentation & Classification',
                ],
                'is_active' => true,
            ],
        ];

        foreach ($sources as $source) {
            CatalogSource::updateOrCreate(
                ['name' => $source['name']],
                $source
            );
        }
    }
}

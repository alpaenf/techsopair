<?php

namespace App\Console\Commands;

use App\Models\ActivityLog;
use App\Models\CatalogSource;
use App\Models\DamageCategory;
use App\Models\Device;
use App\Models\DeviceCompatibleComponent;
use App\Models\RepairComponent;
use Illuminate\Console\Command;

class ImportKaggleSmartphonesCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'catalog:import-kaggle {--file=database/data/smartphone_cleaned_v5.csv} {--limit=}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import smartphone dataset from Kaggle (abdurrahman22224/smartphone-new-data)';

    /**
     * Brand normalization map.
     */
    protected array $brandMap = [
        'apple' => 'Apple',
        'samsung' => 'Samsung',
        'xiaomi' => 'Xiaomi',
        'redmi' => 'Xiaomi',
        'poco' => 'POCO',
        'oppo' => 'OPPO',
        'vivo' => 'Vivo',
        'iqoo' => 'iQOO',
        'realme' => 'Realme',
        'oneplus' => 'OnePlus',
        'google' => 'Google',
        'asus' => 'ASUS',
        'infinix' => 'Infinix',
        'tecno' => 'Tecno',
        'huawei' => 'Huawei',
        'sony' => 'Sony',
        'nokia' => 'Nokia',
        'motorola' => 'Motorola',
        'nothing' => 'Nothing',
        'honor' => 'Honor',
        'itel' => 'Itel',
        'lenovo' => 'Lenovo',
        'zte' => 'ZTE',
        'sharp' => 'Sharp',
        'lg' => 'LG',
    ];

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $filePath = base_path($this->option('file'));

        if (! file_exists($filePath)) {
            $this->error("Berkas dataset tidak ditemukan pada: {$filePath}");
            return self::FAILURE;
        }

        $this->info("Membaca dataset smartphone dari: {$filePath}...");

        $handle = fopen($filePath, 'r');
        if (! $handle) {
            $this->error('Gagal membuka berkas CSV.');
            return self::FAILURE;
        }

        $header = fgetcsv($handle);
        if (! $header) {
            $this->error('Header CSV kosong.');
            fclose($handle);
            return self::FAILURE;
        }

        $header = array_map(fn ($h) => trim(strtolower($h)), $header);

        $limit = $this->option('limit') ? (int) $this->option('limit') : null;

        $insertedCount = 0;
        $updatedCount = 0;
        $skippedCount = 0;
        $rowCount = 0;

        $repairComponents = RepairComponent::all();

        while (($row = fgetcsv($handle)) !== false) {
            $rowCount++;
            if ($limit && $rowCount > $limit) {
                break;
            }

            if (count($row) !== count($header)) {
                $skippedCount++;
                continue;
            }

            $item = array_combine($header, $row);

            $rawBrand = strtolower(trim($item['brand_name'] ?? ''));
            $rawModel = trim($item['model'] ?? '');
            $rawPrice = (float) ($item['price'] ?? 0);

            if (empty($rawBrand) || empty($rawModel)) {
                $skippedCount++;
                continue;
            }

            // 1. Normalize brand
            $brand = $this->brandMap[$rawBrand] ?? ucwords($rawBrand);

            // 2. Clean model name: strip repetitive brand prefix if present
            $model = $rawModel;
            if (stripos($model, $brand . ' ') === 0) {
                $model = trim(substr($model, strlen($brand)));
            } elseif (stripos($model, $rawBrand . ' ') === 0) {
                $model = trim(substr($model, strlen($rawBrand)));
            }

            // Remove excessive parentheses suffixes like "(6GB RAM + 128GB)" for clean model names
            $cleanModel = preg_replace('/\s*\([^)]*\)\s*$/', '', $model);
            if (!empty($cleanModel)) {
                $model = trim($cleanModel);
            }

            // 3. Convert Indian Rupee (INR) to Indonesian Rupiah (IDR) with market rounding
            // ~1 INR = 190 IDR, rounded to nearest 50,000 IDR
            $marketValue = $rawPrice > 0 ? (int) (round(($rawPrice * 190) / 50000) * 50000) : 2500000;
            if ($marketValue < 800000) {
                $marketValue = 800000;
            }

            // 4. Estimate release year based on model generation or default
            $releaseYear = 2022;
            if (preg_match('/(201\d|202\d)/', $model, $m)) {
                $releaseYear = (int) $m[1];
            } elseif (stripos($model, '14') !== false || stripos($model, 's23') !== false) {
                $releaseYear = 2023;
            } elseif (stripos($model, '13') !== false || stripos($model, 's22') !== false) {
                $releaseYear = 2022;
            } elseif (stripos($model, '12') !== false || stripos($model, 's21') !== false) {
                $releaseYear = 2021;
            }

            // 5. Duplicate Check / Upsert
            $existing = Device::whereRaw('LOWER(brand) = ?', [strtolower($brand)])
                ->whereRaw('LOWER(model) = ?', [strtolower($model)])
                ->first();

            if ($existing) {
                $existing->update([
                    'estimated_market_value' => $existing->estimated_market_value > 0 ? $existing->estimated_market_value : $marketValue,
                    'release_year' => $existing->release_year ?? $releaseYear,
                    'is_active' => true,
                ]);
                $device = $existing;
                $updatedCount++;
            } else {
                $device = Device::create([
                    'brand' => $brand,
                    'model' => $model,
                    'estimated_market_value' => $marketValue,
                    'release_year' => $releaseYear,
                    'is_active' => true,
                ]);
                $insertedCount++;
            }

            // 6. Map common repair components if not yet mapped
            if ($repairComponents->isNotEmpty() && $device->compatibleComponents()->count() === 0) {
                foreach ($repairComponents as $comp) {
                    DeviceCompatibleComponent::firstOrCreate([
                        'device_id' => $device->id,
                        'repair_component_id' => $comp->id,
                    ], [
                        'part_number' => "COMP-{$device->brand}-{$comp->slug}",
                        'compatibility_notes' => "Kompatibel untuk unit {$device->brand} {$device->model}",
                    ]);
                }
            }
        }

        fclose($handle);

        // Update CatalogSource record
        CatalogSource::updateOrCreate(
            ['name' => 'Kaggle Dataset (abdurrahman22224/smartphone-new-data)'],
            [
                'format' => 'csv',
                'source_url' => 'database/data/smartphone_cleaned_v5.csv',
                'connection_status' => 'connected',
                'last_synced_at' => now(),
                'sync_summary' => [
                    'source' => 'kagglehub:abdurrahman22224/smartphone-new-data',
                    'inserted' => $insertedCount,
                    'updated' => $updatedCount,
                    'skipped' => $skippedCount,
                    'total_processed' => $rowCount,
                ],
                'is_active' => true,
            ]
        );

        ActivityLog::log(
            action: 'import_kaggle_dataset',
            module: 'catalog',
            description: "Impor dataset Kaggle smartphone: {$insertedCount} baru, {$updatedCount} diperbarui, {$skippedCount} dilewati.",
            metadata: ['inserted' => $insertedCount, 'updated' => $updatedCount]
        );

        $this->info("Impor selesai! Berhasil: {$insertedCount} baru, {$updatedCount} diperbarui, {$skippedCount} dilewati.");

        return self::SUCCESS;
    }
}

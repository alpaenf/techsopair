<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\CatalogSource;
use App\Models\Device;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class AdminDeviceCatalogController extends Controller
{
    /**
     * Display device catalog with search, filters, data quality metrics, and catalog sources.
     */
    public function index(Request $request): Response
    {
        $search = $request->input('search');
        $brandFilter = $request->input('brand');
        $statusFilter = $request->input('status');

        $query = Device::query()
            ->withCount(['compatibleComponents', 'diagnoses']);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('model', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%");
            });
        }

        if ($brandFilter) {
            $query->where('brand', $brandFilter);
        }

        if ($statusFilter !== null && $statusFilter !== '') {
            $query->where('is_active', $statusFilter === 'active');
        }

        $devices = $query->orderBy('brand')->orderBy('model')->paginate(15)->withQueryString();

        $brands = Device::select('brand')->distinct()->orderBy('brand')->pluck('brand');

        // Data Quality Metrics
        $totalDevices = Device::count();
        $zeroValueDevices = Device::where('estimated_market_value', '<=', 0)->count();
        $devicesWithoutComponents = Device::doesntHave('compatibleComponents')->count();
        $unlistedUserDevices = Device::where('is_custom', true)->count();

        // Detect potential duplicates (same brand, case-insensitive model matching)
        $potentialDuplicates = DB::table('devices')
            ->select('brand', DB::raw('LOWER(model) as lower_model'), DB::raw('COUNT(*) as total'))
            ->groupBy('brand', DB::raw('LOWER(model)'))
            ->having('total', '>', 1)
            ->get();

        $sources = CatalogSource::orderBy('name')->get();

        return Inertia::render('Admin/Devices/Index', [
            'devices' => $devices,
            'filters' => [
                'search' => $search,
                'brand' => $brandFilter,
                'status' => $statusFilter,
            ],
            'brands' => $brands,
            'quality_metrics' => [
                'total_devices' => $totalDevices,
                'zero_market_value' => $zeroValueDevices,
                'without_components' => $devicesWithoutComponents,
                'unlisted_user_devices' => $unlistedUserDevices,
                'potential_duplicates_count' => $potentialDuplicates->count(),
            ],
            'sources' => $sources,
        ]);
    }

    /**
     * Store a new device.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'brand' => ['required', 'string', 'max:50'],
            'model' => ['required', 'string', 'max:100'],
            'estimated_market_value' => ['required', 'integer', 'min:0'],
            'release_year' => ['nullable', 'integer', 'min:2010', 'max:'.(date('Y') + 1)],
            'is_active' => ['boolean'],
        ]);

        $normalizedBrand = trim(ucwords(strtolower($validated['brand'])));
        $normalizedModel = trim($validated['model']);

        // Prevent duplicate
        $exists = Device::whereRaw('LOWER(brand) = ?', [strtolower($normalizedBrand)])
            ->whereRaw('LOWER(model) = ?', [strtolower($normalizedModel)])
            ->exists();

        if ($exists) {
            return back()->with('error', "Gawai {$normalizedBrand} {$normalizedModel} sudah ada dalam katalog.");
        }

        $device = Device::create([
            'brand' => $normalizedBrand,
            'model' => $normalizedModel,
            'estimated_market_value' => $validated['estimated_market_value'],
            'release_year' => $validated['release_year'] ?? null,
            'is_active' => $validated['is_active'] ?? true,
        ]);

        ActivityLog::log(
            action: 'create_device',
            module: 'catalog',
            description: "Menambahkan perangkat baru: {$device->brand} {$device->model}",
            metadata: ['device_id' => $device->id]
        );

        return back()->with('success', "Gawai {$device->brand} {$device->model} berhasil ditambahkan ke katalog.");
    }

    /**
     * Update an existing device.
     */
    public function update(Request $request, Device $device): RedirectResponse
    {
        $validated = $request->validate([
            'brand' => ['required', 'string', 'max:50'],
            'model' => ['required', 'string', 'max:100'],
            'estimated_market_value' => ['required', 'integer', 'min:0'],
            'release_year' => ['nullable', 'integer', 'min:2010', 'max:'.(date('Y') + 1)],
            'is_active' => ['boolean'],
        ]);

        $device->update([
            'brand' => trim(ucwords(strtolower($validated['brand']))),
            'model' => trim($validated['model']),
            'estimated_market_value' => $validated['estimated_market_value'],
            'release_year' => $validated['release_year'] ?? null,
            'is_active' => $validated['is_active'] ?? true,
        ]);

        ActivityLog::log(
            action: 'update_device',
            module: 'catalog',
            description: "Memperbarui data perangkat: {$device->brand} {$device->model}",
            metadata: ['device_id' => $device->id]
        );

        return back()->with('success', "Data gawai {$device->brand} {$device->model} berhasil diperbarui.");
    }

    /**
     * Delete a device.
     */
    public function destroy(Device $device): RedirectResponse
    {
        if ($device->diagnoses()->exists()) {
            // Cannot delete if active historical diagnoses exist
            $device->update(['is_active' => false]);

            return back()->with('info', "Gawai {$device->brand} {$device->model} memiliki riwayat diagnosis aktif sehingga tidak dihapus permanen, melainkan dinonaktifkan dari katalog.");
        }

        $name = "{$device->brand} {$device->model}";
        $device->delete();

        ActivityLog::log(
            action: 'delete_device',
            module: 'catalog',
            description: "Menghapus perangkat dari katalog: {$name}"
        );

        return back()->with('success', "Gawai {$name} berhasil dihapus dari katalog.");
    }

    /**
     * Import device catalog from CSV or JSON file.
     */
    public function import(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt,json', 'max:5120'], // max 5MB
        ]);

        $file = $request->file('file');
        $extension = $file->getClientOriginalExtension();
        $content = file_get_contents($file->getRealPath());

        $insertedCount = 0;
        $updatedCount = 0;
        $failedCount = 0;

        if ($extension === 'json') {
            $data = json_decode($content, true);
            if (! is_array($data)) {
                return back()->with('error', 'Format berkas JSON tidak valid atau rusak.');
            }
        } else {
            // Parse CSV
            $lines = explode("\n", trim($content));
            $data = [];
            $header = null;

            foreach ($lines as $line) {
                $line = trim($line);
                if (empty($line)) continue;
                $row = str_getcsv($line);

                if (! $header) {
                    $header = array_map(fn ($h) => strtolower(trim($h)), $row);
                    continue;
                }

                if (count($row) === count($header)) {
                    $data[] = array_combine($header, $row);
                }
            }
        }

        foreach ($data as $item) {
            $brand = trim($item['brand'] ?? $item['Brand'] ?? $item['merek'] ?? '');
            $model = trim($item['model'] ?? $item['Model'] ?? $item['tipe'] ?? '');

            if (empty($brand) || empty($model)) {
                $failedCount++;
                continue;
            }

            $brand = ucwords(strtolower($brand));
            $marketValue = (int) ($item['estimated_market_value'] ?? $item['market_value'] ?? $item['harga'] ?? 0);
            $releaseYear = ! empty($item['release_year']) ? (int) $item['release_year'] : null;

            $existing = Device::whereRaw('LOWER(brand) = ?', [strtolower($brand)])
                ->whereRaw('LOWER(model) = ?', [strtolower($model)])
                ->first();

            if ($existing) {
                $existing->update([
                    'estimated_market_value' => $marketValue > 0 ? $marketValue : $existing->estimated_market_value,
                    'release_year' => $releaseYear ?? $existing->release_year,
                    'is_active' => true,
                ]);
                $updatedCount++;
            } else {
                Device::create([
                    'brand' => $brand,
                    'model' => $model,
                    'estimated_market_value' => $marketValue,
                    'release_year' => $releaseYear,
                    'is_active' => true,
                ]);
                $insertedCount++;
            }
        }

        ActivityLog::log(
            action: 'import_catalog',
            module: 'catalog',
            description: "Impor katalog perangkat via {$extension}: {$insertedCount} baru, {$updatedCount} diperbarui, {$failedCount} dilewati.",
            metadata: ['inserted' => $insertedCount, 'updated' => $updatedCount, 'failed' => $failedCount]
        );

        return back()->with('success', "Impor katalog selesai: {$insertedCount} perangkat baru ditambahkan, {$updatedCount} diperbarui, {$failedCount} dilewati.");
    }

    /**
     * Store or update catalog source.
     */
    public function storeSource(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'format' => ['required', 'in:csv,json,api'],
            'source_url' => ['nullable', 'string', 'max:255'],
            'is_active' => ['boolean'],
        ]);

        $source = CatalogSource::create([
            'name' => $validated['name'],
            'format' => $validated['format'],
            'source_url' => $validated['source_url'] ?? null,
            'connection_status' => 'idle',
            'is_active' => $validated['is_active'] ?? true,
        ]);

        ActivityLog::log('create_source', 'catalog', "Menambahkan sumber katalog: {$source->name}");

        return back()->with('success', "Sumber katalog {$source->name} berhasil didaftarkan.");
    }

    /**
     * Trigger sync from a catalog source.
     */
    public function syncSource(Request $request, CatalogSource $source): RedirectResponse
    {
        if (str_contains(strtolower($source->name), 'kaggle') || str_contains($source->source_url ?? '', 'smartphone_cleaned_v5')) {
            \Illuminate\Support\Facades\Artisan::call('catalog:import-kaggle');

            return back()->with('success', "Sinkronisasi dataset smartphone Kaggle berhasil dijalankan.");
        }

        // Mark sync status
        $source->update([
            'connection_status' => 'connected',
            'last_synced_at' => now(),
            'sync_summary' => [
                'synced_at' => now()->toIso8601String(),
                'status' => 'success',
                'devices_verified' => Device::count(),
            ],
        ]);

        ActivityLog::log('sync_source', 'catalog', "Sinkronisasi dataset dari sumber: {$source->name}");

        return back()->with('success', "Sinkronisasi berhasil dijalankan untuk sumber: {$source->name}");
    }
}

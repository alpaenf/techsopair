<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Device;
use App\Models\DeviceCompatibleComponent;
use App\Models\PriceSource;
use App\Models\RepairComponent;
use App\Models\SparePartPrice;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AdminSparePartController extends Controller
{
    /**
     * Display spare part prices, sources, and filters.
     */
    public function index(Request $request): Response
    {
        $search = $request->input('search');
        $qualityTier = $request->input('quality_tier');
        $priceSourceId = $request->input('price_source_id');

        $query = SparePartPrice::query()
            ->with([
                'priceSource',
                'compatibleComponent.device:id,brand,model',
                'compatibleComponent.repairComponent:id,name,damage_category_id',
                'compatibleComponent.repairComponent.damageCategory:id,name',
            ]);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('product_title', 'like', "%{$search}%")
                    ->orWhereHas('compatibleComponent.device', fn ($d) => $d->where('model', 'like', "%{$search}%")->orWhere('brand', 'like', "%{$search}%"))
                    ->orWhereHas('compatibleComponent.repairComponent', fn ($rc) => $rc->where('name', 'like', "%{$search}%"));
            });
        }

        if ($qualityTier) {
            $query->where('quality_tier', $qualityTier);
        }

        if ($priceSourceId) {
            $query->where('price_source_id', $priceSourceId);
        }

        $prices = $query->latest('updated_at')->paginate(15)->withQueryString();

        $sources = PriceSource::orderBy('name')->get();
        $devices = Device::where('is_active', true)->select('id', 'brand', 'model')->orderBy('brand')->orderBy('model')->get();
        $repairComponents = RepairComponent::select('id', 'name')->orderBy('name')->get();

        return Inertia::render('Admin/SpareParts/Index', [
            'prices' => $prices,
            'filters' => [
                'search' => $search,
                'quality_tier' => $qualityTier,
                'price_source_id' => $priceSourceId,
            ],
            'sources' => $sources,
            'devices' => $devices,
            'repair_components' => $repairComponents,
            'total_references' => SparePartPrice::count(),
        ]);
    }

    /**
     * Store a new spare part price reference.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'device_id' => ['required', 'exists:devices,id'],
            'repair_component_id' => ['required', 'exists:repair_components,id'],
            'price_source_id' => ['required', 'exists:price_sources,id'],
            'quality_tier' => ['required', 'in:Original,OEM,Aftermarket'],
            'price_min' => ['required', 'integer', 'min:0'],
            'price_max' => ['required', 'integer', 'gte:price_min'],
            'product_title' => ['nullable', 'string', 'max:255'],
            'reference_url' => ['nullable', 'url', 'max:500'],
            'last_checked_at' => ['nullable', 'date'],
        ]);

        // Find or create compatibility mapping
        $compat = DeviceCompatibleComponent::firstOrCreate(
            [
                'device_id' => $validated['device_id'],
                'repair_component_id' => $validated['repair_component_id'],
            ]
        );

        // Check if price already exists for this compatibility + source + quality
        $price = SparePartPrice::updateOrCreate(
            [
                'device_compatible_component_id' => $compat->id,
                'price_source_id' => $validated['price_source_id'],
                'quality_tier' => $validated['quality_tier'],
            ],
            [
                'price_min' => $validated['price_min'],
                'price_max' => $validated['price_max'],
                'product_title' => $validated['product_title'] ?? null,
                'reference_url' => $validated['reference_url'] ?? null,
                'last_checked_at' => $validated['last_checked_at'] ?? now()->toDateString(),
                'in_stock' => true,
            ]
        );

        ActivityLog::log(
            action: 'store_spare_part_price',
            module: 'spare_part',
            description: "Menyimpan referensi harga suku cadang ({$price->quality_tier})",
            metadata: ['price_id' => $price->id]
        );

        return back()->with('success', 'Referensi harga suku cadang berhasil disimpan.');
    }

    /**
     * Update an existing spare part price reference.
     */
    public function update(Request $request, SparePartPrice $price): RedirectResponse
    {
        $validated = $request->validate([
            'price_source_id' => ['required', 'exists:price_sources,id'],
            'quality_tier' => ['required', 'in:Original,OEM,Aftermarket'],
            'price_min' => ['required', 'integer', 'min:0'],
            'price_max' => ['required', 'integer', 'gte:price_min'],
            'product_title' => ['nullable', 'string', 'max:255'],
            'reference_url' => ['nullable', 'url', 'max:500'],
            'in_stock' => ['boolean'],
        ]);

        $price->update([
            ...$validated,
            'last_checked_at' => now()->toDateString(),
        ]);

        ActivityLog::log(
            action: 'update_spare_part_price',
            module: 'spare_part',
            description: "Memperbarui harga suku cadang ID #{$price->id}",
            metadata: ['price_id' => $price->id]
        );

        return back()->with('success', 'Data harga suku cadang berhasil diperbarui.');
    }

    /**
     * Delete price reference.
     */
    public function destroy(SparePartPrice $price): RedirectResponse
    {
        $price->delete();

        ActivityLog::log(
            action: 'delete_spare_part_price',
            module: 'spare_part',
            description: "Menghapus referensi harga suku cadang ID #{$price->id}"
        );

        return back()->with('success', 'Referensi harga suku cadang berhasil dihapus.');
    }

    /**
     * Store new Price Source.
     */
    public function storePriceSource(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'platform' => ['required', 'string', 'max:50'],
            'website_url' => ['nullable', 'url', 'max:255'],
            'is_verified' => ['boolean'],
        ]);

        $slug = \Illuminate\Support\Str::slug($validated['name']);

        $source = PriceSource::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'platform' => $validated['platform'],
            'website_url' => $validated['website_url'] ?? null,
            'is_verified' => $validated['is_verified'] ?? true,
        ]);

        ActivityLog::log('create_price_source', 'spare_part', "Menambahkan sumber harga: {$source->name}");

        return back()->with('success', "Sumber harga {$source->name} berhasil ditambahkan.");
    }

    /**
     * Import spare part prices from CSV.
     */
    public function import(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt', 'max:5120'],
            'default_price_source_id' => ['required', 'exists:price_sources,id'],
        ]);

        $file = $request->file('file');
        $content = file_get_contents($file->getRealPath());
        $lines = explode("\n", trim($content));

        $header = null;
        $inserted = 0;
        $updated = 0;
        $failed = 0;

        foreach ($lines as $line) {
            $line = trim($line);
            if (empty($line)) continue;
            $row = str_getcsv($line);

            if (! $header) {
                $header = array_map(fn ($h) => strtolower(trim($h)), $row);
                continue;
            }

            if (count($row) !== count($header)) {
                $failed++;
                continue;
            }

            $item = array_combine($header, $row);

            $brand = trim($item['brand'] ?? '');
            $model = trim($item['model'] ?? '');
            $componentName = trim($item['component'] ?? $item['komponen'] ?? '');
            $tier = trim($item['quality_tier'] ?? $item['kualitas'] ?? 'OEM');
            $pMin = (int) ($item['price_min'] ?? $item['harga_min'] ?? 0);
            $pMax = (int) ($item['price_max'] ?? $item['harga_max'] ?? $pMin);

            if (empty($brand) || empty($model) || empty($componentName) || $pMin <= 0) {
                $failed++;
                continue;
            }

            // Find device & component
            $device = Device::whereRaw('LOWER(brand) = ?', [strtolower($brand)])
                ->whereRaw('LOWER(model) = ?', [strtolower($model)])
                ->first();

            $comp = RepairComponent::whereRaw('LOWER(name) like ?', ['%'.strtolower($componentName).'%'])->first();

            if (! $device || ! $comp) {
                $failed++;
                continue;
            }

            $compat = DeviceCompatibleComponent::firstOrCreate([
                'device_id' => $device->id,
                'repair_component_id' => $comp->id,
            ]);

            $existingPrice = SparePartPrice::where('device_compatible_component_id', $compat->id)
                ->where('price_source_id', $request->input('default_price_source_id'))
                ->where('quality_tier', $tier)
                ->first();

            if ($existingPrice) {
                $existingPrice->update([
                    'price_min' => $pMin,
                    'price_max' => $pMax,
                    'last_checked_at' => now()->toDateString(),
                ]);
                $updated++;
            } else {
                SparePartPrice::create([
                    'device_compatible_component_id' => $compat->id,
                    'price_source_id' => $request->input('default_price_source_id'),
                    'quality_tier' => $tier,
                    'price_min' => $pMin,
                    'price_max' => $pMax,
                    'product_title' => "{$comp->name} {$device->brand} {$device->model} ({$tier})",
                    'last_checked_at' => now()->toDateString(),
                    'in_stock' => true,
                ]);
                $inserted++;
            }
        }

        ActivityLog::log(
            action: 'import_spare_parts',
            module: 'spare_part',
            description: "Impor harga suku cadang CSV: {$inserted} baru, {$updated} diperbarui, {$failed} dilewati.",
            metadata: ['inserted' => $inserted, 'updated' => $updated, 'failed' => $failed]
        );

        return back()->with('success', "Impor harga selesai: {$inserted} baru, {$updated} diperbarui, {$failed} dilewati.");
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Device;
use App\Models\RepairComponent;
use App\Models\RepairServiceFee;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AdminRepairCostController extends Controller
{
    /**
     * Display repair cost calculation settings, labor fees, and calculation formula.
     */
    public function index(Request $request): Response
    {
        $serviceFees = RepairServiceFee::with('repairComponent')
            ->orderBy('repair_component_id')
            ->get();

        $components = RepairComponent::orderBy('name')->get();

        $brands = Device::select('brand')->distinct()->orderBy('brand')->pluck('brand');

        return Inertia::render('Admin/RepairCosts/Index', [
            'service_fees' => $serviceFees,
            'components' => $components,
            'brands' => $brands,
        ]);
    }

    /**
     * Store a technician labor fee benchmark.
     */
    public function storeFee(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'repair_component_id' => ['required', 'exists:repair_components,id'],
            'device_brand' => ['nullable', 'string', 'max:50'],
            'service_tier' => ['required', 'string', 'max:50'], // Standar, Express, Service Center
            'labor_fee_min' => ['required', 'integer', 'min:0'],
            'labor_fee_max' => ['required', 'integer', 'gte:labor_fee_min'],
            'description' => ['nullable', 'string'],
        ]);

        $fee = RepairServiceFee::create($validated);

        ActivityLog::log(
            action: 'store_service_fee',
            module: 'repair_cost',
            description: "Menambahkan standar biaya jasa teknisi: ID #{$fee->id}"
        );

        return back()->with('success', 'Standar biaya jasa teknisi berhasil disimpan.');
    }

    /**
     * Update an existing service fee benchmark.
     */
    public function updateFee(Request $request, RepairServiceFee $fee): RedirectResponse
    {
        $validated = $request->validate([
            'device_brand' => ['nullable', 'string', 'max:50'],
            'service_tier' => ['required', 'string', 'max:50'],
            'labor_fee_min' => ['required', 'integer', 'min:0'],
            'labor_fee_max' => ['required', 'integer', 'gte:labor_fee_min'],
            'description' => ['nullable', 'string'],
        ]);

        $fee->update($validated);

        ActivityLog::log(
            action: 'update_service_fee',
            module: 'repair_cost',
            description: "Memperbarui standar biaya jasa teknisi: ID #{$fee->id}"
        );

        return back()->with('success', 'Standar biaya jasa teknisi berhasil diperbarui.');
    }

    /**
     * Delete a service fee benchmark.
     */
    public function destroyFee(RepairServiceFee $fee): RedirectResponse
    {
        $fee->delete();

        ActivityLog::log(
            action: 'delete_service_fee',
            module: 'repair_cost',
            description: "Menghapus standar biaya jasa teknisi: ID #{$fee->id}"
        );

        return back()->with('success', 'Standar biaya jasa teknisi berhasil dihapus.');
    }
}

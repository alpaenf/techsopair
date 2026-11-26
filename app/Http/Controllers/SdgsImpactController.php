<?php

namespace App\Http\Controllers;

use App\Models\Diagnosis;
use App\Services\SdgsImpactService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SdgsImpactController extends Controller
{
    public function __construct(
        protected SdgsImpactService $impactService
    ) {}

    /**
     * Display the public SDGs Impact Dashboard.
     *
     * @param Request $request
     * @return Response
     */
    public function index(Request $request): Response
    {
        $includeDemo = $request->boolean('include_demo', true);
        $period = $request->input('period', 'all');

        $metrics = $this->impactService->getMetrics($includeDemo, $period);

        return Inertia::render('Impact/Index', [
            'metrics' => $metrics,
            'filters' => [
                'include_demo' => $includeDemo,
                'period' => $period,
            ],
        ]);
    }

    /**
     * Submit or update user post-repair confirmation outcome.
     *
     * @param Request $request
     * @param Diagnosis $diagnosis
     * @return RedirectResponse
     */
    public function storeConfirmation(Request $request, Diagnosis $diagnosis): RedirectResponse
    {
        // Ensure only the owner can submit confirmation
        if ($diagnosis->user_id !== $request->user()->id) {
            abort(403, 'Anda tidak memiliki hak untuk mengonfirmasi diagnosis ini.');
        }

        $validated = $request->validate([
            'is_repaired' => ['required', 'boolean'],
            'replaced_components' => ['nullable', 'array'],
            'replaced_components.*' => ['string', 'max:100'],
            'actual_cost' => ['required', 'numeric', 'min:0', 'max:50000000'],
            'is_still_in_use' => ['required', 'boolean'],
            'replacement_cancelled' => ['required', 'boolean'],
            'device_disposition' => ['required', 'string', 'in:active_daily,secondary_backup,recycled_ewaste,stored_unused,resold'],
            'technician_type' => ['nullable', 'string', 'in:independent_repair_shop,brand_service_center,diy_self_repair,other'],
            'rating' => ['nullable', 'integer', 'between:1,5'],
            'feedback_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $this->impactService->recordConfirmation($diagnosis, $validated, $request->user());

        return redirect()->back()->with('success', 'Konfirmasi hasil perbaikan berhasil disimpan! Terima kasih telah berkontribusi mencatat dampak keberlanjutan.');
    }
}

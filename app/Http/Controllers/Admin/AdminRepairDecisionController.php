<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\RepairDecisionRule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AdminRepairDecisionController extends Controller
{
    /**
     * Display Repair vs Replace decision rule settings.
     */
    public function index(Request $request): Response
    {
        $rules = RepairDecisionRule::orderBy('id')->get();

        return Inertia::render('Admin/RepairDecisions/Index', [
            'rules' => $rules,
        ]);
    }

    /**
     * Update decision rules.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'rules' => ['required', 'array'],
            'rules.*.rule_key' => ['required', 'string'],
            'rules.*.rule_value' => ['required'],
        ]);

        foreach ($validated['rules'] as $item) {
            RepairDecisionRule::where('rule_key', $item['rule_key'])
                ->update(['rule_value' => (string) $item['rule_value']]);
        }

        ActivityLog::log(
            action: 'update_decision_rules',
            module: 'system',
            description: 'Memperbarui aturan parameter keputusan Repair vs Replace'
        );

        return back()->with('success', 'Aturan keputusan Repair vs Replace berhasil diperbarui.');
    }
}

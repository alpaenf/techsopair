<?php

namespace App\Services;

use App\Models\Diagnosis;
use App\Models\RepairConfirmation;
use App\Models\RepairCost;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class SdgsImpactService
{
    /**
     * Standard metrics constants based on UN Global E-waste Monitor & Smartphone Life Cycle Assessment (LCA)
     */
    public const EWASTE_PER_DEVICE_KG = 0.175; // Average smartphone weight ~175 grams
    public const CO2E_AVOIDED_PER_DEVICE_KG = 58.0; // Carbon emissions avoided from not producing a new smartphone unit

    /**
     * Get aggregate SDG 12 & SDG 9 impact metrics.
     *
     * @param bool $includeDemo
     * @param string $period ('all', 'year', 'month')
     * @return array
     */
    public function getMetrics(bool $includeDemo = true, string $period = 'all'): array
    {
        $diagnosisQuery = Diagnosis::query();
        $confirmationQuery = RepairConfirmation::query();

        if (!$includeDemo) {
            $confirmationQuery->where('is_demo', false);
            $diagnosisQuery->where('is_simulation', false);
        }

        // Apply period filter
        if ($period === 'month') {
            $diagnosisQuery->where('created_at', '>=', Carbon::now()->subDays(30));
            $confirmationQuery->where('created_at', '>=', Carbon::now()->subDays(30));
        } elseif ($period === 'year') {
            $diagnosisQuery->where('created_at', '>=', Carbon::now()->subYear());
            $confirmationQuery->where('created_at', '>=', Carbon::now()->subYear());
        }

        $totalDiagnoses = $diagnosisQuery->count();

        // 1. AI Recommendation Breakdown
        $repairCount = RepairCost::whereHas('diagnosis', function ($q) use ($diagnosisQuery) {
            $q->mergeConstraintsFrom($diagnosisQuery);
        })->where('recommendation_type', 'repair')->count();

        $replaceCount = RepairCost::whereHas('diagnosis', function ($q) use ($diagnosisQuery) {
            $q->mergeConstraintsFrom($diagnosisQuery);
        })->where('recommendation_type', 'replace')->count();

        $furtherInspectionCount = RepairCost::whereHas('diagnosis', function ($q) use ($diagnosisQuery) {
            $q->mergeConstraintsFrom($diagnosisQuery);
        })->whereIn('recommendation_type', ['further_inspection', 'insufficient_data'])->count();

        // 2. Confirmed User Repair Outcomes (Distinct from AI recommendations)
        $confirmations = (clone $confirmationQuery)->with(['diagnosis.device', 'diagnosis.category'])->get();

        $totalConfirmed = $confirmations->count();
        $demoConfirmationsCount = $confirmations->where('is_demo', true)->count();
        $realConfirmationsCount = $confirmations->where('is_demo', false)->count();

        $repairedSuccessfully = $confirmations->where('is_repaired', true);
        $repairedCount = $repairedSuccessfully->count();

        $stillInUseCount = $confirmations->where('is_still_in_use', true)->count();
        $replacementCancelledCount = $confirmations->where('replacement_cancelled', true)->count();
        $directedToEwasteCount = $confirmations->where('device_disposition', 'recycled_ewaste')->count();

        // Financial savings calculation:
        // Sum of (device market value - actual repair cost) for users who cancelled replacing with a new device
        $totalSavings = 0;
        foreach ($repairedSuccessfully as $conf) {
            $marketValue = $conf->diagnosis?->device?->estimated_market_value ?? 0;
            $actualCost = $conf->actual_cost ?? 0;
            if ($marketValue > $actualCost) {
                $totalSavings += ($marketValue - $actualCost);
            }
        }

        // Environmental impact calculations (SDG 12.5)
        $ewastePreventedKg = round($repairedCount * self::EWASTE_PER_DEVICE_KG, 2);
        $co2eAvoidedKg = round($replacementCancelledCount * self::CO2E_AVOIDED_PER_DEVICE_KG, 1);

        // Category breakdown
        $categoryBreakdown = $confirmations->where('is_repaired', true)
            ->groupBy(fn($c) => $c->diagnosis?->category?->name ?? 'Lainnya')
            ->map(fn($group) => $group->count());

        // Brand breakdown
        $brandBreakdown = $confirmations->where('is_repaired', true)
            ->groupBy(fn($c) => $c->diagnosis?->device?->brand ?? 'Lainnya')
            ->map(fn($group) => $group->count());

        return [
            'period' => $period,
            'include_demo' => $includeDemo,
            'has_demo_data' => $demoConfirmationsCount > 0,
            'demo_confirmations_count' => $demoConfirmationsCount,
            'real_confirmations_count' => $realConfirmationsCount,
            'summary' => [
                'total_diagnoses' => $totalDiagnoses,
                'ai_recommendations' => [
                    'repair' => $repairCount,
                    'replace' => $replaceCount,
                    'further_inspection' => $furtherInspectionCount,
                ],
                'confirmed_outcomes' => [
                    'total_confirmed' => $totalConfirmed,
                    'repaired_successfully' => $repairedCount,
                    'still_in_use' => $stillInUseCount,
                    'replacement_cancelled' => $replacementCancelledCount,
                    'directed_to_ewaste' => $directedToEwasteCount,
                ],
                'environmental_impact' => [
                    'ewaste_prevented_kg' => $ewastePreventedKg,
                    'ewaste_prevented_grams' => (int) round($ewastePreventedKg * 1000),
                    'co2e_avoided_kg' => $co2eAvoidedKg,
                    'methodology_note' => 'Metodologi UN Global E-waste Monitor (bobot rata-rata gawai 175 gram) dan Smartphone LCA manufaktur baru (58 kg CO2e/unit tercegah).',
                ],
                'financial_impact' => [
                    'total_actual_savings' => $totalSavings,
                    'average_repair_cost' => $repairedCount > 0 ? (int) round($repairedSuccessfully->avg('actual_cost')) : 0,
                ],
            ],
            'breakdown' => [
                'by_category' => $categoryBreakdown,
                'by_brand' => $brandBreakdown,
            ],
            'recent_confirmations' => $confirmations->take(8)->map(fn($c) => [
                'id' => $c->id,
                'device_name' => ($c->diagnosis?->device?->brand ?? '') . ' ' . ($c->diagnosis?->device?->model ?? 'Smartphone'),
                'category' => $c->diagnosis?->category?->name ?? 'Kerusakan Fisik',
                'is_repaired' => $c->is_repaired,
                'replaced_components' => $c->replaced_components,
                'actual_cost' => $c->actual_cost,
                'is_still_in_use' => $c->is_still_in_use,
                'replacement_cancelled' => $c->replacement_cancelled,
                'technician_type' => $c->technician_type,
                'confirmed_at' => $c->confirmed_at ? $c->confirmed_at->format('d M Y') : $c->created_at->format('d M Y'),
                'is_demo' => $c->is_demo,
            ])->values(),
        ];
    }

    /**
     * Record a user's verified post-repair confirmation.
     *
     * @param Diagnosis $diagnosis
     * @param array $data
     * @param User $user
     * @return RepairConfirmation
     */
    public function recordConfirmation(Diagnosis $diagnosis, array $data, User $user): RepairConfirmation
    {
        return RepairConfirmation::updateOrCreate(
            ['diagnosis_id' => $diagnosis->id],
            [
                'user_id' => $user->id,
                'is_repaired' => (bool) ($data['is_repaired'] ?? true),
                'replaced_components' => $data['replaced_components'] ?? [],
                'actual_cost' => (int) ($data['actual_cost'] ?? 0),
                'is_still_in_use' => (bool) ($data['is_still_in_use'] ?? true),
                'replacement_cancelled' => (bool) ($data['replacement_cancelled'] ?? false),
                'device_disposition' => $data['device_disposition'] ?? 'active_daily',
                'technician_type' => $data['technician_type'] ?? 'independent_repair_shop',
                'rating' => isset($data['rating']) ? (int) $data['rating'] : null,
                'feedback_notes' => $data['feedback_notes'] ?? null,
                'is_demo' => false,
                'confirmed_at' => now(),
            ]
        );
    }
}

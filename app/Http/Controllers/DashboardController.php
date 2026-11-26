<?php

namespace App\Http\Controllers;

use App\Models\Diagnosis;
use App\Models\RepairConfirmation;
use App\Models\RepairGuide;
use App\Services\SdgsImpactService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    /**
     * Display the user dashboard with sustainable impact tracking.
     */
    public function index(Request $request): Response
    {
        $user = $request->user();

        $totalDiagnoses = Diagnosis::where('user_id', $user->id)->count();

        $recentDiagnoses = Diagnosis::where('user_id', $user->id)
            ->with(['device', 'category', 'repairCost', 'result', 'repairConfirmation'])
            ->latest()
            ->take(6)
            ->get();

        $recommendedRepairCount = Diagnosis::where('user_id', $user->id)
            ->whereHas('repairCost', function ($q) {
                $q->where('recommendation_type', 'repair');
            })
            ->count();

        $recommendedReplaceCount = Diagnosis::where('user_id', $user->id)
            ->whereHas('repairCost', function ($q) {
                $q->where('recommendation_type', 'replace');
            })
            ->count();

        $furtherInspectionCount = Diagnosis::where('user_id', $user->id)
            ->whereHas('repairCost', function ($q) {
                $q->whereIn('recommendation_type', ['further_inspection', 'insufficient_data']);
            })
            ->count();

        // User personal verified sustainability outcomes
        $userConfirmations = RepairConfirmation::where('user_id', $user->id)
            ->with(['diagnosis.device'])
            ->get();

        $userRepairedCount = $userConfirmations->where('is_repaired', true)->count();
        $userEwasteAvoidedGrams = (int) round($userRepairedCount * (SdgsImpactService::EWASTE_PER_DEVICE_KG * 1000));
        
        $userTotalSavings = 0;
        foreach ($userConfirmations->where('is_repaired', true) as $conf) {
            $mVal = $conf->diagnosis?->device?->estimated_market_value ?? 0;
            $actCost = $conf->actual_cost ?? 0;
            if ($mVal > $actCost) {
                $userTotalSavings += ($mVal - $actCost);
            }
        }

        $awaitingConfirmationCount = Diagnosis::where('user_id', $user->id)
            ->where('status', 'completed')
            ->doesntHave('repairConfirmation')
            ->count();

        $featuredGuides = RepairGuide::where('is_published', true)
            ->latest()
            ->take(2)
            ->get();

        return Inertia::render('Dashboard', [
            'stats' => [
                'total_diagnoses' => $totalDiagnoses,
                'recommended_repair' => $recommendedRepairCount,
                'recommended_replace' => $recommendedReplaceCount,
                'further_inspection' => $furtherInspectionCount,
                'user_repaired_count' => $userRepairedCount,
                'user_ewaste_avoided_grams' => $userEwasteAvoidedGrams,
                'user_total_savings' => $userTotalSavings,
                'awaiting_confirmation_count' => $awaitingConfirmationCount,
            ],
            'recentDiagnoses' => $recentDiagnoses,
            'featuredGuides' => $featuredGuides,
        ]);
    }
}


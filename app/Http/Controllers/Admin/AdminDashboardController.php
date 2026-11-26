<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DamageCategory;
use App\Models\Device;
use App\Models\Diagnosis;
use App\Models\RepairConfirmation;
use App\Models\RepairCost;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class AdminDashboardController extends Controller
{
    /**
     * Display the Admin Dashboard with real-time statistics and analytics.
     */
    public function index(Request $request): Response
    {
        // 1. Core Statistics
        $totalUsers = User::count();
        $totalDiagnoses = Diagnosis::count();
        $completedDiagnoses = Diagnosis::where('status', 'completed')->count();
        $failedDiagnoses = Diagnosis::where('status', 'failed')->count();
        $processingDiagnoses = Diagnosis::whereIn('status', ['pending', 'processing'])->count();

        $recommendationRepair = RepairCost::where('recommendation_type', 'repair')->count();
        $recommendationReplace = RepairCost::where('recommendation_type', 'replace')->count();
        $recommendationFurther = RepairCost::where('recommendation_type', 'further_inspection')->count();

        $confirmedRepairs = RepairConfirmation::where('is_repaired', true)->count();
        $stillInUseCount = RepairConfirmation::where('is_still_in_use', true)->count();

        // 2. Trend Diagnosis (Last 30 Days or by month)
        $isSqlite = DB::connection()->getDriverName() === 'sqlite';
        $periodExpr = $isSqlite ? "strftime('%Y-%m', created_at)" : "DATE_FORMAT(created_at, '%Y-%m')";

        $monthlyTrends = Diagnosis::select(
            DB::raw("{$periodExpr} as period"),
            DB::raw('COUNT(*) as total'),
            DB::raw("SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed")
        )
            ->groupBy('period')
            ->orderBy('period', 'desc')
            ->limit(6)
            ->get()
            ->reverse()
            ->values();

        // 3. Damage Categories Distribution
        $damageDistribution = DamageCategory::withCount('diagnoses')
            ->orderBy('diagnoses_count', 'desc')
            ->get()
            ->map(fn ($cat) => [
                'name' => $cat->name,
                'count' => $cat->diagnoses_count,
            ]);

        // 4. Suspected Components Distribution
        $suspectedComponents = RepairCost::select('component_name', DB::raw('COUNT(*) as count'))
            ->groupBy('component_name')
            ->orderBy('count', 'desc')
            ->limit(5)
            ->get();

        // 5. Recent Activity Stream
        $recentDiagnoses = Diagnosis::with(['user:id,name,email', 'device:id,brand,model', 'category:id,name', 'repairCost:id,diagnosis_id,recommendation_type,total_cost_min,total_cost_max'])
            ->latest()
            ->limit(7)
            ->get();

        $recentConfirmations = RepairConfirmation::with(['user:id,name,email', 'diagnosis.device:id,brand,model'])
            ->latest()
            ->limit(5)
            ->get();

        return Inertia::render('Admin/Dashboard', [
            'stats' => [
                'total_users' => $totalUsers,
                'total_diagnoses' => $totalDiagnoses,
                'completed_diagnoses' => $completedDiagnoses,
                'failed_diagnoses' => $failedDiagnoses,
                'processing_diagnoses' => $processingDiagnoses,
                'recommendation_repair' => $recommendationRepair,
                'recommendation_replace' => $recommendationReplace,
                'recommendation_further' => $recommendationFurther,
                'confirmed_repairs' => $confirmedRepairs,
                'still_in_use_count' => $stillInUseCount,
                'total_devices' => Device::count(),
            ],
            'trends' => $monthlyTrends,
            'damage_distribution' => $damageDistribution,
            'suspected_components' => $suspectedComponents,
            'recent_diagnoses' => $recentDiagnoses,
            'recent_confirmations' => $recentConfirmations,
        ]);
    }
}

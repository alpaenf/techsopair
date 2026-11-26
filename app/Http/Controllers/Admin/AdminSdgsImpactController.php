<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Diagnosis;
use App\Models\RepairConfirmation;
use App\Models\RepairCost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminSdgsImpactController extends Controller
{
    /**
     * Display SDG 12 Impact Monitoring dashboard.
     */
    public function index(Request $request): Response
    {
        $period = $request->input('period', 'all'); // 'all', '30_days', 'year'

        $confirmQuery = RepairConfirmation::query()->with(['user:id,name,email', 'diagnosis.device:id,brand,model']);
        $diagQuery = Diagnosis::query();

        if ($period === '30_days') {
            $confirmQuery->where('created_at', '>=', now()->subDays(30));
            $diagQuery->where('created_at', '>=', now()->subDays(30));
        } elseif ($period === 'year') {
            $confirmQuery->where('created_at', '>=', now()->startOfYear());
            $diagQuery->where('created_at', '>=', now()->startOfYear());
        }

        // Metrics: Recommendation Side vs Actual Confirmed Side
        $totalAnalyzed = (clone $diagQuery)->count();
        $recommendationRepair = RepairCost::where('recommendation_type', 'repair')->count();
        $recommendationReplace = RepairCost::where('recommendation_type', 'replace')->count();

        // Actual User Confirmed Impacts (Separated rigorously)
        $confirmedTotal = (clone $confirmQuery)->count();
        $confirmedRepaired = (clone $confirmQuery)->where('is_repaired', true)->count();
        $stillInUseCount = (clone $confirmQuery)->where('is_still_in_use', true)->count();
        $replacementCancelledCount = (clone $confirmQuery)->where('replacement_cancelled', true)->count();
        $recycledEwasteCount = (clone $confirmQuery)->where('device_disposition', 'recycled_ewaste')->count();

        // Calculated realistic e-waste prevented estimate (~185 grams average smartphone unit)
        $ewastePreventedKg = round(($confirmedRepaired * 0.185), 2);

        // Monthly Confirmation Trends
        $isSqlite = DB::connection()->getDriverName() === 'sqlite';
        $monthExpr = $isSqlite ? "strftime('%Y-%m', created_at)" : "DATE_FORMAT(created_at, '%Y-%m')";

        $monthlyTrends = RepairConfirmation::select(
            DB::raw("{$monthExpr} as month"),
            DB::raw("COUNT(*) as total_confirmations"),
            DB::raw("SUM(CASE WHEN is_repaired = 1 THEN 1 ELSE 0 END) as repaired_count"),
            DB::raw("SUM(CASE WHEN replacement_cancelled = 1 THEN 1 ELSE 0 END) as cancelled_replacements")
        )
            ->groupBy('month')
            ->orderBy('month', 'desc')
            ->limit(6)
            ->get()
            ->reverse()
            ->values();

        // Technician Type Distribution
        $technicianDistribution = RepairConfirmation::select('technician_type', DB::raw('COUNT(*) as total'))
            ->groupBy('technician_type')
            ->get();

        // Paginated confirmation list
        $confirmations = (clone $confirmQuery)->latest()->paginate(15)->withQueryString();

        return Inertia::render('Admin/Impact/Index', [
            'period' => $period,
            'metrics' => [
                'total_analyzed' => $totalAnalyzed,
                'recommendation_repair' => $recommendationRepair,
                'recommendation_replace' => $recommendationReplace,
                'confirmed_total' => $confirmedTotal,
                'confirmed_repaired' => $confirmedRepaired,
                'still_in_use' => $stillInUseCount,
                'replacement_cancelled' => $replacementCancelledCount,
                'recycled_ewaste' => $recycledEwasteCount,
                'ewaste_prevented_kg' => $ewastePreventedKg,
            ],
            'trends' => $monthlyTrends,
            'technician_distribution' => $technicianDistribution,
            'confirmations' => $confirmations,
        ]);
    }

    /**
     * Export SDG 12 Impact Report to CSV.
     */
    public function export(Request $request): StreamedResponse
    {
        ActivityLog::log('export_impact_report', 'impact', 'Mengunduh laporan dampak SDG 12 (CSV)');

        $confirmations = RepairConfirmation::with(['user:id,name,email', 'diagnosis.device:id,brand,model'])->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="laporan-dampak-sdg12-techsoepair-'.date('YmdHis').'.csv"',
        ];

        return response()->stream(function () use ($confirmations) {
            $handle = fopen('php://output', 'w');

            // Header Row
            fputcsv($handle, [
                'ID Konfirmasi',
                'ID Diagnosis',
                'Nama Pengguna',
                'Email',
                'Merek Gawai',
                'Model Gawai',
                'Status Perbaikan (1=Berhasil, 0=Tidak)',
                'Biaya Aktual (IDR)',
                'Masih Digunakan (1=Ya, 0=Tidak)',
                'Batal Ganti Gawai (1=Ya, 0=Tidak)',
                'Disposisi Gawai',
                'Tipe Teknisi',
                'Rating',
                'Tanggal Konfirmasi',
            ]);

            foreach ($confirmations as $c) {
                fputcsv($handle, [
                    $c->id,
                    $c->diagnosis_id,
                    $c->user?->name ?? 'Anonim',
                    $c->user?->email ?? '-',
                    $c->diagnosis?->device?->brand ?? '-',
                    $c->diagnosis?->device?->model ?? '-',
                    $c->is_repaired ? 1 : 0,
                    $c->actual_cost,
                    $c->is_still_in_use ? 1 : 0,
                    $c->replacement_cancelled ? 1 : 0,
                    $c->device_disposition,
                    $c->technician_type,
                    $c->rating ?? '-',
                    $c->created_at->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($handle);
        }, 200, $headers);
    }
}

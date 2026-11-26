<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\DamageCategory;
use App\Models\Diagnosis;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AdminDiagnosisController extends Controller
{
    /**
     * Display diagnosis list with filters & metrics.
     */
    public function index(Request $request): Response
    {
        $search = $request->input('search');
        $status = $request->input('status');
        $category = $request->input('category');
        $recommendation = $request->input('recommendation');

        $query = Diagnosis::query()
            ->with([
                'user:id,name,email',
                'device:id,brand,model',
                'category:id,name',
                'repairCost:id,diagnosis_id,recommendation_type,total_cost_min,total_cost_max',
                'repairConfirmation:id,diagnosis_id,is_repaired,actual_cost',
            ]);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"))
                    ->orWhereHas('device', fn ($d) => $d->where('model', 'like', "%{$search}%")->orWhere('brand', 'like', "%{$search}%"))
                    ->orWhere('id', $search);
            });
        }

        if ($status) {
            $query->where('status', $status);
        }

        if ($category) {
            $query->where('damage_category_id', $category);
        }

        if ($recommendation) {
            $query->whereHas('repairCost', fn ($rc) => $rc->where('recommendation_type', $recommendation));
        }

        $diagnoses = $query->latest()->paginate(15)->withQueryString();

        $categories = DamageCategory::select('id', 'name')->orderBy('name')->get();

        return Inertia::render('Admin/Diagnoses/Index', [
            'diagnoses' => $diagnoses,
            'filters' => [
                'search' => $search,
                'status' => $status,
                'category' => $category,
                'recommendation' => $recommendation,
            ],
            'categories' => $categories,
            'summary' => [
                'total' => Diagnosis::count(),
                'completed' => Diagnosis::where('status', 'completed')->count(),
                'processing' => Diagnosis::whereIn('status', ['pending', 'processing'])->count(),
                'failed' => Diagnosis::where('status', 'failed')->count(),
            ],
        ]);
    }

    /**
     * Display detailed diagnosis view for administrative audit and technical verification.
     */
    public function show(Diagnosis $diagnosis): Response
    {
        $diagnosis->load([
            'user:id,name,email,created_at',
            'device',
            'category',
            'symptoms',
            'images',
            'result',
            'repairCost',
            'repairConfirmation',
        ]);

        ActivityLog::log(
            action: 'view_diagnosis_detail',
            module: 'diagnosis',
            description: "Melihat detail diagnosis #{$diagnosis->id} milik {$diagnosis->user?->name}",
            metadata: ['diagnosis_id' => $diagnosis->id]
        );

        return Inertia::render('Admin/Diagnoses/Show', [
            'diagnosis' => $diagnosis,
        ]);
    }
}

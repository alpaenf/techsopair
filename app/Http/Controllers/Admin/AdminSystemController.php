<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Inertia\Inertia;
use Inertia\Response;

class AdminSystemController extends Controller
{
    /**
     * Display System Settings & Service Integrations health check.
     */
    public function settings(Request $request): Response
    {
        // 1. AI FastAPI Service Health Check
        $aiHealthUrl = config('services.ai_diagnosis.health_url', 'http://127.0.0.1:8001/health');
        $aiStatus = 'idle';
        $aiLatencyMs = null;

        try {
            $start = microtime(true);
            $response = Http::timeout(2)->get($aiHealthUrl);
            $aiLatencyMs = round((microtime(true) - $start) * 1000);
            $aiStatus = $response->successful() ? 'connected' : 'degraded';
        } catch (\Throwable $e) {
            $aiStatus = 'fallback_simulation';
        }

        // 2. Google Places / Maps Integration Status (Secure: without exposing actual key)
        $googleKey = config('services.google.places_key', env('GOOGLE_PLACES_API_KEY'));
        $googleMapsConfigured = ! empty($googleKey) && strlen($googleKey) > 10;

        // 3. System Environment Info
        $systemInfo = [
            'app_name' => config('app.name'),
            'app_env' => config('app.env'),
            'app_debug' => config('app.debug'),
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
            'database_driver' => config('database.default'),
            'server_time' => now()->toIso8601String(),
            'timezone' => config('app.timezone'),
        ];

        return Inertia::render('Admin/Settings/Index', [
            'ai_service' => [
                'endpoint' => $aiHealthUrl,
                'status' => $aiStatus,
                'latency_ms' => $aiLatencyMs,
                'model_name' => 'TechSoePair YOLOv8 Computer Vision',
                'mode' => $aiStatus === 'connected' ? 'FastAPI Python Engine' : 'Intelligent Fallback Simulation Mode',
            ],
            'google_maps' => [
                'configured' => $googleMapsConfigured,
                'provider' => 'Google Places API (New) / Maps SDK',
                'mode' => 'Dynamic Client Location Based (No Manual Directory Required)',
            ],
            'system_info' => $systemInfo,
        ]);
    }

    /**
     * Display Audit Activity Logs.
     */
    public function activityLogs(Request $request): Response
    {
        $search = $request->input('search');
        $module = $request->input('module');

        $query = ActivityLog::query()->with('user:id,name,email');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                    ->orWhere('action', 'like', "%{$search}%")
                    ->orWhere('ip_address', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"));
            });
        }

        if ($module) {
            $query->where('module', $module);
        }

        $logs = $query->latest('id')->paginate(20)->withQueryString();

        $modules = ActivityLog::select('module')->distinct()->pluck('module');

        return Inertia::render('Admin/ActivityLogs/Index', [
            'logs' => $logs,
            'filters' => [
                'search' => $search,
                'module' => $module,
            ],
            'modules' => $modules,
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDiagnosisRequest;
use App\Models\DamageCategory;
use App\Models\Device;
use App\Models\Diagnosis;
use App\Models\DiagnosisImage;
use App\Services\AiDiagnosisService;
use App\Services\RepairCostService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DiagnosisController extends Controller
{
    /**
     * Show the diagnosis submission form.
     */
    public function create(): Response
    {
        $devices = Device::where('is_active', true)
            ->orderBy('brand')
            ->orderBy('model')
            ->get();

        $categories = DamageCategory::with(['symptoms' => function ($q) {
            $q->orderBy('name');
        }])->get();

        $brands = Device::where('is_active', true)
            ->distinct()
            ->orderBy('brand')
            ->pluck('brand');

        return Inertia::render('Diagnosis/Create', [
            'devices' => $devices,
            'categories' => $categories,
            'brands' => $brands,
        ]);
    }

    /**
     * Store a newly created diagnosis and run the analysis engine.
     */
    public function store(
        StoreDiagnosisRequest $request,
        AiDiagnosisService $aiService,
        RepairCostService $costService
    ): RedirectResponse {
        $validated = $request->validated();
        $user = $request->user();

        // 0. Resolve or create custom/unlisted device if submitted by user
        $deviceId = $validated['device_id'] ?? null;
        if (!empty($validated['is_custom_device']) && !empty($validated['custom_brand']) && !empty($validated['custom_model'])) {
            $brand = trim($validated['custom_brand']);
            $model = trim($validated['custom_model']);

            $device = Device::firstOrCreate(
                [
                    'brand' => $brand,
                    'model' => $model,
                ],
                [
                    'estimated_market_value' => $validated['custom_market_value'] ?? 2500000,
                    'release_year' => $validated['custom_release_year'] ?? (int) date('Y'),
                    'is_active' => true,
                    'is_custom' => true,
                ]
            );

            $deviceId = $device->id;
        }

        // 1. Create Diagnosis record
        $diagnosis = Diagnosis::create([
            'user_id' => $user->id,
            'device_id' => $deviceId,
            'damage_category_id' => $validated['damage_category_id'],
            'description' => $validated['description'] ?? null,
            'status' => 'processing',
            'analysis_mode' => 'simulation',
            'is_simulation' => true,
        ]);

        // 2. Attach Symptoms
        $diagnosis->symptoms()->sync($validated['symptoms']);

        // 3. Process and securely store photos in private storage
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $extension = $file->getClientOriginalExtension();
                $safeFileName = Str::uuid() . '.' . $extension;
                $path = $file->storeAs('diagnoses', $safeFileName, 'local');

                DiagnosisImage::create([
                    'diagnosis_id' => $diagnosis->id,
                    'file_path' => $path,
                    'file_name' => $safeFileName,
                    'file_size' => $file->getSize(),
                    'mime_type' => $file->getClientMimeType(),
                ]);
            }
        }

        // 4. Run AI / Rule Analysis Engine
        $diagnosis->load(['device', 'category', 'symptoms', 'images']);
        $aiService->analyze($diagnosis);

        // 5. Calculate Cost Estimation and Repair vs Replace Decision
        $costService->calculate($diagnosis);

        // 6. Complete diagnosis status
        $diagnosis->update([
            'status' => 'completed',
        ]);

        return redirect()->route('diagnosis.show', $diagnosis->id)
            ->with('success', 'Diagnosis smartphone berhasil diproses! Hasil analisis awal dan estimasi biaya perbaikan kini siap ditinjau.');
    }

    /**
     * Display the diagnosis result.
     */
    public function show(Request $request, int $id): Response
    {
        $diagnosis = Diagnosis::with([
            'device.compatibleComponents.repairComponent',
            'device.compatibleComponents.prices.priceSource',
            'category',
            'symptoms',
            'images',
            'result',
            'repairCost',
            'repairConfirmation',
        ])->findOrFail($id);

        // Strict authorization: Only owner can view
        if ($diagnosis->user_id !== $request->user()->id) {
            abort(403, 'Anda tidak memiliki hak akses untuk melihat hasil diagnosis ini.');
        }

        return Inertia::render('Diagnosis/Show', [
            'diagnosis' => $diagnosis,
            'googleMapsConfig' => [
                'hasApiKey' => !empty(config('services.google.maps_api_key')),
            ],
        ]);
    }

    /**
     * Export printable / PDF diagnosis summary sheet.
     */
    public function exportPdf(Request $request, int $id)
    {
        $diagnosis = Diagnosis::with([
            'device',
            'category',
            'symptoms',
            'images',
            'result',
            'repairCost',
            'user',
        ])->findOrFail($id);

        if ($diagnosis->user_id !== $request->user()->id && !($request->user()->isAdmin())) {
            abort(403, 'Anda tidak memiliki hak akses untuk mencetak hasil diagnosis ini.');
        }

        return view('pdf.diagnosis-report', [
            'diagnosis' => $diagnosis,
        ]);
    }

    /**
     * Display diagnosis history for authenticated user.
     */
    public function history(Request $request): Response
    {
        $user = $request->user();
        $status = $request->query('status');
        $category = $request->query('category');

        $query = Diagnosis::where('user_id', $user->id)
            ->with(['device', 'category', 'repairCost', 'result']);

        if ($status) {
            $query->where('status', $status);
        }

        if ($category) {
            $query->whereHas('category', function ($q) use ($category) {
                $q->where('slug', $category);
            });
        }

        $diagnoses = $query->latest()->paginate(10)->withQueryString();
        $categories = DamageCategory::all();

        return Inertia::render('Diagnosis/History', [
            'diagnoses' => $diagnoses,
            'categories' => $categories,
            'selectedStatus' => $status ?? '',
            'selectedCategory' => $category ?? '',
        ]);
    }

    /**
     * Securely serve diagnosis photo from private disk.
     */
    public function serveImage(Request $request, int $imageId): BinaryFileResponse
    {
        $image = DiagnosisImage::with('diagnosis')->findOrFail($imageId);

        // Strict ownership check
        if ($image->diagnosis->user_id !== $request->user()->id) {
            abort(403, 'Akses gambar ditolak.');
        }

        if (!Storage::disk('local')->exists($image->file_path)) {
            abort(404, 'File gambar tidak ditemukan.');
        }

        $filePath = Storage::disk('local')->path($image->file_path);

        return response()->file($filePath, [
            'Content-Type' => $image->mime_type,
            'Cache-Control' => 'private, max-age=86400',
        ]);
    }
}

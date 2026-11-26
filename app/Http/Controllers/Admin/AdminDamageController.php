<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\DamageCategory;
use App\Models\RepairComponent;
use App\Models\Symptom;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class AdminDamageController extends Controller
{
    /**
     * Display categories, symptoms, and component mapping.
     */
    public function index(Request $request): Response
    {
        $categories = DamageCategory::with(['symptoms', 'repairComponents'])
            ->withCount(['diagnoses', 'symptoms'])
            ->get();

        $allComponents = RepairComponent::orderBy('name')->get();

        return Inertia::render('Admin/Damages/Index', [
            'categories' => $categories,
            'all_components' => $allComponents,
        ]);
    }

    /**
     * Store a new damage category.
     */
    public function storeCategory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'icon' => ['nullable', 'string', 'max:50'],
        ]);

        $slug = Str::slug($validated['name']);

        $category = DamageCategory::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'icon' => $validated['icon'] ?? 'Smartphone',
        ]);

        ActivityLog::log('create_category', 'damage', "Menambahkan kategori kerusakan: {$category->name}");

        return back()->with('success', "Kategori kerusakan {$category->name} berhasil dibuat.");
    }

    /**
     * Update an existing damage category.
     */
    public function updateCategory(Request $request, DamageCategory $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'icon' => ['nullable', 'string', 'max:50'],
        ]);

        $category->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'icon' => $validated['icon'] ?? $category->icon,
        ]);

        ActivityLog::log('update_category', 'damage', "Memperbarui kategori kerusakan: {$category->name}");

        return back()->with('success', "Kategori kerusakan {$category->name} berhasil diperbarui.");
    }

    /**
     * Delete a category.
     */
    public function destroyCategory(DamageCategory $category): RedirectResponse
    {
        if ($category->diagnoses()->exists()) {
            return back()->with('error', "Kategori {$category->name} tidak dapat dihapus karena telah digunakan pada diagnosis aktif.");
        }

        $name = $category->name;
        $category->delete();

        ActivityLog::log('delete_category', 'damage', "Menghapus kategori kerusakan: {$name}");

        return back()->with('success', "Kategori kerusakan {$name} berhasil dihapus.");
    }

    /**
     * Store a new symptom.
     */
    public function storeSymptom(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'damage_category_id' => ['required', 'exists:damage_categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $symptom = Symptom::create($validated);

        ActivityLog::log('create_symptom', 'damage', "Menambahkan gejala kerusakan: {$symptom->name}");

        return back()->with('success', "Gejala {$symptom->name} berhasil ditambahkan.");
    }

    /**
     * Update a symptom.
     */
    public function updateSymptom(Request $request, Symptom $symptom): RedirectResponse
    {
        $validated = $request->validate([
            'damage_category_id' => ['required', 'exists:damage_categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $symptom->update($validated);

        ActivityLog::log('update_symptom', 'damage', "Memperbarui gejala kerusakan: {$symptom->name}");

        return back()->with('success', "Gejala {$symptom->name} berhasil diperbarui.");
    }

    /**
     * Delete a symptom.
     */
    public function destroySymptom(Symptom $symptom): RedirectResponse
    {
        $name = $symptom->name;
        $symptom->delete();

        ActivityLog::log('delete_symptom', 'damage', "Menghapus gejala kerusakan: {$name}");

        return back()->with('success', "Gejala {$name} berhasil dihapus.");
    }
}

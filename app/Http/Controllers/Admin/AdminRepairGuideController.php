<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\DamageCategory;
use App\Models\RepairGuide;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class AdminRepairGuideController extends Controller
{
    /**
     * Display repair guides.
     */
    public function index(Request $request): Response
    {
        $search = $request->input('search');
        $category = $request->input('category');

        $query = RepairGuide::query()->with('damageCategory');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('summary', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            });
        }

        if ($category) {
            $query->where('category', $category);
        }

        $guides = $query->latest()->paginate(10)->withQueryString();

        $damageCategories = DamageCategory::select('id', 'name')->orderBy('name')->get();

        return Inertia::render('Admin/Guides/Index', [
            'guides' => $guides,
            'filters' => [
                'search' => $search,
                'category' => $category,
            ],
            'damage_categories' => $damageCategories,
        ]);
    }

    /**
     * Store new guide.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'damage_category_id' => ['nullable', 'exists:damage_categories,id'],
            'category' => ['required', 'string', 'max:100'],
            'summary' => ['required', 'string'],
            'content' => ['required', 'string'],
            'reading_time' => ['required', 'integer', 'min:1'],
            'is_published' => ['boolean'],
        ]);

        $slug = Str::slug($validated['title']);
        // Ensure slug is unique
        $originalSlug = $slug;
        $counter = 1;
        while (RepairGuide::where('slug', $slug)->exists()) {
            $slug = "{$originalSlug}-{$counter}";
            $counter++;
        }

        $guide = RepairGuide::create([
            ...$validated,
            'slug' => $slug,
            'is_published' => $validated['is_published'] ?? true,
        ]);

        ActivityLog::log(
            action: 'create_guide',
            module: 'guide',
            description: "Menambahkan panduan perbaikan: {$guide->title}",
            metadata: ['guide_id' => $guide->id]
        );

        return back()->with('success', "Panduan perbaikan '{$guide->title}' berhasil dibuat.");
    }

    /**
     * Update guide.
     */
    public function update(Request $request, RepairGuide $guide): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'damage_category_id' => ['nullable', 'exists:damage_categories,id'],
            'category' => ['required', 'string', 'max:100'],
            'summary' => ['required', 'string'],
            'content' => ['required', 'string'],
            'reading_time' => ['required', 'integer', 'min:1'],
            'is_published' => ['boolean'],
        ]);

        $guide->update($validated);

        ActivityLog::log(
            action: 'update_guide',
            module: 'guide',
            description: "Memperbarui panduan perbaikan: {$guide->title}",
            metadata: ['guide_id' => $guide->id]
        );

        return back()->with('success', "Panduan perbaikan '{$guide->title}' berhasil diperbarui.");
    }

    /**
     * Delete guide.
     */
    public function destroy(RepairGuide $guide): RedirectResponse
    {
        $title = $guide->title;
        $guide->delete();

        ActivityLog::log(
            action: 'delete_guide',
            module: 'guide',
            description: "Menghapus panduan perbaikan: {$title}"
        );

        return back()->with('success', "Panduan '{$title}' berhasil dihapus.");
    }
}

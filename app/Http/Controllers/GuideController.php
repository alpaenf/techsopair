<?php

namespace App\Http\Controllers;

use App\Models\RepairGuide;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class GuideController extends Controller
{
    /**
     * Display a listing of repair guides.
     */
    public function index(Request $request): Response
    {
        $category = $request->query('category');
        $search = $request->query('search');

        $query = RepairGuide::where('is_published', true);

        if ($category && $category !== 'Semua') {
            $query->where('category', $category);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                    ->orWhere('summary', 'like', '%' . $search . '%');
            });
        }

        $guides = $query->latest()->paginate(9)->withQueryString();

        $categories = [
            'Semua',
            'Layar',
            'Baterai',
            'Kamera',
            'Port Charger',
            'Umum',
        ];

        return Inertia::render('Guides/Index', [
            'guides' => $guides,
            'categories' => $categories,
            'selectedCategory' => $category ?? 'Semua',
            'search' => $search ?? '',
        ]);
    }

    /**
     * Display the specified repair guide.
     */
    public function show(string $slug): Response
    {
        $guide = RepairGuide::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        $relatedGuides = RepairGuide::where('is_published', true)
            ->where('id', '!=', $guide->id)
            ->where('category', $guide->category)
            ->take(3)
            ->get();

        if ($relatedGuides->isEmpty()) {
            $relatedGuides = RepairGuide::where('is_published', true)
                ->where('id', '!=', $guide->id)
                ->latest()
                ->take(3)
                ->get();
        }

        return Inertia::render('Guides/Show', [
            'guide' => $guide,
            'relatedGuides' => $relatedGuides,
        ]);
    }
}

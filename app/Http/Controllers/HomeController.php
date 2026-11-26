<?php

namespace App\Http\Controllers;

use App\Models\DamageCategory;
use App\Models\Device;
use App\Models\RepairGuide;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    /**
     * Display the public landing page.
     */
    public function index(): Response
    {
        $categories = DamageCategory::withCount('symptoms')->get();
        $deviceBrands = Device::distinct()->pluck('brand');
        $featuredGuides = RepairGuide::where('is_published', true)
            ->latest()
            ->take(3)
            ->get();

        return Inertia::render('Welcome', [
            'categories' => $categories,
            'deviceBrands' => $deviceBrands,
            'featuredGuides' => $featuredGuides,
            'deviceCount' => Device::count(),
        ]);
    }

    /**
     * Display the About page.
     */
    public function about(): Response
    {
        return Inertia::render('About');
    }
}

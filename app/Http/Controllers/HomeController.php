<?php

namespace App\Http\Controllers;

use App\Models\Nursery;
use App\Models\Plant;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $featuredNurseries = Nursery::withCount('plants')
            ->whereNotNull('user_id')
            ->having('plants_count', '>', 0)
            ->orderByDesc('plants_count')
            ->take(3)
            ->get();

        $trendingPlants = Plant::with('nursery')
            ->whereHas('nursery', fn ($query) => $query->whereNotNull('user_id'))
            ->latest()
            ->take(6)
            ->get();

        return view('home', compact('featuredNurseries', 'trendingPlants'));
    }
}

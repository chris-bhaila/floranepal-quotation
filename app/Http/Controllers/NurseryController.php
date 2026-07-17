<?php

namespace App\Http\Controllers;

use App\Models\Nursery;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NurseryController extends Controller
{
    private const PER_PAGE = 9;

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $nurseries = Nursery::withCount('plants')
            // Thumbnail source for the listing card — only the first plant
            // that actually has an image, so the view can fall back to the
            // icon placeholder without checking every plant per nursery.
            ->with(['plants' => fn ($query) => $query->whereNotNull('image')->orderBy('id')->limit(1)])
            ->whereNotNull('user_id')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('location', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(self::PER_PAGE)
            ->withQueryString();

        return view('nurseries.index', compact('nurseries', 'search'));
    }

    public function show(Nursery $nursery): View
    {
        $nursery->load('plants');

        return view('nurseries.show', compact('nursery'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Plant;
use Illuminate\View\View;

class PlantController extends Controller
{
    public function show(Plant $plant): View
    {
        $plant->load('nursery');

        return view('plants.show', compact('plant'));
    }
}

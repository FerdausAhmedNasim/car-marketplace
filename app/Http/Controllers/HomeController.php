<?php

namespace App\Http\Controllers;

use App\Models\Car;

class HomeController extends Controller
{
    public function home()
    {
        $featuredCars = Car::with('primaryImage')
            ->where('status', 'available')
            ->latest()
            ->limit(8)
            ->get();

        return view('home', compact('featuredCars'));
    }
}
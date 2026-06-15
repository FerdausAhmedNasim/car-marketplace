<?php

// app/Http/Controllers/CarController.php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\CarImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CarController extends Controller
{
    public function index(Request $request)
    {
        $cars = Car::with('primaryImage')
            ->filter($request->only(['brand', 'fuel_type', 'min_price', 'max_price', 'search']))
            ->where('status', 'available')
            ->latest()
            ->paginate(12);

        $brands = Car::distinct()->pluck('brand');

        return view('cars.index', compact('cars', 'brands'));
    }

    public function show(Car $car)
    {
        $car->load('images', 'user');
        $related = Car::where('brand', $car->brand)
            ->where('id', '!=', $car->id)
            ->limit(4)
            ->get();

        return view('cars.show', compact('car', 'related'));
    }

    public function create()
    {
        return view('cars.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'brand' => 'required|string',
            'model' => 'required|string',
            'year' => 'required|integer|min:1980|max:' . (date('Y') + 1),
            'price' => 'required|numeric|min:0',
            'fuel_type' => 'required|in:Petrol,Diesel,Electric,Hybrid',
            'transmission' => 'required|in:Manual,Automatic',
            'mileage' => 'required|integer|min:0',
            'condition' => 'required|in:New,Used',
            'description' => 'nullable|string',
            'location' => 'nullable|string',
            'images.*' => 'image|max:2048',
        ]);

        $validated['user_id'] = auth()->id();
        $car = Car::create($validated);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('cars', 'public');
                CarImage::create([
                    'car_id' => $car->id,
                    'image_path' => $path,
                    'is_primary' => $index === 0,
                ]);
            }
        }

        return redirect()->route('cars.show', $car)->with('success', 'গাড়ি সফলভাবে যুক্ত হয়েছে।');
    }

    public function edit(Car $car)
    {
        $this->authorize('update', $car);
        return view('cars.edit', compact('car'));
    }

    public function update(Request $request, Car $car)
    {
        $this->authorize('update', $car);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'brand' => 'required|string',
            'model' => 'required|string',
            'year' => 'required|integer',
            'price' => 'required|numeric|min:0',
            'fuel_type' => 'required|in:Petrol,Diesel,Electric,Hybrid',
            'transmission' => 'required|in:Manual,Automatic',
            'mileage' => 'required|integer|min:0',
            'condition' => 'required|in:New,Used',
            'description' => 'nullable|string',
            'location' => 'nullable|string',
            'status' => 'required|in:available,sold,pending',
        ]);

        $car->update($validated);

        return redirect()->route('cars.show', $car)->with('success', 'গাড়ির তথ্য আপডেট হয়েছে।');
    }

    public function destroy(Car $car)
    {
        $this->authorize('delete', $car);

        foreach ($car->images as $image) {
            Storage::disk('public')->delete($image->image_path);
        }

        $car->delete();

        return redirect()->route('cars.index')->with('success', 'গাড়ি ডিলিট করা হয়েছে।');
    }

    public function myListings()
    {
        $cars = Car::where('user_id', auth()->id())->latest()->paginate(10);
        return view('cars.my-listings', compact('cars'));
    }
};
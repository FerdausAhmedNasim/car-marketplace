<?php

// app/Http/Controllers/InquiryController.php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Inquiry;
use Illuminate\Http\Request;

class InquiryController extends Controller
{
    public function store(Request $request, Car $car)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:20',
            'message' => 'nullable|string',
        ]);

        $validated['car_id'] = $car->id;
        $validated['user_id'] = auth()->id();

        Inquiry::create($validated);

        return back()->with('success', 'আপনার অনুরোধ পাঠানো হয়েছে। বিক্রেতা শীঘ্রই যোগাযোগ করবে।');
    }
}

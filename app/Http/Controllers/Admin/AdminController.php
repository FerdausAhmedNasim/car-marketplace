<?php
// app/Http/Controllers/Admin/AdminController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\Inquiry;
use App\Models\User;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_cars' => Car::count(),
            'available_cars' => Car::where('status', 'available')->count(),
            'sold_cars' => Car::where('status', 'sold')->count(),
            'total_users' => User::count(),
            'total_inquiries' => Inquiry::count(),
            'pending_inquiries' => Inquiry::where('status', 'pending')->count(),
        ];

        $recentCars = Car::latest()->limit(5)->get();
        $recentInquiries = Inquiry::with('car')->latest()->limit(5)->get();

        return view('admin.dashboard', compact('stats', 'recentCars', 'recentInquiries'));
    }

    public function cars()
    {
        $cars = Car::with('user')->latest()->paginate(15);
        return view('admin.cars.index', compact('cars'));
    }

    public function updateCarStatus(Request $request, Car $car)
    {
        $car->update(['status' => $request->status]);
        return back()->with('success', 'স্ট্যাটাস আপডেট হয়েছে।');
    }

    public function users()
    {
        $users = User::latest()->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    public function inquiries()
    {
        $inquiries = Inquiry::with('car')->latest()->paginate(15);
        return view('admin.inquiries.index', compact('inquiries'));
    }
};
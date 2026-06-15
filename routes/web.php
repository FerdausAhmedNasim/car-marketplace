<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\CarController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\ProfileController;
use App\Models\Car;
use App\Models\Inquiry;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', [CarController::class, 'index'])->name('home');
Route::get('/', [HomeController::class, 'home'])->name('home');
Route::get('/cars', [CarController::class, 'index'])->name('cars.index');
Route::get('/cars/{car}', [CarController::class, 'show'])->name('cars.show');

Route::middleware('auth')->group(function () {
    Route::get('/cars/create', [CarController::class, 'create'])->name('cars.create');
    Route::post('/cars', [CarController::class, 'store'])->name('cars.store');
    Route::get('/cars/{car}/edit', [CarController::class, 'edit'])->name('cars.edit');
    Route::put('/cars/{car}', [CarController::class, 'update'])->name('cars.update');
    Route::delete('/cars/{car}', [CarController::class, 'destroy'])->name('cars.destroy');
    Route::get('/my-listings', [CarController::class, 'myListings'])->name('cars.my-listings');
    Route::post('/cars/{car}/inquiry', [InquiryController::class, 'store'])->name('inquiries.store');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/cars', [AdminController::class, 'cars'])->name('cars');
    Route::patch('/cars/{car}/status', [AdminController::class, 'updateCarStatus'])->name('cars.update-status');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::get('/inquiries', [AdminController::class, 'inquiries'])->name('inquiries');
});

Route::get('/dashboard', function () {

    $stats = [
        'total_cars'     => Car::count(),
        'available_cars' => Car::where('status', 'available')->count(),
        'sold_cars'      => Car::where('status', 'sold')->count(),
        'total_users'    => User::count(),
    ];

    $recentCars = Car::latest()->take(5)->get();

    $recentInquiries = Inquiry::with('car')
        ->latest()
        ->take(5)
        ->get();

    return view('dashboard', compact(
        'stats',
        'recentCars',
        'recentInquiries'
    ));

})->middleware(['auth', 'verified'])->name('dashboard');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

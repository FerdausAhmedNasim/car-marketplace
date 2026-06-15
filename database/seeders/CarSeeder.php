<?php
// database/seeders/CarSeeder.php

namespace Database\Seeders;

use App\Models\Car;
use App\Models\User;
use Illuminate\Database\Seeder;

class CarSeeder extends Seeder
{
    public function run(): void
    {
        $seller = User::where('email', 'seller@carhubbd.com')->first();

        $cars = [
            [
                'title' => 'Toyota Corolla Axio - Excellent Condition',
                'brand' => 'Toyota',
                'model' => 'Corolla Axio',
                'year' => 2018,
                'price' => 1850000,
                'fuel_type' => 'Hybrid',
                'transmission' => 'Automatic',
                'mileage' => 45000,
                'condition' => 'Used',
                'location' => 'Dhaka',
                'description' => 'Well-maintained vehicle with no accident history and complete service records.',
            ],
            [
                'title' => 'Toyota Premio - Low Mileage',
                'brand' => 'Toyota',
                'model' => 'Premio',
                'year' => 2017,
                'price' => 2150000,
                'fuel_type' => 'Petrol',
                'transmission' => 'Automatic',
                'mileage' => 38000,
                'condition' => 'Used',
                'location' => 'Chattogram',
                'description' => 'Premio G Package with sunroof, imported in excellent condition.',
            ],
            [
                'title' => 'Honda Vezel Hybrid 2020',
                'brand' => 'Honda',
                'model' => 'Vezel',
                'year' => 2020,
                'price' => 3200000,
                'fuel_type' => 'Hybrid',
                'transmission' => 'Automatic',
                'mileage' => 22000,
                'condition' => 'Used',
                'location' => 'Dhaka',
                'description' => 'Like-new condition with full options and premium features.',
            ],
            [
                'title' => 'Nissan X-Trail 2019',
                'brand' => 'Nissan',
                'model' => 'X-Trail',
                'year' => 2019,
                'price' => 3850000,
                'fuel_type' => 'Petrol',
                'transmission' => 'Automatic',
                'mileage' => 30000,
                'condition' => 'Used',
                'location' => 'Sylhet',
                'description' => '7-seater SUV, perfect for families, equipped with four-wheel drive.',
            ],
            [
                'title' => 'Mitsubishi Pajero Sport',
                'brand' => 'Mitsubishi',
                'model' => 'Pajero Sport',
                'year' => 2021,
                'price' => 6500000,
                'fuel_type' => 'Diesel',
                'transmission' => 'Automatic',
                'mileage' => 15000,
                'condition' => 'Used',
                'location' => 'Dhaka',
                'description' => 'Top-spec model with leather seats, sunroof, and premium features.',
            ],
            [
                'title' => 'Toyota Hilux Revo 2022',
                'brand' => 'Toyota',
                'model' => 'Hilux Revo',
                'year' => 2022,
                'price' => 5800000,
                'fuel_type' => 'Diesel',
                'transmission' => 'Manual',
                'mileage' => 8000,
                'condition' => 'New',
                'location' => 'Dhaka',
                'description' => 'Almost brand new vehicle with very low mileage.',
            ],
            [
                'title' => 'Suzuki Swift 2019',
                'brand' => 'Suzuki',
                'model' => 'Swift',
                'year' => 2019,
                'price' => 1450000,
                'fuel_type' => 'Petrol',
                'transmission' => 'Automatic',
                'mileage' => 28000,
                'condition' => 'Used',
                'location' => 'Rajshahi',
                'description' => 'Fuel-efficient hatchback, ideal for small families and city driving.',
            ],
            [
                'title' => 'BMW X5 2020 - Luxury SUV',
                'brand' => 'BMW',
                'model' => 'X5',
                'year' => 2020,
                'price' => 12500000,
                'fuel_type' => 'Petrol',
                'transmission' => 'Automatic',
                'mileage' => 18000,
                'condition' => 'Used',
                'location' => 'Dhaka',
                'description' => 'Premium luxury SUV with executive package and full-feature configuration.',
            ],
        ];

        foreach ($cars as $car) {
            Car::create(array_merge($car, [
                'user_id' => $seller->id,
                'status' => 'available',
            ]));
        }
    }
}
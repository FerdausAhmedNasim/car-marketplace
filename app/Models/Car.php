<?php

// app/Models/Car.php
namespace App\Models;

use App\Models\CarImage;
use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    protected $fillable = [
        'user_id', 'title', 'brand', 'model', 'year', 'price',
        'fuel_type', 'transmission', 'mileage', 'condition',
        'description', 'location', 'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function images()
    {
        return $this->hasMany(CarImage::class);
    }

    public function primaryImage()
    {
        return $this->hasOne(CarImage::class)->where('is_primary', true);
    }

    public function inquiries()
    {
        return $this->hasMany(Inquiry::class);
    }

    // Filter scopes
    public function scopeFilter($query, array $filters)
    {
        $query->when($filters['brand'] ?? null, fn($q, $brand) => $q->where('brand', $brand));
        $query->when($filters['fuel_type'] ?? null, fn($q, $fuel) => $q->where('fuel_type', $fuel));
        $query->when($filters['min_price'] ?? null, fn($q, $min) => $q->where('price', '>=', $min));
        $query->when($filters['max_price'] ?? null, fn($q, $max) => $q->where('price', '<=', $max));
        $query->when($filters['search'] ?? null, fn($q, $s) => $q->where(function($q2) use ($s) {
            $q2->where('title', 'like', "%{$s}%")
               ->orWhere('brand', 'like', "%{$s}%")
               ->orWhere('model', 'like', "%{$s}%");
        }));
        return $query;
    }
}
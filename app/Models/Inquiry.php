<?php

// app/Models/Inquiry.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    protected $fillable = ['car_id', 'user_id', 'name', 'email', 'phone', 'message', 'status'];

    public function car()
    {
        return $this->belongsTo(Car::class);
    }
};
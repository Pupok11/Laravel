<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable('name', 'description', 'image')]

class Room extends Model
{
    public function bookings() {
        return $this->hasMany(Booking::class);
    }
}

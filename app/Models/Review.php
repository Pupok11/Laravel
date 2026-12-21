<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['content'])]
class Review extends Model
{
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}

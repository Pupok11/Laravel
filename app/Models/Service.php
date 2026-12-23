<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = ['name', 'price', 'duration_minutes'];

    public function masters()
    {
        return $this->belongsToMany(User::class, 'master_service')->withTimestamps();
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }
}

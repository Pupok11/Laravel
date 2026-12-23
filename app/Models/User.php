<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $fillable = ['login', 'full_name', 'phone', 'email', 'password', 'role', 'is_active'];

    use HasFactory;

    protected $hidden = ['password', 'remember_token'];

    protected $casts = ['password' => 'hashed', 'is_active' => 'boolean'];

    public function home()
    {
        return match ($this->role) {
            'admin' => '/admin/applications','master' => '/master/applications',default => '/applications'
        };
    }

    public function services()
    {
        return $this->belongsToMany(Service::class, 'master_service')->withTimestamps();
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    public function cars()
    {
        return $this->hasMany(Car::class);
    }

    public function assigned()
    {
        return $this->hasMany(Application::class, 'master_id');
    }
}

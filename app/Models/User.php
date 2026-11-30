<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'organization_name',
        'permit_number',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function organizedConcerts()
    {
        return $this->hasMany(Concert::class, 'user_id');
    }

    public function assignedConcerts()
    {
        return $this->belongsToMany(Concert::class, 'concert_scanners');
    }
}

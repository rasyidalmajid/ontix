<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Concert extends Model
{
    protected $guarded = ['id'];

    public function organizer()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scanners()
    {
        return $this->belongsToMany(User::class, 'concert_scanners');
    }

    public function ticketTiers()
    {
        return $this->hasMany(TicketTier::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'name',
        'note',
        'event_date',
        'is_active',
    ];

    public function eventDetails()
    {
        return $this->hasMany(EventDetail::class);
    }
}

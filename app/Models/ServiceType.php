<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceType extends Model
{
    protected $fillable = [
        'name',
        'note',
        'is_active',
    ];

    public function eventDetails()
    {
        return $this->hasMany(EventDetail::class);
    }
}

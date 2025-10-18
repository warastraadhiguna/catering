<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventEquipmentDetail extends Model
{
    protected $fillable = [
        'event_detail_id',
        'equipment_id',
        'note',
        'quantity',
        'is_checked'
    ];

    protected $casts = [
        'is_checked' => 'boolean',
    ];

    public function eventDetail()
    {
        return $this->belongsTo(EventDetail::class);
    }

    public function equipment()
    {
        return $this->belongsTo(Equipment::class);
    }
}

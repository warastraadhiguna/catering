<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EquipmentSet extends Model
{
    protected $fillable = [
        'equipment_id',
        'service_type_id',
        'default_quantity'
    ];

    public function equipment()
    {
        return $this->belongsTo(Equipment::class);
    }

    public function serviceType()
    {
        return $this->belongsTo(ServiceType::class);
    }
}

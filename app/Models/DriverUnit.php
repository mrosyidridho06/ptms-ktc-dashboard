<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DriverUnit extends Model
{
    protected $table = 'driver_units';

    protected $fillable = [
        'name', 'shift', 'unit_id'
    ];
    
    public function unit()
    {
        return $this->belongsTo(Unit::class, 'unit_id');
    }

    public function shift()
    {
        return $this->belongsTo(Shift::class, 'shift');
    }
}

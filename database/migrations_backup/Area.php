<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Area extends Model
{
    protected $fillable = [
        'name',
        'disposal_id',
        'distance',
        'front_loading',
    ];

    protected $appends = [
        'disposal_name', 'is_deleteable'
    ];

    public function disposal()
    {
        return $this->belongsTo(Disposal::class, 'disposal_id');
    }

    public function units()
    {
        return $this->hasMany(Unit::class, 'area_id');
    }
    
    public function getDisposalNameAttribute()
    {
        return $this->disposal->name;
    }

    public function getIsDeleteableAttribute()
    {
        return !$this->units()->exists();
    }
}

<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class UnitHouler extends Model
{
    public $incrementing = false;
    protected $fillable = [
        'id', 'model_id', 'bcm', 'hourmeter', 'kilometer'
    ];

    public function model()
    {
        return $this->belongsTo(UnitModel::class)->where('category', 'houler');
    }
    
    public function tags()
    {
        return $this->hasMany(UnitHoulerTag::class, 'houler_id');
    }

    public function createSync(array $attributes, bool $sync = true)
    {
        $this->fill($attributes);
        
    }

    public function updateSync(array $attributes, bool $sync = true)
    {
        
    }

    public function deleteSync(bool $sync = true)
    {
        
    }
}

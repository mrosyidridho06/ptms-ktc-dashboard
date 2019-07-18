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

    public function disposal()
    {
        return $this->belongsTo(Disposal::class, 'disposal_id');
    }
}

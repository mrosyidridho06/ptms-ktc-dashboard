<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductivityProblem extends Model
{
    protected $fillable = [
        'houler_id',
        'hour_awal',
        'hour_akhir',
        'problem_id',
        'note',
        'shift'
    ];
    
    public function problem()
    {
        return $this->belongsTo(Problem::class);
    }

    public function setupunits()
    {
        return $this->belongsTo(SetupUnit::class, 'setup_unit_id');
    }
    
    public function scopeFilters($query, $request)
    {
        $filters = collect($request->filters)->filter(function($d){return !empty($d);})->toArray();
        
        if(isset($filters['shift'])){
            $query = $query->where('shift', $filters['shift']);
        }
        
        if(isset($filters['date'])){
            $query = $query->whereDate('created_at', \Carbon\Carbon::parse($filters['date']));
        }

        return $query;
    }
    
    public static function boot()
    {
        parent::boot();

        static::creating(function($model){
            $model->shift = get_shift()->name;            
        });
    }
}

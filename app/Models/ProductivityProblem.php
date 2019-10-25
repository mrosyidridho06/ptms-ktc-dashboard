<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductivityProblem extends Model
{
    protected $fillable = [
        'hour_awal',
        'hour_akhir',
        'problem_id',
        'note',
        'shift',
        'location',
        'kilometer',
        'hourmeter'
    ];
    
    protected $appends = ['problem_name'];
    
    public function houlers()
    {
        return $this->belongsToMany(UnitHouler::class, 'productivity_problem_houlers', 'problem_id', 'houler_id');
    }
    
    public function problem()
    {
        return $this->belongsTo(Problem::class);
    }

    public function setupunits()
    {
        return $this->belongsTo(SetupUnit::class, 'setup_unit_id');
    }
    
    public function getProblemNameAttribute()
    {
        return $this->problem->name;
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
    
    public function scopeInRangeHour($query, $hour)
    {
        // return $query->whereTime('hour_awal', '>=', $hour);
        // if($hour->format('H') == 12){
        //     return $query->whereTime('hour_awal', '>=', $hour)->whereTime('hour_akhir', '<=', $hour);
        // }

        return $query->where(function($model)use($hour){
            $model->whereRaw('HOUR(hour_awal) = ?', [$hour->format('H')])->whereTime('hour_akhir', '>', $hour);
        })
        ->orWhere(function($model)use($hour){
            $model->whereTime('hour_akhir', '>', $hour)->whereTime('hour_awal', '<', $hour);
        })
        ;
    }
    
    public static function boot()
    {
        parent::boot();

        static::creating(function($model){
            // $model->shift = 'Day';    
            $model->shift = get_shift()->name;    
            if(empty($model->date)) {
                $model->date = now();
            }
        });

        static::deleting(function($model){
            $model->houlers()->detach();
        });
    }
}

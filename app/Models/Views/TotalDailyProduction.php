<?php

namespace App\Models\Views;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Log;

class TotalDailyProduction extends Model
{
    protected $connection = 'mysql_views';
    protected $table = 'total_daily_production';
    // protected $primaryKey = 'row_number';
    // public $incrementing = ;

    protected static function boot()
    {
        parent::boot();

        static::addGlobalScope('order', function (Builder $builder) {
            $builder->orderBy('date', 'desc');
        });
    }

    public function scopeFilters($query, $request)
    {
        $filters = collect($request->filters)->filter(function($d){return !empty($d);})->toArray();

        if (empty($filters['date'])) {
            $filters = $request->all();
        }

        if(isset($filters['disposal'])){
            $query = $query->where('disposal_id', $filters['disposal']);
        }
        
        if(isset($filters['date'])){
            $date = explode(' - ', $filters['date']);
            $date = [
                \Carbon\Carbon::parse($date[0]),
                \Carbon\Carbon::parse($date[1]),
            ];
            $query = $query->whereBetween('date', $date);
        }

        return $query->orderBy('date', 'desc');
    }
}
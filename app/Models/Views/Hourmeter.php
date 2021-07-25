<?php

namespace App\Models\Views;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Hourmeter extends Model
{
    protected $connection = 'mysql_views';
    protected $table = 'hourmeters';
    // protected $primaryKey = 'row_number';
    // public $incrementing = false;
    
    public function scopeFilters($query, $request)
    {
        $filters = collect($request->filters)->filter(function($d){return !empty($d);})->toArray();
        
        if (empty($filters)) {
            $filters = $request->all();
        }

        if(isset($filters['shift'])){
            $query = $query->where('shift', $filters['shift']);
        }
        
        if(isset($filters['date'])){
            $query = $query->whereDate('setup_date', \Carbon\Carbon::parse($filters['date']));
        }

        return $query->orderBy('setup_date', 'desc');
    }
}

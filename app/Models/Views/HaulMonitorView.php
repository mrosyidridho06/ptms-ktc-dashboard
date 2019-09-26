<?php

namespace App\Models\Views;

use Illuminate\Database\Eloquent\Model;
use DB;
use App\Models\Shift;
use Carbon\Carbon;

class HaulMonitorView extends Model
{
    protected $connection = 'mysql_views';
    protected $table = 'haul_monitors';
    // protected $primaryKey = 'row_number';
    
    public function scopeFilters($query, $request)
    {
        $filters = collect($request)->only(['pit', 'blok', 'disposal_id', 'distance', 'loader_id'])->filter(function($a){return !empty($a);});

        if($filters->count()){
            $query = $query->where($filters->toArray());
        }
        
        if($shift = $request['shift']){
            $query = $query->shift($shift);
        }

        if($request['start_date'] && $request['end_date']){
            $query = $query->periode([
                $request['start_date'],
                $request['end_date']
            ]);
        }

        return $query;
    }
    
    public function scopeShift($query, $shift = "day")
    {
        if(empty($shift)) return $query;

        $getShift = Shift::where("name", ucwords($shift))->first();
        $start = intval(substr($getShift->start, 0, \strpos($getShift->start, ':')));
        $end = intval(substr($getShift->end, 0, \strpos($getShift->end, ':')));

        if($shift == 'malam'){
            return $query->where('time', '>=', $start)->where('time', '<=', 23)->orWhere(function($q)use($start, $end){
                return $q->where('time', '>=', 0)->where('time', '<=', $end);
            });
        }
        
        return $query->where('time', '>=', $start)->where('time', '<=', $end);
    }
    
    public function scopePeriode($query, $periode)
    {
        $periode = array_unique($periode);
        if(count($periode) == 1){
            return $query->whereDate('date_in_disposal', Carbon::parse($periode[0]));
        }
        return $query->whereBetween('date_in_disposal', [
            Carbon::parse($periode[0]),
            Carbon::parse($periode[1]),
        ]);
    }
}
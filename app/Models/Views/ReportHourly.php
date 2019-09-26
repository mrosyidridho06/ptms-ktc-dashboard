<?php

namespace App\Models\Views;

use Illuminate\Database\Eloquent\Model;
use App\Models\Shift;
use App\Models\HaulMonitor;
use DB;
use Carbon\Carbon;

class ReportHourly extends Model
{
    protected $connection = 'mysql_views';
    protected $table = 'report_hourly';
    // protected $primaryKey = 'row_number';
    // public $incrementing = ;
    
    public function scopeFilters($query, $request)
    {
        $filters = collect($request)->only(['pit', 'blok', 'disposal_id', 'distance', 'loader_id', 'bcm'])->filter(function($a){return !empty($a);});

        if($filters->count()){
            $query = $query->where($filters->toArray());
        }
        // foreach($filters as $key => $value){
            // $query
            // dd($filters);
        // }
        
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
    
    public function scopeShift($query, $shift = "pagi")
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
    
    protected function getHourAttribute($value)
    {
        $start = $value;
        $end = $value + 1;
        if($start == 23){
            $end = 0;
        }
        if(strlen($start) == 1){
            $start = '0'.$start;
        }

        if(strlen($end) == 1){
            $end = '0'.$end;
        }
        return $start . ' - ' . $end;
    }

    public function getDistanceAttribute($value)
    {
        return (int) $value;
    }
}
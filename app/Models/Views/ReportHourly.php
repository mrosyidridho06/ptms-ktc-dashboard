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
    protected $primaryKey = null;
    public $incrementing = false;

    public function details()
    {
        return HaulMonitor::where('tag', $this->attributes['tag'])
                        ->where(DB::raw('HOUR(date_in_disposal)'), $this->attributes['hour'])
                        ->where(DB::raw('HOUR(date_in_disposal)'), $this->attributes['hour'])
                        ->where(DB::raw('DATE(date_in_disposal)'), $this->attributes['date']);
    }
    
    public function getDetailsAttribute()
    {
        return $this->details()->get();
    }
    
    public function scopeFilters($query, $request)
    {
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
            return $query->where('hour', '>=', $start)->where('hour', '<=', 23)->orWhere(function($q)use($start, $end){
                return $q->where('hour', '>=', 0)->where('hour', '<=', $end);
            });
        }
        
        return $query->where('hour', '>=', $start)->where('hour', '<=', $end);
    }
    
    public function scopePeriode($query, $periode)
    {
        return $query->whereBetween('date', [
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
}
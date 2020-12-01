<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use DB;

class HaulMonitor extends Model
{
    protected $fillable = [
        'supervisor', 'foreman', 'pit', 'blok', 'disposal_id', 'loader_id', 'operator_id', 'houler_id', 'driver_id', 'shift', 'time', 'date_in_disposal', 'distance', 'vessel'
    ];

    protected $dates = [
        'date_in_disposal',
    ];
    
    public function unit()
    {
        return $this->belongsTo(Unit::class, 'tag', 'tag');
    }

    public function disposal()
    {
        return $this->belongsTo(Disposal::class, 'disposal_id');
    }

    // public function getDateInDisposalAttribute($value)
    // {
    //     return \Carbon\Carbon::parse($value)->format('H:i');
    // }

    public function scopeFilters($query, $request)
    {
        if($shift = $request['shift']){
            $query = $query->where('shift', $shift);
        }
        if($request['start_date'] && $request['end_date']){
            $query = $query->periode([
                $request['start_date'],
                $request['end_date']
            ]);
        }

        return $query;
    }

    public function scopePeriode($query, $periode)
    {
        $periode = array_unique($periode);
        if(count($periode) == 1 || $periode[0] == $periode[1]){
            return $query->whereDate('setup_date', Carbon::parse($periode[0]));
        }
        return $query->whereBetween(\DB::raw("DATE_FORMAT(setup_date, '%Y-%m-%d')"), [
            Carbon::parse($periode[0]),
            Carbon::parse($periode[1]),
        ]);
    }

    public static function getPeriode($request)
    {
        $value = json_decode($request->query('periode'));
        $default = [Carbon::now()->subDays(6),Carbon::now()];
        $periode = $default;

        if(is_array($value)){
            if(count($value) == 2){
                if($value[0] == $value[1]){
                    $date = Carbon::parse($value[0]);
                    return [$date, $date];
                }else{
                    $periode =  [ Carbon::parse($value[0]), Carbon::parse($value[1])];
                }
            }else {
                $date = Carbon::parse($value[0]);
                $periode = [$date->subDays(7), $date];
            }
        }else{
            $periode =  $default;
        }

        if($periode[0]->greaterThan($periode[1])){
            return [$periode[1], $periode[0]];
        }
        
        return [$periode[0], $periode[1]->addDays(1)];
    }
    
    public static function parseResponse($response, $periode)
    {
        $diff_periode = $periode[0]->diffInDays($periode[1]);

        if(count($response) == $diff_periode) return $response;
        $data = collect([]);
        foreach (Carbon::parse($periode[0])->range($periode[1]->subDays(1)) as $date) {
            $date_formatted = $date->format("Y-m-d");
            $check = $response->contains(function($r) use($date_formatted) { return $r->date_in_disposal == $date_formatted; });
            if(!$check){
                $data->push(['ritasi' => 0,'loaded' => 0, 'date_in_disposal' => $date_formatted]);
            }
        }

        return $data->merge($response)->sortBy('date_in_disposal')->values();
    }
    
    public static function aggr($request)
    {
        $periode = self::getPeriode($request);
        
        $query = DB::table('haul_monitors')
                    ->selectRaw('COUNT(id) as ritasi, SUM(vessel) as loaded, date_in_disposal')   
                    ->whereBetween('setup_date', [
                        $periode[0]->format('Y-m-d'),
                        $periode[1]->format('Y-m-d'),
                    ]);
        
        if($disposal = $request->query('disposal')){
            $query = $query->where('disposal_id', $disposal);
        }

        if($shift = $request->query('shift')){
            $query = $query->where('shift', $shift);
        }

        if($unit = $request->query('unit')){
            $query = $query->where('houler_id', $unit);
        }
               
        $response = $query->groupBy('setup_date')->get();

        return self::parseResponse($response, $periode);
    }

    public function setup()
    {
        return $this->belongsTo(Setup::class);
    }
}

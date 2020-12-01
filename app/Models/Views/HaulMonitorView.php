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
        $filters = collect($request)->only(['pit', 'blok', 'disposal_id', 'distance', 'loader_id', 'operator_id'])->filter(function($a){return !empty($a);});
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
    
    public function scopeShift($query, $shift = null)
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
        
        return $query->where('shift', $shift);
    }
    
    public function scopePeriode($query, $periode)
    {
        $periode = array_unique($periode);
        if(count($periode) == 1){
            return $query->whereDate('setup_date', Carbon::parse($periode[0]));
        }
        return $query->whereBetween('setup_date', [
            Carbon::parse($periode[0]),
            Carbon::parse($periode[1]),
        ]);
    }

    public static function getLoaders($setup_id)
    {
        $model = new static;
        $selecColumns = DB::raw("
            loader_id as id,
            distance,
            pit,
            blok,
            COUNT(`id`) as total_ritasi,
            SUM(`vessel`) as total_produksi,
            COUNT(DISTINCT(houler_id)) as total_unit
        ");
        
        $loaders = DB::connection($model->connection)
                    ->table($model->table)
                    ->select($selecColumns)
                    ->where('setup_id', $setup_id)
                    ->groupBy('loader_id')
                    ->get();
        
        foreach($loaders as $loader){
            $selecColumns = DB::raw("
                HOUR(`time`) as time,
                SUM(`vessel`) as total_produksi,
                COUNT(`id`) as total_ritasi
            ");

            $loader->details = DB::connection($model->connection)
                                ->table($model->table)
                                ->select($selecColumns)
                                ->where('setup_id', $setup_id)
                                ->where('loader_id', $loader->id)
                                ->groupBy(DB::raw('HOUR(`time`)'))
                                ->get();
                                        
        }
        return $loaders;
    }

    public static function getUnitByLoader($setup_id, $loader_id)
    {
        $model = new static;
        $selecColumns = DB::raw("
            houler_id as id,
            loader_id,
            SUM(`vessel`) as total_produksi,
            COUNT(`id`) as total_ritasi
        ");

        $units = DB::connection($model->connection)
                    ->table($model->table)
                    ->select($selecColumns)
                    ->where('setup_id', $setup_id)
                    ->where('loader_id', $loader_id)
                    ->groupBy('houler_id')
                    ->get();
        
        foreach($units as $unit){
            $selecColumns = "
                HOUR(`time`) as time,
                SUM(`vessel`) as total_produksi,
                COUNT(`id`) as total_ritasi
            ";
            
            $unit->details = DB::connection($model->connection)
                            ->table($model->table)
                            ->selectRaw($selecColumns)
                            ->where('setup_id', $setup_id)
                            ->where('houler_id', $unit->id)
                            ->where('loader_id', $unit->loader_id)
                            ->groupBy(DB::raw('HOUR(`time`)'))
                            ->get();
        }
        return $units;
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\HaulMonitor;

class SetupUnit extends Model
{
    protected $fillable = [
        'setup_id',
        'driver_id',
        'houler_id',
        'hourmeter_awal',
        'hourmeter_akhir',
        'kilometer_awal',
        'kilometer_akhir',
        'loader_id',
        'loader_hourmeter_awal',
        'loader_hourmeter_akhir',
        'operator_id',
        'front_loading_id',
        'status',
        'is_transfer'
    ];

    protected $appends = [
        'front_loading_detail',
        'operator_name',
        'driver_name',
        'total_ritasi',
    ];
    
    public function setup()
    {
        return $this->belongsTo(Setup::class);
    }

    public function driver()
    {
        return $this->belongsTo(Person::class);//->where('position', 'driver');
    }

    public function operator()
    {
        return $this->belongsTo(Person::class);//->where('position', 'operator');
    }

    public function houler()
    {
        return $this->belongsTo(UnitHouler::class);
    }

    public function loader()
    {
        return $this->belongsTo(UnitLoader::class, 'loader_id', 'id_exc');
    }

    public function frontLoading()
    {
        return $this->belongsTo(FrontLoading::class);
    }

    public function getFrontLoadingDetailAttribute()
    {
        return 'PIT ' . $this->frontLoading->pit . ' BLOK ' . $this->frontLoading->blok; 
    }

    public function getDriverNameAttribute()
    {
        return $this->driver->name ?? '';
    }

    public function getOperatorNameAttribute()
    {
        return $this->operator->name;
    }

    public function createSync(array $attributes, bool $sync = true)
    {
        $this->fill($attributes);
        $this->save();
        $houler = $this->houler;
        $houler->hourmeter = $attributes['hourmeter_awal'];
        $houler->kilometer = $attributes['kilometer_awal'];
        $houler->save();
        return $this;
    }

    public function updateSync(array $attributes, bool $sync = true)
    {
        
        $this->fill($attributes);

        $houler = $this->houler;
        if($this->isDirty('hourmeter_akhir') || $this->isDirty('kilometer_akhir')){
            if($this->isDirty('hourmeter_akhir')){
                $houler->hourmeter = $attributes['hourmeter_akhir'];
            }
            if($this->isDirty('kilometer_akhir')){
                $houler->hourmeter = $attributes['kilometer_akhir'];
            }
            $houler->save();
        }

        $this->save();
        $this->synchronize();
    }

    public function synchronize()
    {
        
    }

    public function getTotalRitasiAttribute()
    {
        $cond = [
            'shift' => $this->shift,
            'pit' => $this->frontLoading->pit,
            'blok' => $this->frontLoading->blok,
            'date_in_disposal' => $this->date,
            'disposal_id' => $this->disposal_id
        ];

        return HaulMonitor::where($cond)->count();
    }

    public function transferDriverToOtherHouler($tujuan)
    {
        $this->status = 0;
        $this->save();

        $currentSetup = SetupUnit::where('setup_id', $this->setup_id)->where('houler_id', $tujuan)->first();
        $setupunit = $currentSetup ? $currentSetup : $this->replicate();

        if(empty($currentSetup)){
            $houler = UnitHouler::find($tujuan);
            $setupunit->hourmeter_awal = $houler->hourmeter ?? 0;
            $setupunit->kilometer_awal = $houler->kilometer ?? 0;
            $setupunit->houler_id = $tujuan;
        }else{
            $setupunit->driver_id = $this->driver_id;
            $setupunit->operator_id = $this->operator_id;
            $setupunit->front_loading_id = $this->front_loading_id;
            $setupunit->loader_id = $this->loader_id;
        }
        
        $attributes = $setupunit->getAttributes();
        $attributes['hourmeter_akhir'] = 0;
        $attributes['kilometer_akhir'] = 0;
        $attributes['status'] = 1;
        $attributes['is_transfer'] = 1;

        $setupunit->fill($attributes)->save();

        $setup = $this->setup;
        $setup->synchronize();
    }

    public static function changeLoader($setup, $asalLoader, $tujuanLoader)
    {
        $condition = [
            'setup_id' => $setup->id,
            'loader_id' => $asalLoader
        ];

        $update = SetupUnit::where($condition)->update(['loader_id' => $tujuanLoader]);
        $setup->synchronize();
    }
    
    public function getTotalProduksi($time=null)
    {
        $condition = [
            // 'date_in_disposal' => $this->setup->date,
            'setup_id' => $this->setup_id,
            'houler_id' => $this->houler_id,
        ];

        $query =  HaulMonitor::where($condition);

        
        if($time){
            $query = $query->where(\DB::raw('HOUR(time)'), $time->format('H'));
        }

        return $query->sum('vessel');

    }

    public function getTotalRitasi($time=null)
    {
        $condition = [
            'setup_id' => $this->setup->id,
            'houler_id' => $this->houler_id,
            'loader_id' => $this->loader_id
        ];

        $query =  HaulMonitor::where($condition);

        
        if($time){
            $query = $query->where(\DB::raw('HOUR(time)'), $time->format('H'));
        }
        return $query->count('id');

    }

    public function isHasProblem($setup_id, $hour, $unit = 'houler')
    {
        if($unit == 'houler'){
            return $this->houler->problems($setup_id)->inRangeHour($hour)->exists();
        }
        if($unit == 'loader'){
            // dd($this->loader->problems($setup_id));
            return $this->loader->problems($setup_id)->inRangeHour($hour)->exists();
        }
        return false;
    }
}

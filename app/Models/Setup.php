<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\SyncModel;
use App\SyncTrait;

class Setup extends Model implements SyncModel
{
    use SyncTrait;

    protected $fillable = [
        'disposal_id',
        'foreman_id',
        'shift',
        'supervisor_id',
        'date'
    ];

    public $timestamps = false;

    // protected $dates = [
    //     'date'
    // ];

    public function disposal()
    {
        return $this->belongsTo(Disposal::class);
    }

    public function foreman()
    {
        return $this->belongsTo(Person::class)->where('position', 'foreman');
    }

    public function supervisor()
    {
        return $this->belongsTo(Person::class)->where('position', 'supervisor');
    }

    public function units()
    {
        return $this->hasMany(SetupUnit::class);
    }

    public function haulMonitors()
    {
        return $this->hasMany(HaulMonitor::class);
    }
    // public static function getLatest($disposal)
    // {
    //     $disposal_id = $disposal instanceof Disposal ? $disposal->id : $disposal;
    //     return self::where('disposal_id', $disposal_id)->orderBy('id', 'DESC')->first();        
    // }
    
    public function scopeGetLatest($query, $disposal)
    {
        $disposal_id = $disposal instanceof Disposal ? $disposal->id : $disposal;
        return $query->where('disposal_id', $disposal_id)->orderBy('id', 'DESC');        
    }
    
    public function scopeGetLatestByDate($query)
    {
        $date = now()->format('Y-m-d');
        $shift = strtolower(get_shift()->name);
        return $query->whereRaw('(`date` != ?) OR (`date` = ? AND shift != ?)', [$date, $date, $shift])->orderBy('date', 'desc');
    }
    
    public static function getLatestByShift($disposal)
    {
        $now = now()->format('H:i');
        $shift = get_shift()->name;
        $date = now();
        // $date = $shift == 'Night' ? now()->yesterday() : now();
        $disposal_id = $disposal instanceof Disposal ? $disposal->id : $disposal;
        
        $cond = [
            'disposal_id' => $disposal_id,
            'shift' => $shift,
            'date' => \Carbon\Carbon::parse($date->format('d-m-Y')),
        ];
        // dd($cond);
        
        return self::where($cond)->first();
    }
    
    public function createSync(array $attributes, bool $sync = true)
    {
        $this->fill($attributes);
        $this->date = now();
        $this->save();

        foreach($attributes['units'] as $unit){
            $unit['setup_id'] = $this->id;
            $setup_unit = new SetupUnit;
            $setup_unit->createSync($unit);
        }
        return $this->synchronize();

        return $this;
    }

    public function updateSync(array $attributes, bool $sync = true){
        foreach($attributes['units'] as $unit){
            if(isset($unit['id'])){
                $setupunit = SetupUnit::find($unit['id']);
                $setupunit->updateSync($unit);
            }else{
                $setupunit = new SetupUnit;
                $unit['setup_id'] = $this->id;
                $setupunit->createSync($unit);
            }
        }

        $this->synchronize();
    }

    public function deleteSync(bool $sync = true){
        
    }

    public function synchronize()
    {
        $units = [];

        foreach($this->units as $unit){
            $driver = [
                '_id' => $unit->driver_id,
                'name' => $unit->driver->name
            ];

            $houler = [
                'id' => $unit->houler_id,
                'model' => $unit->houler->model->name,
                'bcm' => $unit->houler->bcm,
                'hourmeter' => $unit->houler->hourmeter,
                'kilometer' => $unit->houler->kilometer,
                'tags' => $unit->houler->tags->toArray()
            ];

            $loader = [
                'id_exc' => $unit->loader_id,
                'brand' => $unit->loader->brand,
                'model' => $unit->loader->model->name
            ];

            $operator = [
                '_id' => $unit->operator_id,
                'name' => $unit->operator->name
            ];

            array_push($units, [
                'driver' => $unit->driver,
                'pit' => $unit->frontLoading->pit,
                'blok' => $unit->frontLoading->blok,
                'distance' => $unit->frontLoading->distance,
                'houler' => $houler,
                'hourmeter_awal' => $unit->hourmeter_awal,
                'hourmeter_akhir' => $unit->hourmeter_akhir,
                'kilometer_awal' => $unit->kilometer_awal,
                'kilometer_akhir' => $unit->kilometer_akhir,
                'loader' => $loader,
                'operator' => $unit->operator,
                'status' => $unit->status
            ]);
        }

        $attributes = [
            '_id' => $this->id,
            'shift' => ucwords($this->shift),
            'supervisor' => $this->supervisor,
            'foreman' => $this->foreman,
            'date' => is_string($this->date) ? $this->date : $this->date->format('Y-m-d'),
            'units' => $units
        ];

        $client = request_client();

        try {
             $client->post($this->disposal->getUrl('setups'), ['json' => $attributes]);
            $this->setStatus(true);
        } catch (\Exception $e) {
            $this->setStatus(false, $e->getMessage());
        }

        return $attributes;
    }

    public function isUpdateable()
    {
        return (bool) $this->units()->where('hourmeter_akhir', 0)->orWhere('kilometer_akhir', 0)->count();
    }

    public function getTotalProduksiAttribute()
    {
        return HaulMonitor::where('setup_id', $this->id)->sum('vessel');
    }

    public function getTotalRitasiAttribute()
    {
        return HaulMonitor::where('setup_id', $this->id)->count('id');
    }

    public function getTotalProduksi($time=null)
    {
        $query =  HaulMonitor::where('setup_id', $this->id);

        
        if($time){
            $query = $query->where(\DB::raw('HOUR(time)'), $time->format('H'));
        }

        return $query->sum('vessel');

    }

    public function getTotalRitasi($time=null)
    {
        $query =  HaulMonitor::where('setup_id', $this->id);

        if($time){
            $query = $query->where(\DB::raw('HOUR(time)'), $time->format('H'));
        }

        return $query->count('id');

    }
}

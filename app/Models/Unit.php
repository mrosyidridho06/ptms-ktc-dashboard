<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use GuzzleHttp\Client;
use Illuminate\Database\QueryException;

class Unit extends Model
{
    protected $fillable = [
        'tag','code','name', 'type', 'area_id', 'loaded'
    ];

    protected $appends = [
        'driver'
    ];

    public function area()
    {
        return $this->belongsTo(Area::class, 'area_id');
    }

    public function drivers()
    {
        return $this->hasMany(DriverUnit::class, 'unit_id');
    }

    public function driverPagi()
    {
        return $this->hasOne(DriverUnit::class, 'unit_id')->where('shift', 'Pagi');
    }

    public function driverMalam()
    {
        return $this->hasOne(DriverUnit::class, 'unit_id')->where('shift', 'Malam');
    }
    
    public function getDriverAttribute()
    {
        return $this->{'driver'.get_shift()->name};
    }
    
    public function setStatus($status, $message = null)
    {
        $model = self::find($this->id);
        $model->sync_status = $status;
        $model->sync_message = $message;
        $model->save();
    }

    public function monitors()
    {
        return $this->hasMany(HaulMonitor::class, 'tag','tag');
    }
    
    public function createSync($attributes, $sync = true)
    {
        $unit = $this->create($attributes);
        $unit->drivers()->create(['shift' => 'Pagi', 'name' => $attributes['supir_Pagi']]);
        $unit->drivers()->create(['shift' => 'Malam', 'name' => $attributes['supir_Malam']]);

        if(!$sync || \config('app.sync') == false) return ;

        $client = new Client(['base_uri' => $unit->area->disposal->host], [
            'request.options' => [
                'exceptions' => false
            ]
        ]);

        $options = [
            'json' => [
                'tag'  => $unit->tag,
                'code' => $unit->code,
                'name' => $unit->name,
                'type' => $unit->type,
                'front_loading' => $unit->area->front_loading,
                'distance' => $unit->area->distance,
                'loaded' => $unit->loaded,
                'morning_driver' => $unit->driverPagi->name,
                'night_driver' => $unit->driverMalam->name
            ]
        ];

        try {
            $response = $client->post('/api/units', $options);
            $unit->setStatus(true);
        } catch (\Exception $e) {
            $unit->setStatus(false, $e->getMessage());
        }
    }
    
    public function updateSync($attributes)
    {
        $disposal = $this->area->disposal;
        $client = new Client(['base_uri' => $disposal->host], [
            'request.options' => ['exceptions' => false]
        ]);

        try {
            $driverPagi = $this->driverPagi;
            $driverMalam = $this->driverMalam;

            $driverPagi->name = $attributes['supir_Pagi'];
            $driverPagi->save();
            $driverMalam->name = $attributes['supir_Malam'];
            $driverMalam->save();
            if(\config('app.sync')){
                $options = $this->getOptions($attributes);
                $client->patch('/api/units/'.$this->tag, $options);
            }
            $this->fill($attributes)->save();
        } 
        catch (\Throwable $th) {
            dd($th);
            request()->session()->flash('errors', 'Mengedit gagal, Gagal terhubung dengan disposal <u>'.$disposal->name . '</u> host: '. $disposal->host);
        }
    }
    
    public function getOptions($attributes = [])
    {
        $default = [
            'tag'  => $this->tag,
            'code' => $this->code,
            'name' => $this->name,
            'type' => $this->type,
            'front_loading' => $this->area->front_loading,
            'distance' => $this->area->distance,
            'morning_driver' => $this->driverPagi->name,
            'night_driver' => $this->driverMalam->name,
            'loaded' => $this->loaded
        ];
        
        return ['json' => array_merge($default, $attributes)];
    }
    
    public function deleteSync()
    {
        $disposal = $this->area->disposal->host;
        $client = new Client(['base_uri' => $disposal], [
            'request.options' => ['exceptions' => false]
        ]);

        try {
            if(\config('app.sync')){
                $client->delete('/api/units/'.$this->tag);
            }
            $this->delete();
        } 
        catch (\Throwable $th) {
            request()->session()->flash('errors', 'Menghapus gagal, Gagal terhubung dengan disposal <u>'.$disposal->name . '</u> host: '. $disposal->host);
        }
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Contracts;
use App\SyncModel;
use App\SyncTrait;

class Person extends Model implements SyncModel
{
    use SyncTrait;

    protected $table = 'persons';

    protected $fillable = [
        'name',
        'position'
    ];

    public function __construct($position = '')
    {
        parent::__construct(is_array($position) ? $position : []);

        if(isset($position) && is_string($position)){
            $this->position = $position;
        }
    }

    public function scopePosition($query, $position)
    {
        $split = explode('|', $position);
        if(count($split) > 1){
            foreach($split as $pos){
                $query->orWhere('position', $pos);
            }
            return $query;
        }

        return $query->where('position', $position);
    }

    public function createSync(array $attributes, bool $sync = true)
    {
        $this->fill($attributes);
        $this->save();
    }

    public function updateSync(array $attributes, bool $sync = true)
    {

    }

    public function deleteSync(bool $sync = true)
    {

    }

    public function haulMonitors($position = 'person')
    {
        return $this->hasMany(HaulMonitor::class, $position.'_id');
    }

    public function setupunits()
    {
        return $this->hasMany(SetupUnit::class, 'driver_id');
    }

    public function getPeriode()
    {
        if($date = request()->query('date')){
            $date = explode(' - ',$date);
            return [
                \Carbon\Carbon::parse($date[0]),
                \Carbon\Carbon::parse($date[1]),
            ];
        }

        return null;
    }
    
    public function totalRitasi()
    {
        $models = $this->haulMonitors($this->position);
        if($periode = $this->getPeriode()){
            $models = $models->whereBetween('date_in_disposal', $periode);
        }

        return $models->count();
    }
    
    public function totalBCM()
    {
        $models = $this->haulMonitors($this->position);
        if($periode = $this->getPeriode()){
            $models = $models->whereBetween('date_in_disposal', $periode);
        }

        return $models->sum('vessel');
    }
}

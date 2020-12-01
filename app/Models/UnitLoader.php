<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\SyncModel;
use App\SyncTrait;

class UnitLoader extends Model implements SyncModel
{
    use SyncTrait;
    protected $primaryKey = 'id_exc';
    public $incrementing = false;
    protected $fillable = [
        'id_exc', 'model_id', 'brand'
    ];

    public function model()
    {
        return $this->belongsTo(UnitModel::class);
    }


    public function createSync(array $attributes, bool $sync = true)
    {
        $this->fill($attributes);
        $model = UnitModel::where('name', $attributes['model'])->first();
        if(!$model){
            $model = (new UnitModel('loader'))->createSync([
                'name' => $attributes['model'],
            ]);
        }

        $this->model()->associate($model);
        $this->save();
        return $this;
    }

    public function updateSync(array $attributes, bool $sync = true)
    {
        $this->fill($attributes);
        if($this->model->name !== $attributes['model']){
            $model = UnitModel::where('name', $attributes['model'])->first();
            if(!$model){
                $model = (new UnitModel('loader'))->createSync([
                    'name' => $attributes['model'],
                ]);
            }

            $this->model()->associate($model);
        }
        $this->save();
        return $this;
    }

    public function deleteSync(bool $sync = true)
    {
        $this->delete();
        return $this;
    }

    public function problems($setup_id = null)
    {
        $relations =  $this->hasMany(ProductivityProblem::class, 'unit_id')->where('unit_category', 'loader');
        if($setup_id){
            $relations->where('setup_id', $setup_id);
        }
        return $relations;
    }
}

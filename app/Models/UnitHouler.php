<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB;

class UnitHouler extends Model
{
    public $incrementing = false;

    protected $fillable = [
        'id', 'model_id', 'bcm'
    ];
    
    protected $appends = [
        'is_have_tags'
    ];

    public $maxTags = 3;

    public function model()
    {
        return $this->belongsTo(UnitModel::class)->where('category', 'houler');
    }
    
    public function problems($setup_id = null)
    {
        $relations =  $this->hasMany(ProductivityProblem::class, 'unit_id')->where('unit_category', 'houler');
        if($setup_id){
            $relations->where('setup_id', $setup_id);
        }
        return $relations;
    }
    
    public function tags()
    {
        return $this->hasMany(UnitHoulerTag::class, 'houler_id');
    }

    public function getIsHaveTagsAttribute()
    {
        return $this->tags()->exists();
    }

    public function setupUnits()
    {
        return $this->hasMany(SetupUnit::class, 'houler_id');
    }

    public function createSync(array $attributes, bool $sync = true)
    {
        $this->fill($attributes);

        $model = UnitModel::where('name', $attributes['model'])->first();
        if(!$model){
            $model = (new UnitModel('houler'))->createSync([
                'name' => $attributes['model'],
                'type' => 'houler'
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
            $model = UnitModel::where('name', $attributes['model'])->where('category', 'houler')->first();
            if(!$model){
                $model = (new UnitModel('houler'))->createSync([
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
        $model = $this;
        DB::transaction(function()use($model){
            $model->delete();
        });
        return $this;
    }

    public function saveTags($tags, $target = null)
    {
        if($this->tags()->exists() == false){
            for ($i=0; $i < $this->maxTags ; $i++) { 
                (new UnitHoulerTag)->createSync([
                    'houler_id' => $this->id,
                    'tag' => ($tags[$i] ?? null) == '' ? null : $tags[$i],
                    'sequence' => $i+1
                ]);
            }
        }else {
            for ($i=0; $i < $this->maxTags ; $i++) { 
                $houlerTag = UnitHoulerTag::where('houler_id', $this->id)->where('sequence', $i+1)->first();
                if($houlerTag){
                    $houlerTag->tag = ($tags[$i] ?? null) == '' ? null : $tags[$i];
                    if($target){
                        $houlerTag->houler_id = $target;
                    }
                    $houlerTag->save();
                }
            }
        }
    }

    public function monitors()
    {
        return $this->hasMany(HaulMonitor::class, 'houler_id');
    }

    protected static function boot()
    {
        parent::boot();
        static::deleting(function($model){
            if($model->tags()->exists()){
                $model->tags()->delete();
            }
        });
    }
}

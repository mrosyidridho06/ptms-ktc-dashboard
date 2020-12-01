<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UnitHoulerTag extends Model
{
    protected $fillable = [
        'houler_id', 'tag', 'sequence'
    ];

    public function setTagAttribute($tag){
        $this->attributes['tag'] = $tag ? strtolower($tag) : $tag;
    }
    
    public function createSync(array $attributes, bool $sync = true)
    {
        $this->fill($attributes);
        $this->save();
        return $this;
    }
}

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
        parent::__construct();
        if($position){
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
}

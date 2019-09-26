<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\SyncModel;
use App\SyncTrait;

class UnitModel extends Model implements SyncModel
{
    use SyncTrait;

    protected $fillable = [
        'name',
        'category'
    ];

    public function __construct($category = '')
    {
        parent::__construct(is_array($category) ? $category : []);
        if(is_string($category) && isset($category)){
            $this->category = $category;
        }
    }

    public function createSync(array $attributes, bool $sync = true)
    {
        $this->fill($attributes);
        $this->save();
        return $this;
    }

    public function updateSync(array $attributes, bool $sync = true)
    {
        
    }

    public function deleteSync(bool $sync = true)
    {
        
    }
}

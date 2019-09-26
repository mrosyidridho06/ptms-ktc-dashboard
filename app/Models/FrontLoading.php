<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Disposal;

class FrontLoading extends Model
{
    protected $fillable = [
        'pit', 'blok', 'distance', 'disposal_id'
    ];

    public function disposal()
    {
        return $this->belongsTo(Disposal::class);
    }

    public function createSync(array $attributes, bool $sync = true)
    {
        $this->fill($attributes);
        $this->save();
        return $this;
    }

    public function updateSync(array $attributes, bool $sync = true)
    {
        $this->fill($attributes);
        $this->save();
        return $this;
    }

    public function deleteSync()
    {
        $this->delete();
        return $this;
    }

    public static function getPIT()
    {
        return self::select('pit')->groupBy('pit')->get();
    }

    public static function getBLOK()
    {
        return self::select('blok')->groupBy('blok')->get();
    }
}

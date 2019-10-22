<?php

namespace App\Models\Views;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class TotalDailyProduction extends Model
{
    protected $connection = 'mysql_views';
    protected $table = 'total_daily_production';
    // protected $primaryKey = 'row_number';
    // public $incrementing = ;

    protected static function boot()
    {
        parent::boot();

        static::addGlobalScope('order', function (Builder $builder) {
            $builder->orderBy('date', 'desc');
        });
    }
}
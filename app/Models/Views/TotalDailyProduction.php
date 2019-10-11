<?php

namespace App\Models\Views;

use Illuminate\Database\Eloquent\Model;
use App\Models\Shift;
use App\Models\HaulMonitor;
use DB;
use Carbon\Carbon;

class TotalDailyProduction extends Model
{
    protected $connection = 'mysql_views';
    protected $table = 'total_daily_production';
    // protected $primaryKey = 'row_number';
    // public $incrementing = ;
}
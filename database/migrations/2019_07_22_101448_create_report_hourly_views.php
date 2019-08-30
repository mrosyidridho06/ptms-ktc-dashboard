<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateReportHourlyViews extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // SELECT HOUR(`date_in_disposal`) as hour, t1.tag, t2.code as unit, t1.driver as operator, COUNT(*) as ritasi, AVG(t1.distance) as distance, SUM(t1.loaded) as loaded,t1.date_in_disposal FROM `app_haul_monitors` t1 JOIN `app_units` t2 ON t1.tag = t2.tag WHERE disposal_id = 1 GROUP BY tag, hour ORDER BY operator, date_in_disposal ASC
        // config()->set('database.connections.mysql.strict', false);
        // DB::reconnect();

        // DB::statement("
        //     CREATE VIEW views_report_hourly AS
        //     (
        //         SELECT 
        //             ROW_NUMBER() OVER() as row_number,
        //             t3.*
        //         FROM (
        //             SELECT
        //                 HOUR(`date_in_disposal`) as hour, 
        //                 t1.tag, 
        //                 t2.code as unit, 
        //                 t1.driver as operator, 
        //                 COUNT(*) as ritasi, 
        //                 AVG(t1.distance) as distance, 
        //                 SUM(t1.loaded) as loaded,
        //                 DATE_FORMAT(t1.date_in_disposal, '%Y-%m-%d') as date,
        //                 t1.disposal_id
        //             FROM `app_haul_monitors` t1 
        //             JOIN `app_units` t2 
        //                 ON t1.tag = t2.tag 
        //             GROUP BY 
        //                 tag, 
        //                 t2.code,
        //                 t1.driver,
        //                 HOUR(date_in_disposal) 
        //         ) t3
        //     )
        // ");

        // config()->set('database.connections.mysql.strict', true);
        // \DB::reconnect();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement("DROP VIEW IF EXISTS views_report_hourly");
    }
}

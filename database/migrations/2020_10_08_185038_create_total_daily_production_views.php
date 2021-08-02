<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTotalDailyProductionViews extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // config()->set('database.connections.mysql.strict', false);
        // DB::reconnect();

        // DB::statement("
        //     CREATE OR REPLACE VIEW views_total_daily_production AS
        //     (
        //         SELECT 
        //             `date`, 
        //             COUNT(DISTINCT monitor.houler_id) as total_units,
        //             COUNT(DISTINCT monitor.id) as total_ritasi,
        //             COALESCE((SELECT SUM(vessel) FROM `app_haul_monitors` WHERE `setup_date` = setup.date), 0) as total_production,
        //             setup.disposal_id
        //         FROM `app_setups` setup 
        //         LEFT JOIN `app_haul_monitors` monitor ON setup.id = monitor.setup_id  
        //         LEFT JOIN `app_setup_units` unit ON setup.id = unit.setup_id
        //         GROUP BY `date`, setup.disposal_id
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
        // DB::statement("DROP VIEW views_total_daily_production");
    }
}

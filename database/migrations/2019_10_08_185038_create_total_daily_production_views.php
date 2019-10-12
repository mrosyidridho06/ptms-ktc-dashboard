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

        config()->set('database.connections.mysql.strict', false);
        DB::reconnect();

        DB::statement("
            CREATE OR REPLACE VIEW views_total_daily_production AS
            (
                SELECT 
                    `date`, 
                    COUNT(DISTINCT unit.houler_id) as total_units,
                    COUNT(DISTINCT monitor.id) as total_ritasi,
                    SUM(CASE WHEN unit.houler_id = monitor.houler_id THEN monitor.vessel ELSE 0 END) as total_production
                FROM `app_setups` setup 
                LEFT JOIN `app_haul_monitors` monitor ON setup.id = monitor.setup_id  
                LEFT JOIN `app_setup_units` unit ON setup.id = unit.setup_id
                GROUP BY `date`
            )
        ");

        config()->set('database.connections.mysql.strict', true);
        \DB::reconnect();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement("DROP VIEW views_total_daily_production");
    }
}

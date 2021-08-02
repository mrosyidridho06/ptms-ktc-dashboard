<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateHourmeterViews extends Migration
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
        //     CREATE OR REPLACE VIEW views_hourmeters AS
        //     (
        //         SELECT 
        //             setup.`date` as setup_date, 
        //             setup.shift,
        //             houler_id as unit_id,
        //             person.employee_id,
        //             person.name as employee_name,
        //             hourmeter_awal as hm_start,
        //             hourmeter_akhir as hm_finish
        //         FROM `app_setup_units` setup_unit 
        //         LEFT JOIN `app_setups` setup ON setup.id = setup_unit.setup_id
        //         LEFT JOIN `app_persons` person ON setup_unit.driver_id = person.id  
        //     )
        // ");
        //         // GROUP BY `setup_date`, setup.disposal_id
        //         // setup_unit.operator_id = person.id OR 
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
        // DB::statement("DROP VIEW views_hourmeters");
    }
}

<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddTriggerOnCreateHaulMonitor extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // DB::unprepared("
        //     DROP TRIGGER IF EXISTS `fill_setup_date_before_insert_haul_monitors`;
        //     DELIMITER $$
        //     CREATE TRIGGER `fill_setup_date_before_insert_haul_monitors` BEFORE INSERT ON `app_haul_monitors` FOR EACH ROW BEGIN
        //         DECLARE setup_date date;
        //         SELECT `date` INTO @setup_date FROM app_setups WHERE id = NEW.setup_id;
        //         SET NEW.setup_date = @setup_date;
        //     END$$
        //     DELIMITER ;            	
        // ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // DB::unprepared('DROP TRIGGER IF EXISTS `fill_setup_date_before_insert_haul_monitors`');
    }
}

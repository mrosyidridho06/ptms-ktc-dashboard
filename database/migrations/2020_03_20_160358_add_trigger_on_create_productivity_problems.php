<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddTriggerOnCreateProductivityProblems extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // DB::unprepared("
        //     DROP TRIGGER IF EXISTS `fill_setup_date_before_insert_productivity_problems`;
        //     DELIMITER $$
        //     CREATE TRIGGER `fill_setup_date_before_insert_productivity_problems` BEFORE INSERT ON `app_productivity_problems` FOR EACH ROW BEGIN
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
        // DB::unprepared('DROP TRIGGER IF EXISTS `fill_setup_date_before_insert_productivity_problems`');
    }
}

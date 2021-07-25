<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddSetupDateColumnToHaulMonitorsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('haul_monitors', function (Blueprint $table) {
            $table->date('setup_date')->nullable()->after('date_in_disposal');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('haul_monitors', function (Blueprint $table) {
            $table->dropColumn('setup_date');
        });
    }
}

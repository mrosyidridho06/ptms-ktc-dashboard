<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddLoadedInUnitAndHaulMonitorTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('haul_monitors', function (Blueprint $table) {
            $table->unsignedBigInteger('loaded')->default(0)->after('front_loading');
        });
        Schema::table('units', function (Blueprint $table) {
            $table->unsignedBigInteger('loaded')->default(0)->after('type');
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
            $table->dropColumn('loaded');
        });

        Schema::table('units', function(Blueprint $table){
            $table->dropColumn('loaded');
        });
    }
}

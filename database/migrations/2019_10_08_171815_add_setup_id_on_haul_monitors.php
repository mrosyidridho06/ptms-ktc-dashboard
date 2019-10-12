<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddSetupIdOnHaulMonitors extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('haul_monitors', function (Blueprint $table) {
            $table->unsignedBigInteger('setup_id')->after('id')->nullable();
            $table->foreign('setup_id')->references('id')->on('setups');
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
            $table->dropColumn('setup_id');
        });
    }
}

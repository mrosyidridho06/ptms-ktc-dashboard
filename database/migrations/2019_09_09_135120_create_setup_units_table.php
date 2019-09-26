<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSetupUnitsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('setup_units', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('setup_id');
            $table->unsignedBigInteger('driver_id');
            $table->unsignedBigInteger('houler_id');
            $table->unsignedBigInteger('hourmeter_awal');
            $table->unsignedBigInteger('hourmeter_akhir');
            $table->unsignedBigInteger('kilometer_awal');
            $table->unsignedBigInteger('kilometer_akhir');
            $table->unsignedBigInteger('loader_id');
            $table->unsignedBigInteger('operator_id');
            $table->unsignedBigInteger('front_loading_id');
            $table->boolean('status')->default(1);
            $table->boolean('is_transfer')->default(0);
            $table->timestamps();

            $table->foreign('setup_id')->references('id')->on('setups');
            $table->foreign('driver_id')->references('id')->on('persons');
            $table->foreign('houler_id')->references('id')->on('unit_houlers');
            $table->foreign('loader_id')->references('id_exc')->on('unit_loaders');
            $table->foreign('operator_id')->references('id')->on('persons');
            $table->foreign('front_loading_id')->references('id')->on('front_loadings');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('setup_units');
    }
}

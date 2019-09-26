<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateHaulMonitorsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('haul_monitors', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('_id');
            $table->unsignedBigInteger('supervisor_id');
            $table->unsignedBigInteger('foreman_id');
            $table->string('pit');
            $table->string('blok');
            $table->unsignedBigInteger('disposal_id');
            $table->unsignedBigInteger('loader_id');
            $table->unsignedBigInteger('operator_id');
            $table->unsignedBigInteger('houler_id');
            $table->unsignedBigInteger('driver_id');
            $table->string('shift');
            $table->time('time');
            $table->date('date_in_disposal');
            $table->unsignedInteger('distance');
            $table->unsignedInteger('vessel');
            $table->timestamps();

            $table->foreign('supervisor_id')->references('id')->on('persons');
            $table->foreign('foreman_id')->references('id')->on('persons');
            $table->foreign('disposal_id')->references('id')->on('disposals');
            $table->foreign('loader_id')->references('id_exc')->on('unit_loaders');
            $table->foreign('operator_id')->references('id')->on('persons');
            $table->foreign('houler_id')->references('id')->on('unit_houlers');
            $table->foreign('driver_id')->references('id')->on('persons');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('haul_monitors');
    }
}

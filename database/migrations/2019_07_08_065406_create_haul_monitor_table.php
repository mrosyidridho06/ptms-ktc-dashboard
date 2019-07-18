<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateHaulMonitorTable extends Migration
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
            $table->unsignedBigInteger('_id')->comment("id table di raspberry");
            $table->string('tag', 30);
            $table->unsignedBigInteger('disposal_id');
            $table->string('front_loading');
            $table->timestamp('date_in_disposal');
            $table->timestamps();

            $table->foreign('disposal_id')->references('id')->on('disposals');
            $table->foreign('tag')->references('tag')->on('units');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('haul_monitor');
    }
}

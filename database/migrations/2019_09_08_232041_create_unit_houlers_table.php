<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateUnitHoulersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('unit_houlers', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->unique();
            $table->unsignedBigInteger('model_id');
            $table->unsignedBigInteger('bcm');
            $table->unsignedBigInteger('kilometer')->nullable();
            $table->unsignedBigInteger('hourmeter')->nullable();
            $table->timestamps();

            $table->foreign('model_id')->references('id')->on('unit_models');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('unit_houlers');
    }
}

<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFrontLoadingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('front_loadings', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedInteger('pit');
            $table->unsignedInteger('blok');
            $table->unsignedInteger('distance');
            $table->unsignedBigInteger('disposal_id');
            $table->timestamps();
            $table->foreign('disposal_id')->references('id')->on('disposals');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('front_loadings');
    }
}

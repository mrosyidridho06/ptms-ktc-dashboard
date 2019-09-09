<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateUnitLoadersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('unit_loaders', function (Blueprint $table) {
            $table->unsignedBigInteger('id_exc')->unique();
            $table->string('brand')->nullable();
            $table->unsignedBigInteger('model_id');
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
        Schema::dropIfExists('unit_loaders');
    }
}

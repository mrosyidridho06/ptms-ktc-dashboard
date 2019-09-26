<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSetupsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('setups', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('disposal_id');
            $table->enum('shift', ['day', 'night']);
            $table->unsignedBigInteger('supervisor_id');
            $table->unsignedBigInteger('foreman_id');
            $table->date('date');

            $table->foreign('disposal_id')->references('id')->on('disposals');
            $table->foreign('supervisor_id')->references('id')->on('persons');
            $table->foreign('foreman_id')->references('id')->on('persons');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('setups');
    }
}

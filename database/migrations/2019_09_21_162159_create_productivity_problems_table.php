<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateProductivityProblemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('productivity_problems', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('houler_id');
            $table->unsignedBigInteger('problem_id');
            $table->unsignedBigInteger('setup_unit_id')->nullable();
            $table->unsignedBigInteger('setup_id')->nullable();
            $table->time('hour_awal');
            $table->time('hour_akhir');
            $table->string('shift');
            $table->text('note')->nullable();
            $table->timestamps();

            $table->foreign('houler_id')->references('id')->on('unit_houlers');
            $table->foreign('problem_id')->references('id')->on('problems');
            $table->foreign('setup_unit_id')->references('id')->on('setup_units');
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
        Schema::dropIfExists('productivity_problems');
    }
}

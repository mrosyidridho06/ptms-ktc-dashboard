<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateProductivityProblemHoulers extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('productivity_problem_houlers', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('problem_id');
            $table->unsignedBigInteger('houler_id');
            $table->timestamps();

            $table->foreign('problem_id')->references('id')->on('productivity_problems');
            $table->foreign('houler_id')->references('id')->on('unit_houlers');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('productivity_problem_houlers');
    }
}

<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateUnitsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('unit_haulers', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('tag', 30)->unique()->index();
            $table->string('name', 30);
            $table->string('type')->nullabe();
            $table->unsignedBigInteger('area_id');
            $table->boolean('sync_status')->nullable();
            $table->string('sync_message')->nullable();
            $table->timestamps();

            $table->foreign('area_id')->references('id')->on('areas');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('units');
    }
}

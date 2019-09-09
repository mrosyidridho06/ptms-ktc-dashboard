<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateUnitHoulerTagsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('unit_houler_tags', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('houler_id');
            $table->string('tag', 24)->nullable()->unique();
            $table->unsignedInteger('sequence');
            $table->timestamps();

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
        Schema::dropIfExists('unit_houler_tags');
    }
}

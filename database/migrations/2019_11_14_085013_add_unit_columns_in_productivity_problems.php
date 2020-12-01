<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddUnitColumnsInProductivityProblems extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('productivity_problems', function (Blueprint $table) {
            $table->enum('unit_category', ['houler', 'loader'])->nullable()->after('setup_unit_id');
            $table->unsignedBigInteger('unit_id')->nullable()->after('unit_category');
            $table->unsignedBigInteger('move_unit_id')->nullable()->after('unit_id');
            $table->unsignedBigInteger('unit_operator_id')->nullable()->after('move_unit_id');
            $table->foreign('unit_operator_id')->references('id')->on('persons');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('productivity_problems', function (Blueprint $table) {
            //
        });
    }
}

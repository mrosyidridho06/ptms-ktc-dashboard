<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddSetupIdOnProductivityProblems extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('productivity_problems', function (Blueprint $table) {
            $table->unsignedBigInteger('setup_id')->nullable()->after('problem_id');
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
        Schema::table('productivity_problems', function (Blueprint $table) {
            //
        });
    }
}

<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddSetupDateColumnToProductivityProblemTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('productivity_problems', function (Blueprint $table) {
            $table->date('setup_date')->nullable()->after('setup_id');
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
            $table->dropColumn('setup_date');
        });
    }
}

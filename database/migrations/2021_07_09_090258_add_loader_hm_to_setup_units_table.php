<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddLoaderHmToSetupUnitsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('setup_units', function (Blueprint $table) {
            $table->unsignedBigInteger('loader_hourmeter_awal')->default(0)->after('loader_id');
            $table->unsignedBigInteger('loader_hourmeter_akhir')->default(0)->after('loader_hourmeter_awal');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('setup_units', function (Blueprint $table) {
            $table->dropColumn(['loader_hourmeter_awal', 'loader_hourmeter_akhir']);
        });
    }
}

<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddLocationToProblemTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('productivity_problems', function (Blueprint $table) {
            $table->string('hourmeter')->nullable()->after('shift');
            $table->string('kilometer')->nullable()->after('shift');
            $table->string('location')->after('shift')->nullable();
            $table->date('date')->after('note');
            $table->boolean('is_all_unit')->default(false)->after('note');
            $table->time('hour_awal')->nullable()->change();
            $table->time('hour_akhir')->nullable()->change();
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

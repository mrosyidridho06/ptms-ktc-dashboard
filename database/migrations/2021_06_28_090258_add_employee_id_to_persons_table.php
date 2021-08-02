<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddEmployeeIdToPersonsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('persons', function (Blueprint $table) {
            $table->string('employee_id')->unique()->nullable()->after('position');
            $table->string('name', 100)->index()->change();
            $table->string('position',100)->index()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('persons', function (Blueprint $table) {
            $table->dropColumn('employee_id');
            // $table->dropUnique('persons_employee_id_unique');
            $table->dropIndex(['name', 'position']);
        });
    }
}

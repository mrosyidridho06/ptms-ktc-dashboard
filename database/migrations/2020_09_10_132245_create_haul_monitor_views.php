<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateHaulMonitorViews extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // config()->set('database.connections.mysql.strict', false);
        // DB::reconnect();

        // DB::statement("
        //     CREATE OR REPLACE VIEW views_haul_monitors AS
        //     (
        //         SELECT
        //             haulmonitor.id,
        //             haulmonitor.setup_id,
        //             haulmonitor._id,
        //             supervisor.name as supervisor,
        //             foreman.name as foreman,
        //             pit,
        //             blok,
        //             disposal_id,
        //             disposal.name as disposal,
        //             loader_model.name as loader_model,
        //             loader_id,
        //             operator_id,
        //             operator.name as operator,
        //             houler_model.name as houler_model, 
        //             houler_id,
        //             driver_id,
        //             driver.name as driver,
        //             shift,
        //             time,
        //             date_in_disposal,
        //             distance,
        //             vessel,
        //             setup_date,
        //             haulmonitor.created_at,
        //             haulmonitor.updated_at
        //         FROM `app_haul_monitors` haulmonitor
        //         JOIN `app_persons` supervisor ON supervisor.id = supervisor_id
        //         JOIN `app_persons` foreman ON foreman.id = foreman_id
        //         JOIN `app_disposals` disposal ON disposal.id = disposal_id
        //         JOIN `app_persons` operator ON operator.id = operator_id
        //         JOIN `app_persons`driver ON driver.id = driver_id
        //         JOIN `app_unit_loaders` loader ON loader.id_exc = loader_id
        //         JOIN `app_unit_models` loader_model ON loader_model.id = loader.model_id
        //         JOIN `app_unit_houlers` houler ON houler.id = houler_id
        //         JOIN `app_unit_models` houler_model ON houler_model.id = houler.model_id
        //     )
        // ");

        // config()->set('database.connections.mysql.strict', true);
        // \DB::reconnect();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // DB::statement("DROP VIEW views_haul_monitors");
    }
}

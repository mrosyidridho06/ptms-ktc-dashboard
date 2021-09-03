<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use DB;

class DbArt extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'db-art:view {name*} {--T|trigger}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Migrate view table and trigger.
    db-art:view 
    {name*} names of views, 1 or more [\'monitor\', \'tdp\', \'hourly\', \'hm\', \'all\'] 
    {--T|trigger} include 2 triggers for setup_date before inserting data to haul_monitors and productivity_problems';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $views = $this->argument('name');
        $availables = ['monitor', 'hourly', 'tdp', 'hm', 'all'];
        foreach ($views as $view) {
            if ( !in_array($view, $availables) ) {
                $this->error('opsi nama view: '.$view.' tidak ditemukan!');
                return ;
            }
            if ($view == 'all') {
                foreach($availables as $av) {
                    if ($av != 'all') {
                        $this->$av();
                    }
                }
            } else {
                $this->$view();
            }
        }
        if($this->option('trigger')) $this->triggers();
    }

    protected function executeQuery($query)
    {
        config()->set('database.connections.mysql.strict', false);
        DB::reconnect();

        DB::statement($query);
        config()->set('database.connections.mysql.strict', true);
        \DB::reconnect();
    }

    protected function monitor()
    {
        $query = "
            CREATE OR REPLACE VIEW views_haul_monitors AS
            (
                SELECT
                    haulmonitor.id,
                    haulmonitor.setup_id,
                    haulmonitor._id,
                    supervisor.name as supervisor,
                    foreman.name as foreman,
                    pit,
                    blok,
                    disposal_id,
                    disposal.name as disposal,
                    loader_model.name as loader_model,
                    loader_id,
                    operator_id,
                    operator.name as operator,
                    houler_model.name as houler_model, 
                    houler_id,
                    driver_id,
                    driver.name as driver,
                    shift,
                    time,
                    date_in_disposal,
                    distance,
                    vessel,
                    setup_date,
                    haulmonitor.created_at,
                    haulmonitor.updated_at
                FROM `app_haul_monitors` haulmonitor
                JOIN `app_persons` supervisor ON supervisor.id = supervisor_id
                JOIN `app_persons` foreman ON foreman.id = foreman_id
                JOIN `app_disposals` disposal ON disposal.id = disposal_id
                JOIN `app_persons` operator ON operator.id = operator_id
                JOIN `app_persons`driver ON driver.id = driver_id
                JOIN `app_unit_loaders` loader ON loader.id_exc = loader_id
                JOIN `app_unit_models` loader_model ON loader_model.id = loader.model_id
                JOIN `app_unit_houlers` houler ON houler.id = houler_id
                JOIN `app_unit_models` houler_model ON houler_model.id = houler.model_id
            )
        ";
        $this->executeQuery($query);
        $this->info('views_haul_monitors recreated');
    }

    protected function hourly()
    {
        $query = "
            CREATE OR REPLACE VIEW views_report_hourly AS
            (
                SELECT
                    supervisor.name as supervisor,
                    supervisor.employee_id as supervisor_emp_id,
                    foreman.name as foreman,
                    foreman.employee_id as foreman_emp_id,
                    pit,
                    blok,
                    disposal_id,
                    disposal.name as disposal,
                    loader_model.name as loader_model,
                    loader_id,
                    operator_id,
                    operator.name as operator,
                    operator.employee_id as operator_emp_id,
                    houler_model.name as houler_model, 
                    houler_id,
                    driver_id,
                    driver.name as driver,
                    driver.employee_id as driver_emp_id,
                    shift,
                    HOUR(`time`) as time,
                    date_in_disposal,
                    setup_date,
                    distance,
                    COUNT(haulmonitor.id) as ritasi,
                    vessel,
                    (COUNT(haulmonitor.id) * vessel) as bcm
                FROM `app_haul_monitors` haulmonitor
                JOIN `app_persons` supervisor ON supervisor.id = supervisor_id
                JOIN `app_persons` foreman ON foreman.id = foreman_id
                JOIN `app_disposals` disposal ON disposal.id = disposal_id
                JOIN `app_persons` operator ON operator.id = operator_id
                JOIN `app_persons`driver ON driver.id = driver_id
                JOIN `app_unit_loaders` loader ON loader.id_exc = loader_id
                JOIN `app_unit_models` loader_model ON loader_model.id = loader.model_id
                JOIN `app_unit_houlers` houler ON houler.id = houler_id
                JOIN `app_unit_models` houler_model ON houler_model.id = houler.model_id
                WHERE date_in_disposal > DATE_SUB(NOW(), INTERVAL 3 MONTH)
                GROUP BY 
                    houler_id,
                    HOUR(`time`),
                    date_in_disposal,
                    setup_date,
                    supervisor,
                    supervisor_emp_id,
                    foreman,
                    foreman_emp_id,
                    pit,
                    blok,
                    disposal_id,
                    disposal,
                    loader_model,
                    loader_id,
                    operator_id,
                    operator,
                    operator_emp_id,
                    houler_model,
                    driver_id,
                    driver,
                    driver_emp_id,
                    shift,
                    distance,
                    vessel
            )
        ";
        $this->executeQuery($query);
        $this->info('views_report_hourly recreated');
    }

    protected function tdp()
    {
        $query = "
            CREATE OR REPLACE VIEW views_total_daily_production AS
            (
                SELECT 
                    `date`, 
                    COUNT(DISTINCT monitor.houler_id) as total_units,
                    COUNT(DISTINCT monitor.id) as total_ritasi,
                    COALESCE((SELECT SUM(vessel) FROM `app_haul_monitors` WHERE `setup_date` = setup.date), 0) as total_production,
                    setup.disposal_id
                FROM `app_setups` setup 
                LEFT JOIN `app_haul_monitors` monitor ON setup.id = monitor.setup_id  
                LEFT JOIN `app_setup_units` unit ON setup.id = unit.setup_id
                WHERE `date` > DATE_SUB(NOW(), INTERVAL 3 MONTH)
                GROUP BY `date`, setup.disposal_id
            )
        ";
        $this->executeQuery($query);
        $this->info('views_total_daily_production recreated');
    }

    protected function hm()
    {
        $query = "
            CREATE OR REPLACE VIEW views_hourmeters AS
            (
                SELECT 
                    setup.`date` as setup_date, 
                    setup.shift,
                    CASE 
                        WHEN person.id = driver_id THEN houler_id
                        ELSE loader_id
                    END as unit_id,
                    person.employee_id,
                    person.name as employee_name,
                    CASE 
                        WHEN person.id = driver_id THEN hourmeter_awal
                        ELSE loader_hourmeter_awal
                    END as hm_start,
                    CASE 
                        WHEN person.id = driver_id THEN hourmeter_akhir
                        ELSE loader_hourmeter_akhir
                    END as hm_finish
                FROM `app_setup_units` setup_unit 
                LEFT JOIN `app_setups` setup ON setup.id = setup_unit.setup_id
                LEFT JOIN `app_persons` person ON setup_unit.operator_id = person.id OR setup_unit.driver_id = person.id
                GROUP BY `setup_date`, shift, unit_id, employee_id, employee_name, hm_start, hm_finish

            )
        ";
                // SELECT 
                //     setup.`date` as setup_date, 
                //     setup.shift,
                //     houler_id as unit_id,
                //     person.employee_id,
                //     person.name as employee_name,
                //     hourmeter_awal as hm_start,
                //     hourmeter_akhir as hm_finish
                // FROM `app_setup_units` setup_unit 
                // LEFT JOIN `app_setups` setup ON setup.id = setup_unit.setup_id
                // LEFT JOIN `app_persons` person ON setup_unit.driver_id = person.id    
                // UNION SELECT
                // setup.`date` as setup_date, 
                //     setup.shift,
                //     loader_id as unit_id,
                //     person.employee_id,
                //     person.name as employee_name,
                //     loader_hourmeter_awal as hm_start,
                //     loader_hourmeter_akhir as hm_finish
                // FROM `app_setup_units` setup_unit
                // LEFT JOIN `app_setups` setup ON setup.id = setup_unit.setup_id
                // LEFT JOIN `app_persons` person ON setup_unit.operator_id = person.id
                // GROUP BY `setup_date`, shift, unit_id, employee_id, employee_name, hm_start, hm_finish
                // mysql 5.7 bug won't allow this union syntax
                
        // SELECT 
        //     setup.`date` as setup_date, 
        //     setup.shift,
        //     CASE 
        //         WHEN person.position = 'driver' THEN houler_id
        //         ELSE loader_id
        //     END as unit_id,
        //     person.employee_id,
        //     person.name as employee_name,
        //     CASE 
        //         WHEN person.position = 'driver' THEN hourmeter_awal
        //         ELSE loader_hourmeter_awal
        //     END as hm_start,
        //     CASE 
        //         WHEN person.position = 'driver' THEN hourmeter_akhir
        //         ELSE loader_hourmeter_akhir
        //     END as hm_finish
        // FROM `app_setup_units` setup_unit 
        // LEFT JOIN `app_setups` setup ON setup.id = setup_unit.setup_id
        // LEFT JOIN `app_persons` person ON setup_unit.operator_id = person.id OR setup_unit.driver_id = person.id
        // GROUP BY `setup_date`, shift, unit_id, employee_id, employee_name, hm_start, hm_finish
        // houler_id as unit_id, case is more general in dbs than if
        // possible bugs: if driver changed to operator in persons table, if one loader operated by more than one person
        // these bugs are possibly user's manual data insert/edit to db cause dashboard doesnt support said features
        $this->executeQuery($query);
        $this->info('views_hourmeters recreated');
    }

    protected function triggers()
    {
        DB::unprepared("
            DROP TRIGGER IF EXISTS `fill_setup_date_before_insert_haul_monitors`;
            DELIMITER $$
            CREATE TRIGGER `fill_setup_date_before_insert_haul_monitors` BEFORE INSERT ON `app_haul_monitors` FOR EACH ROW BEGIN
                DECLARE setup_date date;
                SELECT `date` INTO @setup_date FROM app_setups WHERE id = NEW.setup_id;
                SET NEW.setup_date = @setup_date;
            END$$
            DELIMITER ;            	
        ");
        $this->info('fill_setup_date_before_insert_haul_monitors trigger recreated');

        DB::unprepared("
            DROP TRIGGER IF EXISTS `fill_setup_date_before_insert_productivity_problems`;
            DELIMITER $$
            CREATE TRIGGER `fill_setup_date_before_insert_productivity_problems` BEFORE INSERT ON `app_productivity_problems` FOR EACH ROW BEGIN
                DECLARE setup_date date;
                SELECT `date` INTO @setup_date FROM app_setups WHERE id = NEW.setup_id;
                SET NEW.setup_date = @setup_date;
            END$$
            DELIMITER ;
        ");
        $this->info('fill_setup_date_before_insert_productivity_problems trigger recreated');
    }
}

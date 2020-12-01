<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use App\Models\ProductivityProblem;
use App\Models\SetupUnit;

class AdjustmentProductivityProblem extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $table = 'productivity_problem_houlers';

        if(!Schema::hasTable($table)){
            $this->command->warn('Tidak ada data');
            return;
        }

        $problem_houlers = DB::table($table)->get();
        $this->command->info($problem_houlers->count() . ' data  berhasil ditemukan');
        sleep(1);
        foreach($problem_houlers as $problem_houler){
            $problem = ProductivityProblem::find($problem_houler->problem_id);
            if($problem->is_all_unit){
                $problem->setup_unit_id = null;
                $problem->unit_category = null;
                $problem->unit_operator_id = null;
                $problem->unit_id = null;
            }else{
                $setupunit = SetupUnit::find($problem->setup_unit_id);
                $problem->unit_category = 'houler';
                $problem->unit_id = $problem_houler->houler_id;
                $problem->move_unit_id = $problem_houler->move_houler_id;
                $problem->unit_operator_id = $setupunit->driver_id;
            }
            $problem->save();
            $this->command->info('ID => ' . $problem->id . ' adjusted' );
        }
    }
}

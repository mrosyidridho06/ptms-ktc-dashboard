<?php

use Illuminate\Database\Seeder;
use App\Models\ProductivityProblem;

class AddSetupDateToProductivityProblem extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $problems = ProductivityProblem::whereNull('setup_date')->groupBy('setup_id')->get();
        foreach($problems as $problem){
            $this->command->info('update problem setup '.$problem->setup_id);
            $this->command->info(' tanggal ' . $problem->setup->date);
            DB::table('productivity_problems')->where('setup_id', $problem->setup_id)->update([
                'setup_date' => $problem->setup->date
            ]);
        }
    }
}

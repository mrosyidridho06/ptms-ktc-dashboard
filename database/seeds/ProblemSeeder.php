<?php

use Illuminate\Database\Seeder;
use App\Models\Problem;

class ProblemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $problems = [
            'MAINTENANCE' => 0,
            'ACCIDENT' => 0,
            'RAIN' => 1,
            'SLIPPERY' => 1,
            'TRAVEL' => 1,
            'REFUELING' => 1,
            'BLASTING' => 1,
            'A.O.U' => 1,
            'N.W.A' => 1
        ];

        foreach($problems as $problem => $working_delay){
            Problem::create([
                'name' => $problem,
                'is_working_delay' => $working_delay
            ]);
        }
    }
}

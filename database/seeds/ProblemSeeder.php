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
            'N.W.A' => 1,
	    'SAFETY TALK' => 1,
	    'P5M' => 1,
	    'P2H' => 1,
	    'LSL' => 1,
	    'LBL' => 1,
	    'LAB' => 1,
	    'LBE' => 1,
	    'WET' => 1,
	    'WNP' => 0,
	    'NO STANDBY' => 0,
	    'OTHER' => 0,
	    'FP' => 1,
	    'SLB' => 1,
	    'SERVICE' => 1,
	    'SBD' => 0,
	    'UBD' => 0,
	    'DEMO/PORTAL' => 0,
	    'STANDBY' => 0,
	    'NO FLEET' => 0,
	    'PRAY' => 1,
        ];

        foreach($problems as $problem => $working_delay){
            Problem::create([
                'name' => $problem,
                'is_working_delay' => $working_delay
            ]);
        }
    }
}

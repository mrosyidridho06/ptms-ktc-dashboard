<?php

use Illuminate\Database\Seeder;

use App\Models\HaulMonitor;
use App\Models\Disposal;
use App\Models\Unit;

class HaulMonitorSeed extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // for ($i=0; $i < rand(20, 50); $i++) { 
        //     for ($j=7; $j >= 0 ; $j--) { 
        //         foreach(Unit::all() as $unit){
        //             $haul = new HaulMonitor;
        //             $haul->tag = $unit->tag;
        //             $haul->_id = $i;
        //             $haul->disposal_id = $unit->area->disposal->id;
        //             $haul->front_loading = $unit->area->front_loading;
        //             $haul->loaded = $unit->loaded;
        //             $haul->distance = $unit->area->distance;
        //             $haul->driver = $unit->driver->name;
        //             $haul->date_in_disposal = now()->subDays(10 - $j);
        //             $haul->save();
        //         }
        //     }
        // }
    }
}

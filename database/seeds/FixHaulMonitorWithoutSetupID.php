<?php

use Illuminate\Database\Seeder;
use App\Models\Setup;
use App\Models\HaulMonitor;

class FixHaulMonitorWithoutSetupID extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $monitors = HaulMonitor::whereNull('setup_id')->get();

        foreach($monitors as $monitor){
            $condition = [
                'disposal_id' => $monitor->disposal_id,
                'shift' => $monitor->shift,
                'supervisor_id' => $monitor->supervisor_id,
                'foreman_id' => $monitor->foreman_id,
                'date' => $monitor->date_in_disposal->format('Y-m-d')
            ];
            
            $setup = Setup::where($condition)->first();

            if($setup){
                $this->command->info('assign setup_id: '. $setup->id . ' to haul_monitors id : '.$monitor->id);
                $monitor->setup_id = $setup->id;
                $monitor->save();
            }else{
                $this->command->error('setup not found , haul_monitors id : '.$monitor->id);
            }
            
        }
    }
}

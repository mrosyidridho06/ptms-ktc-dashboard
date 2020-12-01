<?php

use Illuminate\Database\Seeder;
use App\Models\HaulMonitor;

class AddSetupDateToHaulMonitor extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $monitors = HaulMonitor::whereNull('setup_date')->groupBy('setup_id')->get();

        foreach($monitors as $monitor){
            // dd($monitor->setup_id);
            $this->command->info('update monitor setup '.$monitor->setup_id.' tanggal ' . $monitor->setup->date);
            DB::table('haul_monitors')->where('setup_id', $monitor->setup_id)->update([
                'setup_date' => $monitor->setup->date
            ]);
        }
    }
}

<?php

use Illuminate\Database\Seeder;
use App\Models\Shift;

class ShiftSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $times = [
            ['Pagi', '08:00', '17:00'],
            ['Malam', '17:00', '05:00'],
        ];

        foreach ($times as $time) {
            Shift::create([
                'name' => $time[0],
                'start' => $time[1],
                'end' => $time[2],
            ]);
        }
    }
}

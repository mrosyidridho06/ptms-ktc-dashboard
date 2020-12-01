<?php

use App\Models\Shift;
use Carbon\Carbon;
use GuzzleHttp\Client;

function get_shift(){
    $pagi = Shift::where('name', 'Day')->first();
    $malam = Shift::where('name', 'Night')->first();
    $now = Carbon::parse(now()->format("H:i"));
    if($now->gte(Carbon::parse($pagi->start)) && $now->lte(Carbon::parse($pagi->end))){
        return $pagi;
    }
    
    $yesteday = $now->yesterday()->setTimeFromTimeString($malam->start);
    if($now->lte(Carbon::parse($malam->end)) && $now->gte($yesteday)){
        return $malam;
    }

    
    if($now->gte(Carbon::parse($pagi->end))){
        return $malam;
    }
    
    if($now->gte(Carbon::parse($malam->end))){
        return $pagi;
    }

    return $malam;
}

function request_client(){
    return new Client([], [
        'request.options' => [
            'exceptions' => false,
            'connect_timeout' => 2,
            'timeout' => 2
        ]
    ]);
}

function is_editable($model){
    $date = Carbon::parse($model->date);
    if($date->isSaturday() && now()->isMonday()){
        return true;
    }
    return $date->diffInDays(now()) <= 1;
}

/**
 * hasil translate function dari query builder yang ada di model ProductivityProblem method scopeInRangeHour
 * 
 * @param \Illuminate\Database\Eloquent\Collection $problemsBySetup - List problem berdasarkan setup
 * @param int $unitId - id unit bisa id loader atau id houler
 * @param string $clock - jam
 */
function check_has_problem(\Illuminate\Database\Eloquent\Collection $problemsBySetup, int $unitId, $clock){
    return (bool) $problemsBySetup->where('unit_id', $unitId)->filter(function($problem) use($clock) {
        $hour_awal = \Carbon\Carbon::parse($problem->hour_awal);
        $hour_akhir = \Carbon\Carbon::parse($problem->hour_akhir);
        $clock = \Carbon\Carbon::parse($clock.':00');

        return (
            ($hour_awal->format('H') == $clock->format('H') && $hour_akhir->gt($clock)) ||
            ($hour_akhir->gt($clock) && $hour_awal->lt($clock))
        );
    })->count();
}
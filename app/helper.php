<?php

use App\Models\Shift;
use Carbon\Carbon;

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

    return $malam;
}
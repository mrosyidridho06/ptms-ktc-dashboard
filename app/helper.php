<?php

use App\Models\Shift;
use Carbon\Carbon;

function get_shift(){
    $pagi = Shift::where('name', 'Pagi')->first();
    $malam = Shift::where('name', 'Malam')->first();
    $now = Carbon::parse(now()->format("H:i"));

    if($now->gte(Carbon::parse($pagi->start)) && $now->lte(Carbon::parse($pagi->end))){
        return $pagi;
    }

    if($now->gte(Carbon::parse($malam->start)) && $now->lte(Carbon::parse($malam->end))){
        return $malam;
    }
    
    return $pagi;
}
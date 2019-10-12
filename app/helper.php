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
            'connect_timeout' => 3.14
        ]
    ]);
}
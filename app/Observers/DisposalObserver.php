<?php

namespace App\Observers;
use GuzzleHttp\Client;

class DisposalObserver
{ 
    public function created($model)
    {
        $ip_address = $model->ip_address;
        $port = $model->port;
        
        $client = new Client(['base_uri' => $ip_address.':'.$port], [
            'request.options' => ['exceptions' => false]
        ]);
        
        $options = [
           'json' => [
               '_id' => $model->id,
               'name' => $model->name,
               'ip_address' => $ip_address,
               'port' => $port
           ]
        ];

        try {
            $response = $client->post("/api/info", $options);
            $model->setStatus(true);
        } catch (\Exception $e) {
            $model->setStatus(false, $e->getMessage());
        }
    }

    public function updated($model)
    {
        if($model->isDirty('sync_status')){
            return;
        }

        $ip_address = $model->ip_address;
        $port = $model->port;
        
        $client = new Client(['base_uri' => $ip_address.':'.$port], [
            'request.options' => ['exceptions' => false]
        ]);
        
        $options = [
           'json' => [
               '_id' => $model->id,
               'name' => $model->name,
               'ip_address' => $ip_address,
               'port' => $port
           ]
        ];

        try {
            $response = $client->post("/api/info", $options);
            $model->setStatus(true);
        } catch (\Exception $e) {
            $model->setStatus(false, $e->getMessage());
        }
    }
}

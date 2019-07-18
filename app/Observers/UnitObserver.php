<?php

namespace App\Observers;

use GuzzleHttp\Client;

class UnitObserver
{
    public function created($model)
    {
        // $client = new Client(['base_uri' => $model->area->disposal->host], [
        //     'request.options' => [
        //         'exceptions' => false
        //     ]
        // ]);

        // $options = [
        //     'json' => [
        //         'tag'  => $model->tag,
        //         'code' => $model->code,
        //         'name' => $model->name,
        //         'type' => $model->type,
        //         'front_loading' => $model->area->front_loading,
        //         'distance' => $model->area->distance,
        //         'morning_driver'
        //     ]
        // ];

        // try {
        //     $response = $client->post('/api/units', $options);
        //     $model->setStatus(true);
        // } catch (\Exception $e) {
        //     $model->setStatus(false, $e->getMessage());
        // }
    }
}

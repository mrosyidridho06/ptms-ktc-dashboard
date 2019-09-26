<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use GuzzleHttp\Client;

class Disposal extends Model
{
    protected $fillable = [
        'name',
        'ip_address',
        'port'
    ];

    protected $appends = [
        'host',
        'status',
        'is_deleteable'
    ];

    public function areas()
    {
        return $this->hasMany(Area::class);
    }

    public function getHostAttribute()
    {
        return $this->ip_address.':'.$this->port;
    }
    
    public function getStatusAttribute()
    {
        $status = ['success', 'Terhubung', ''];
        if(!$this->sync_status){
            $status = ['danger', 'Gagal Terhubung', $this->sync_message];
        }

        return "<span class='text-".$status[0]."' data-toggle=\"tooltip\" data-placement=\"top\" title=\"".$status[2]."\">".$status[1]."</span>";
    }

    public function getUrl($type)
    {
        $routes = [
            'setups' => $this->host.'/api/setups'
        ];

        return $routes[$type];
    }

    public function getIsDeleteableAttribute()
    {
        return true;
    }
    
    public function setStatus($status, $message = null)
    {
        $model = self::find($this->id);
        $model->sync_status = $status;
        $model->sync_message = $message;
        $model->save();
    }

    public function sync()
    {
        if(\config('app.sync') == false) return false;
        $ip_address = $this->ip_address;
        $port = $this->port;
        
        $client = new Client(['base_uri' => $ip_address.':'.$port], [
            'request.options' => [
                'exceptions' => false,
                'connect_timeout' => 3.14
            ]
        ]);
        
        $options = [
           'json' => [
               '_id' => $this->id,
               'name' => $this->name,
               'ip_address' => $ip_address,
               'port' => $port
           ]
        ];

        try {
            $response = $client->post("/api/info", $options);
            $this->setStatus(true);
            return true;
        } catch (\Exception $e) {
            $this->setStatus(false, $e->getMessage());
            return false;
        }
    }

    public function deleteSync()
    {
        $client = new Client(['base_uri' => $this->host], [
            'request.options' => ['exceptions' => false]
        ]);

        $this->delete();
        if(\config('app.sync') == false) return false;
        
        try {
            $client->delete('/api/info');
            request()->session()->flash('success', $this->name.' berhasil dihapus');
        } catch (\Throwable $th) {
            request()->session()->flash('errors', 'Menghapus gagal, Gagal terhubung dengan disposal <u>'.$this->name . '</u> host: '. $this->host);
        }
    }
}

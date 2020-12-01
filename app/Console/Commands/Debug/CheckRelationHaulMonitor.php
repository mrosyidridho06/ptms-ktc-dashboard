<?php

namespace App\Console\Commands\Debug;

use Illuminate\Console\Command;
use App\Models\HaulMonitor;

class CheckRelationHaulMonitor extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'debug:check-relation-monitors';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check relation di haul monitors';

    protected $relations = [
        'setup_id' => [
            \App\Models\Setup::class,
            'id'
        ],
        'supervisor_id' => [
            \App\Models\Person::class,
            'id'
        ],
        'foreman_id' => [
            \App\Models\Person::class,
            'id'
        ],
        'disposal_id' => [
            \App\Models\Disposal::class,
            'id'
        ],
        'loader_id' => [
            \App\Models\UnitLoader::class,
            'id_exc'
        ],
        'operator_id' => [
            \App\Models\Person::class,
            'id'
        ],
        'houler_id' => [
            \App\Models\UnitHouler::class,
            'id'
        ],
        'driver_id' => [
            \App\Models\Person::class,
            'id'
        ],
    ];
    
    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $list_relations = collect(\Schema::getColumnListing('haul_monitors'))->filter(function($relation){
            return \str_contains($relation, '_id') && $relation !== '_id';
        })->values()->toArray();

        
        $relation_for_check = $this->choice('Relasi mana yang akan di cek ?', array_merge($list_relations, ['semuanya']));
        
        if($relation_for_check == 'semuanya'){
            foreach($list_relations as $relation){
                $this->checkRelations($relation);
                $this->line('--------------------------------');
            }
            return;
        }
        
        $this->checkRelations($relation_for_check);
    }

    public function checkRelations($relation_for_check)
    {
        $this->line('relasi yang dipilih : '. $relation_for_check);
        
        $monitors = HaulMonitor::groupBy($relation_for_check)->pluck($relation_for_check);

        $this->line($monitors->count().' '. $relation_for_check . ' yang ditemukan di table haul monitors');
        
        $config = $this->relations[$relation_for_check];
        $model = app()->make($config[0]);
        $foreign_key = $config[1];

        $this->line('mengambil id dari table relasi');

        $list_foreign = $model->pluck($foreign_key);


        $this->line('mulai membandingkan ....');

        // cek apakah id yang di haul monitor apakah ada di relasi atau tidak
        $diff = $monitors->diff($list_foreign);

        $this->line('hasil :');
        if($total = $diff->count()){
            $this->error($total. ' tidak ditemukan, kemungkinan data kehapus');
            $this->error("Silahkan check $foreign_key di table {$model->getTable()}");
            foreach($diff as $id){
                $this->error("$foreign_key : $id");
            }
            return $this->error('Relasi tidak ok');
        }

        return $this->info('Relasi ok !');
    }
}

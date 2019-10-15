<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use App\Models\Person;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class SummaryExport implements FromView, ShouldAutoSize
{
    use Exportable;

    public function view(): View
    {
        $datas = [];
        $position = 'operator|foreman|supervisor|driver';
        $model = Person::position($position);
        if($name = request()->query('name')){
            $model = $model->where('name', 'like', '%'.$name.'%');
        }
        $collection = $model->get();
        $groupByPerson = $collection->groupBy('position');
        $positions = $groupByPerson->keys();
        $maxTotal = count($groupByPerson->max());
        $start = 1;
        $i = 1;

        $index_group=0;
        foreach($groupByPerson as $position => $persons ){
            for($num=0; $num<$maxTotal; $num++){
                $person = isset($persons[$num]) ? $persons[$num] : null;
                if($position == 'driver'){
                    $collect_data = [
                        $person ? $person->name  : null,
                        $person ? ($person->setupunits()->first()->houler->model->name ?? null): null,
                        $person ? $person->totalRitasi() : null,
                        $person ? $person->totalBCM() : null,
                        null, 
                        null
                    ];
                }else {
                    $collect_data = [
                        $person ? $person->name  : null,
                        $person ? $person->totalRitasi() : null,
                        $person ? $person->totalBCM() : null,
                        null, 
                        null
                    ];
                }

                $index_data = 0;
                for ($index_person=$start; $index_person < $start + count($collect_data) ; $index_person++) { 
                    $datas[$num][$index_person] = isset($collect_data[$index_data]) ? $collect_data[$index_data] : null;
                    $index_data++;
                }
            }
            $start += count($collect_data);
            $index_group++;
        }
        
        return view('pages.report.summary-export', compact('datas', 'positions'));
    }
}
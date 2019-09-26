<?php

namespace App\Imports;

use App\Models\UnitHouler;
use App\Models\UnitModel;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class UnitHoulerImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        if(UnitHouler::where('id', $row['id'])->count()) return;
        
        $model = UnitModel::firstOrCreate([
            'name' => $row['model'],
            'category' => 'houler'
        ]);

        
        return new UnitHouler([
            'id' => $row['id'],
            'model_id' => $model->id,
            'bcm' => $row['bcm']
        ]);
    }

}
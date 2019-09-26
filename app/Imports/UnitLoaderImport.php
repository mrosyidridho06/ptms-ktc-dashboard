<?php

namespace App\Imports;

use App\Models\UnitLoader;
use App\Models\UnitModel;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class UnitLoaderImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        if(UnitLoader::where('id_exc', $row['id_exc'])->count() || (empty($row['model']) && empty($row['id_exc']) && empty($row['brand']))) return;
        
        $model = UnitModel::firstOrCreate([
            'name' => $row['model'],
            'category' => 'loader'
        ]);

        
        return new UnitLoader([
            'id_exc' => $row['id_exc'],
            'model_id' => $model->id,
            'brand' => $row['brand']
        ]);
    }

}
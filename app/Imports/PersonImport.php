<?php

namespace App\Imports;

use App\Models\Person;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class PersonImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        $positions = ['supervisor', 'foreman', 'operator', 'driver'];
        if(Person::where('employee_id', $row['employee_id'])->count() || empty($row['name']) || empty($row['position']) || empty($row['employee_id']) || !in_array($row['position'], $positions) ) return;
        
        return new Person([
            'employee_id' => $row['employee_id'],
            'name' => $row['name'],
            'position' => $row['position']
        ]);
    }

}
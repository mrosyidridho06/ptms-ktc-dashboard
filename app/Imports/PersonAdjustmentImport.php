<?php

namespace App\Imports;

use DB;
use App\Models\Person;
// use Illuminate\Support\Collection;
// use Maatwebsite\Excel\Concerns\Importable;
// use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class PersonAdjustmentImport implements ToModel, WithHeadingRow
{
    // use Importable;

    public function model(array $row)
    {
        $ids = explode(',', (string) $row['ids']);
        // dd($ids);
        // || empty($row['employee_id'])
        if(Person::where('id', $row['chosen_id'])->count() == 0 || empty($row['ids']) || !in_array($row['chosen_id'], $ids) ) return;
        $columns = ['supervisor_id', 'foreman_id', 'operator_id', 'driver_id'];
        foreach ($ids as $id) {
            foreach($columns as $col) {
                if ($col == 'supervisor_id' || $col == 'foreman_id') {
                    DB::table('setups')->where($col, $id)->update([$col => $row['chosen_id']]);
                } else {
                    DB::table('setup_units')->where($col, $id)->update([$col => $row['chosen_id']]);
                }
                DB::table('haul_monitors')->where($col, $id)->update([$col => $row['chosen_id']]);
                DB::table('productivity_problems')->where('unit_operator_id', $id)->update(['unit_operator_id' => $row['chosen_id']]);
            }
        } 
        Person::whereIn('id', $ids)->where('id', '!=', $row['chosen_id'])->delete();
        Person::where('id', $row['chosen_id'])->update(['employee_id' => $row['employee_id']]);
    }

    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    // public function collection(Collection $rows)
    // {
    //     foreach ($rows as $row) {
    //         $ids = explode(',', (string) $row['ids']);
    //         if(Person::where('id', $row['chosen_id'])->count() == 0 || empty($row['ids']) || empty($row['employee_id']) || !in_array($row['chosen_id'], $ids) ) return;
    //         $columns = ['supervisor_id', 'foreman_id', 'operator_id', 'driver_id'];
    //         foreach ($ids as $id) {
    //             foreach($columns as $col) {
    //                 if ($col == 'supervisor_id' || $col == 'foreman_id') {
    //                     DB::table('setups')->where($col, $id)->update([$col => $row['chosen_id']]);
    //                 } else {
    //                     DB::table('setup_units')->where($col, $id)->update([$col => $row['chosen_id']]);
    //                 }
    //                 DB::table('haul_monitors')->where($col, $id)->update([$col => $row['chosen_id']]);
    //                 DB::table('productivity_problems')->where('unit_operator_id', $id)->update(['unit_operator_id' => $row['chosen_id']]);
    //             }
    //         } 
    //         Person::whereIn('id', $ids)->where('id', '!=', $row['chosen_id'])->delete();
    //         Person::where('id', $row['chosen_id'])->update(['employee_id' => $row['employee_id']]);
    //     }
    // }

}
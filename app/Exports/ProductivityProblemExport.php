<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\Exportable;
use App\Models\Views\HaulMonitorView;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use App\Models\ProductivityProblem;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class ProductivityProblemExport implements FromQuery, WithMapping, WithHeadings, ShouldAutoSize
{
    use Exportable;

    public $count = 0;

    public function query()
    {
        return ProductivityProblem::getQueryDatatable();
    }

    public function map($model): array
    {
        $this->count++;
        return [
            $this->count,
            $model->unit_id,
            $model->driver,
            $model->problem_name,
            $model->hour_awal,
            $model->hour_akhir,
            $model->hourmeter,
            $model->kilometer,
            $model->location,
            $model->shift,
            $model->note,
            $model->setup_date,
        ];
    }

    public function headings(): array
    {
        return [
            'NO',
            'UNIT',
            'DRIVER',
            'PROBLEM',
            'IN',
            'OUT',
            'HOURMETER',
            'KILOMETER',
            'LOCATION',
            'SHIFT',
            'KET',
            'DATE',
        ];
    }
}
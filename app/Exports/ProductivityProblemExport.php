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
        $model = ProductivityProblem::filters(request());
        return $model;
    }

    public function map($model): array
    {
        $this->count++;
        return [
            $this->count,
            $model->setupunits->houler_id,
            $model->setupunits->driver->name,
            $model->problem_name,
            $model->hour_awal,
            $model->hour_akhir,
            $model->location,
            $model->shift,
            $model->note,
            $model->date,
        ];
    }

    public function headings(): array
    {
        return [
            'NO',
            'HOULER',
            'DRIVER',
            'PROBLEM',
            'IN',
            'OUT',
            'LOCATION',
            'SHIFT',
            'NOTE',
            'DATE',
        ];
    }
}
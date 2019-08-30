<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\Exportable;
use App\Models\Views\ReportHourly;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class ReportHourlyExport implements FromQuery, WithMapping, WithHeadings, ShouldAutoSize
{
    use Exportable;

    public $count = 0;

    public function query()
    {
        $request = request();
        $model = ReportHourly::query();

        if($request->query('start_date') && $request->query('end_date')) {
            $model = $model->periode([
                $request->query('start_date'),
                $request->query('end_date')
            ]);
        }
        return $model;
    }

    public function map($report): array
    {
        $this->count++;
        return [
            $this->count,
            $report->hour,
            $report->date,
            $report->tag,
            $report->unit,
            $report->operator,
            $report->ritasi,
            $report->loaded,
            $report->distance
        ];
    }

    public function headings(): array
    {
        return [
            'NO',
            'HOUR',
            'DATE',
            'ID TAG',
            'UNIT HOULER',
            'OPERATOR',
            'RITASI',
            'LOADED (BCM)',
            'DISTANCE'
        ];
    }
}
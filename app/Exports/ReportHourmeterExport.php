<?php

namespace App\Exports;

use App\Models\Views\Hourmeter;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use \Carbon\Carbon;

class ReportHourmeterExport implements FromQuery, WithMapping, WithHeadings, ShouldAutoSize
{
    use Exportable;

    public $count = 0;

    public function query()
    {
        $model = Hourmeter::filters(request());
        return $model;
    }

    public function map($report): array
    {
        $this->count++;
        $date = Carbon::parse($report->setup_date);
        return [
            $this->count,
            $date->format('l, F d, Y'),
            strtoupper($report->shift),
            $report->unit_id,
            $report->employee_id,
            $report->employee_name,
            $report->hm_start,
            $report->hm_finish
        ];
    }

    public function headings(): array
    {
        return [
            'NO',
            'DATE',
            'SHIFT',
            'UNIT ID',
            'EMPLOYEE ID',
            'EMPLOYEE NAME',
            'HM START',
            'HM FINISH'
        ];
    }
}
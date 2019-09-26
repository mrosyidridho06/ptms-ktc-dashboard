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
        $model = ReportHourly::filters(request());
        return $model;
    }

    public function map($report): array
    {
        $this->count++;
        return [
            $this->count,
            $report->supervisor,
            $report->foreman,
            $report->pit,
            $report->blok,
            $report->disposal,
            $report->loader_model,
            $report->loader_id,
            $report->operator,
            $report->houler_model,
            $report->houler_id,
            $report->driver,
            $report->shift,
            $report->time,
            $report->date_in_disposal,
            $report->ritasi,
            $report->distance,
            $report->vessel,
            $report->bcm,
        ];
    }

    public function headings(): array
    {
        return [
            'NO',
            'SUPERVISOR',
            'FOREMAN',
            'PIT',
            'BLOK',
            'DUMPING',
            'TIPE EXCA',
            'ID EXCA',
            'NAMA OPR.',
            'TIPE',
            'ID HOULER',
            'NAMA DRIVER',
            'SHIFT',
            'JAM',
            'DATE IN DISPOSAL',
            'RET',
            'JARAK',
            'VESSEL',
            'BCM'
        ];
    }
}
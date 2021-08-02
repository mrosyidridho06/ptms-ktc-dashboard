<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\Exportable;
use App\Models\Views\ReportHourly;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use \Carbon\Carbon;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\RegistersEventListeners;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class ReportHourlyExport implements FromQuery, WithMapping, WithHeadings, ShouldAutoSize, WithEvents, WithColumnFormatting
{
    use Exportable, RegistersEventListeners;

    public $count = 0;

    public function query()
    {
        $model = ReportHourly::filters(request());
        return $model;
    }

    public function map($report): array
    {
        // $this->count++;
        $date = Carbon::parse($report->date_in_disposal);;
        return [
            $date->format('l, F d, Y'),
            $date->week(),
            $report->supervisor,
            $report->supervisor_emp_id,
            $report->foreman,
            $report->foreman_emp_id,
            $report->pit,
            $report->blok,
            '',
            $report->disposal,
            '',
            $report->loader_model,
            $report->loader_id,
            $report->operator,
            $report->operator_emp_id,
            $report->houler_model,
            $report->houler_id,
            $report->driver,
            $report->driver_emp_id,
            strtoupper($report->shift),
            $report->time == 0 ? 24 : $report->time,
            $report->ritasi,
            $report->distance,
            $report->vessel,
            $report->bcm,
            config('app.site')
        ];
    }

    public function headings(): array
    {
        return [
            'TGL',
            'WEEK',
            'Supervisor',
            'Supervisor_ID',
            'Foreman',
            'Foreman_ID',
            'PIT',
            'Blok',
            'Seam',
            'Dump',
            'Fleet',
            'Tipe Exca',
            'ID Exca',
            'Nama Opr.',
            'Operator_ID',
            'Tipe Unit',
            'ID DT/ADT/HD',
            'NAMA DRIVER',
            'Driver_ID',
            'SHIFT',
            'JAM',
            'RET',
            'JARAK',
            'VESSEL',
            'PROD (BCM)',
            'SITE'
        ];
    }

    public function registerEvents(): array
    {
        return array(
            AfterSheet::class => function(AfterSheet $event) {
                $event->sheet->getDelegate()->setAutoFilter('A1:'.$event->sheet->getDelegate()->getHighestColumn().'1');
                $event->sheet->freezePane('A2');
            }
        );
    }

    public function columnFormats(): array
    {
        return [
            'JAM' => 'NumberFormat::FORMAT_DATE_TIME3'
        ];
    }
}

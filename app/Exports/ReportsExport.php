<?php

namespace App\Exports;

use App\Models\Report;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ReportsExport implements FromQuery, WithHeadings, WithMapping
{
    use Exportable;

    public function map($report): array
    {
        return [
            $report->record->user->charging->name ?? "N/A",
            $report->total_reponses ?? "N/A",
            $report->total_employees ?? "N/A",
            $report->percentage ? number_format($report->percentage, 2) . "%" : "N/A",
        ];
    }

    public function headings(): array
    {
        return ["Charging", "Total Responses", "Total Employees", "Percentage"];
    }

    public function query()
    {
        return Report::with("record.surveyForm", "record.user.charging");
    }
}
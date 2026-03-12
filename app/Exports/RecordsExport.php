<?php

namespace App\Exports;

use App\Models\Record;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class RecordsExport implements FromQuery, WithHeadings, WithMapping
{
    use Exportable;

    protected $surveyFormId;

    public function __construct($surveyFormId = null)
    {
        $this->surveyFormId = $surveyFormId;
    }

    public function map($record): array
    {
        $chargingNames =
            $record->surveyForm?->chargings?->pluck("name")->implode(", ") ??
            "N/A";

        return [
            $record->surveyForm->name ?? "N/A",
            $record->date_taken?->format("F Y") ?? "N/A",
            $chargingNames,
        ];
    }

    public function headings(): array
    {
        return ["Survey Form", "Month", "Charging"];
    }

    public function query()
    {
        return Record::with("surveyForm.chargings")->when(
            $this->surveyFormId,
            function ($query) {
                $query->where("survey_form_id", $this->surveyFormId);
            }
        );
    }
}

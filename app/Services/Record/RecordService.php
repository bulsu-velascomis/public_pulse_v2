<?php

namespace App\Services\Record;

use App\Models\Record;

class RecordService
{
    public function getRecords($status)
    {
        $record = Record::with([
            "surveyForm",
            "surveyForm.chargings",
        ])
            ->when($status === "inactive", function ($query) {
                $query->onlyTrashed();
            })
            ->useFilters()
            ->dynamicPaginate();

        return $record;
    }

    public function createRecord(array $data): Record
    {
        return Record::create($data);
    }
}

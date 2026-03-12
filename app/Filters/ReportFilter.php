<?php

namespace App\Filters;

use Essa\APIToolKit\Filters\QueryFilters;

class ReportFilter extends QueryFilters
{
    protected array $allowedFilters = ['charging_id', 'survey_form_id', 'date_taken'];

    protected array $columnSearch = [
            'record_id',
            'survey_form_id',
            'charging_id',
            'date_taken'
    ];
}

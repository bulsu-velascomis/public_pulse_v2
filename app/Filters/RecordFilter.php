<?php

namespace App\Filters;

use Essa\APIToolKit\Filters\QueryFilters;

class RecordFilter extends QueryFilters
{
    protected array $allowedFilters = [
        'survey_form_id',
        'user_id',
        'date_taken',
    ];

    protected array $columnSearch = [
        'survey_form_id',
        'user_id',
    ];
}

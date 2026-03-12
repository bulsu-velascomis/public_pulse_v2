<?php

namespace App\Filters;

use Essa\APIToolKit\Filters\QueryFilters;

class AnswerFilter extends QueryFilters
{
    protected array $allowedFilters = [];

    protected array $columnSearch = [
        'id',
        'answer'
    ];
}

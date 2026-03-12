<?php

namespace App\Filters;

use Essa\APIToolKit\Filters\QueryFilters;

class SurveyFormFilter extends QueryFilters
{
    protected array $allowedFilters = ["charging_id"];

    protected array $columnSearch = ["id", "name", "status"];

    public function chargingId($value)
    {
        $this->builder->whereHas("chargings", function ($query) use ($value) {
            $query->where("chargings.id", $value);
        });
    }
}

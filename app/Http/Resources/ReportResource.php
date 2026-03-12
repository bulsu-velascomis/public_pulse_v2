<?php

namespace App\Http\Resources;

use App\Http\Resources\RecordResource;
use Illuminate\Http\Resources\Json\JsonResource;

class ReportResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            "id" => $this->id,
            "record_id" => $this->record_id,
            "total_reponses" => $this->total_reponses,
            "total_employees" => $this->total_employees,
            "percentage" => $this->percentage,
            "created_at" => $this->created_at,
            "updated_at" => $this->updated_at,

            "record" => new RecordResource($this->whenLoaded("record")),
        ];
    }
}

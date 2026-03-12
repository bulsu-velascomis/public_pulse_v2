<?php

namespace App\Http\Resources;

use App\Http\Resources\ChargingResource;
use App\Http\Resources\QuestionnaireResource;
use App\Http\Resources\RecordResource;
use Illuminate\Http\Resources\Json\JsonResource;

class SurveyFormResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            "id" => $this->id,
            "name" => $this->name,
            "description" => $this->description,
            "date_start" => $this->date_start,
            "date_end" => $this->date_end,
            "created_at" => $this->created_at,
            "updated_at" => $this->updated_at,
            "deleted_at" => $this->deleted_at,

            "section_headers" => $this->when(
                $this->relationLoaded("questionnaires"),
                function () {
                    return $this->questionnaires
                        ->groupBy("section_header_id")
                        ->map(function ($questionnaires, $sectionHeaderId) {
                            $sectionHeader = $questionnaires->first()
                                ->sectionHeader;
                            return [
                                "id" => $sectionHeader->id,
                                "name" => $sectionHeader->name,
                                "questionnaires" => QuestionnaireResource::collection($questionnaires),
                            ];
                        })
                        ->values();
                }
            ),

            "chargings" => ChargingResource::collection(
                $this->whenLoaded("chargings")
            ),

            "records" => RecordResource::collection(
                $this->whenLoaded("records")
            ),
        ];
    }
}
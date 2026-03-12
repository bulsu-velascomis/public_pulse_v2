<?php

namespace App\Http\Resources;

use App\Http\Resources\ReportResource;
use App\Http\Resources\SurveyFormResource;
use App\Http\Resources\UserResource;
use Illuminate\Http\Resources\Json\JsonResource;

class RecordResource extends JsonResource
{
    public function toArray($request)
    {
        $answers = $this->answers;

        if (is_array($answers)) {
            foreach ($answers as &$section) {
                if (
                    !isset($section["questions"]) ||
                    !is_array($section["questions"])
                ) {
                    continue;
                }
                foreach ($section["questions"] as &$question) {
                    if (isset($question["attachment"])) {
                        if (is_array($question["attachment"])) {
                            $question["attachment"] = null;
                        } elseif (is_string($question["attachment"]) && !empty($question["attachment"])) {
                            if (strpos($question["attachment"], "http") === false) {
                                $question["attachment"] = asset(
                                    "storage/" . $question["attachment"]
                                );
                            }
                        } else {
                            $question["attachment"] = null;
                        }
                    } else {
                        $question["attachment"] = null;
                    }
                }
            }
        }

        return [
            "id" => $this->id,
            "survey_form_id" => $this->survey_form_id,
            "user_id" => $this->user_id,
            "answers" => $answers,
            "date_taken" => $this->date_taken?->format("Y-m-d H:i:s"),
            "created_at" => $this->created_at?->format("Y-m-d H:i:s"),
            "updated_at" => $this->updated_at?->format("Y-m-d H:i:s"),

            "user" => $this->when(
                $this->relationLoaded("user"),
                fn() => new UserResource($this->user)
            ),
            "survey_form" => $this->when(
                $this->relationLoaded("surveyForm"),
                fn() => new SurveyFormResource($this->surveyForm)
            ),
            "reports" => $this->when(
                $this->relationLoaded("reports"),
                fn() => ReportResource::collection($this->reports)
            ),
        ];
    }
}

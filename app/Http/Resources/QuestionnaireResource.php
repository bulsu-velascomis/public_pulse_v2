<?php

namespace App\Http\Resources;

use App\Models\Answer;
use App\Http\Resources\SectionResource;
use Illuminate\Http\Resources\Json\JsonResource;

class QuestionnaireResource extends JsonResource
{
    public function toArray($request)
    {
        $questionsWithAnswers = collect($this->questions)->map(function (
            $question
        ) {
            if (!isset($question["attachment"])) {
                $question["attachment"] = "none";
            }
            
            if (
                isset($question["answer_choices"]) &&
                is_array($question["answer_choices"]) &&
                !empty($question["answer_choices"])
            ) {
                $answers = Answer::whereIn(
                    "id",
                    $question["answer_choices"]
                )->get();
                $question["answer_choices"] = $answers->pluck("answer");
            }
            return $question;
        });

        return [
            "id" => $this->id,
            "section_header_id" => $this->section_header_id,

            "questions" => $questionsWithAnswers,

            "section_header" => new SectionResource(
                $this->whenLoaded("sectionHeader")
            ),
        ];
    }
}
<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SurveyFormRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $questionnaireRules = (new QuestionnaireRequest())->rules();

        return [
            "name" => "required|string|max:255",
            "description" => "required|string",
            "date_start" => "required|date|after_or_equal:today",
            "date_end" => "required|date|after:date_start",

            "charging_ids" => "required|array",
            "charging_ids.*" => "exists:chargings,id",

            "sections" => "required|array|min:1",
            "sections.*.section_header_id" =>
                $questionnaireRules["section_header_id"],
            "sections.*.questions" => $questionnaireRules["questions"],
            "sections.*.questions.*.number" =>
                $questionnaireRules["questions.*.number"],
            "sections.*.questions.*.question" =>
                $questionnaireRules["questions.*.question"],
            "sections.*.questions.*.type" =>
                $questionnaireRules["questions.*.type"],
            "sections.*.questions.*.is_optional" =>
                $questionnaireRules["questions.*.is_optional"],
            "sections.*.questions.*.attachment" =>
                $questionnaireRules["questions.*.attachment"],
            "sections.*.questions.*.answer_choices" =>
                $questionnaireRules["questions.*.answer_choices"],
            "sections.*.questions.*.answer_choices.*" =>
                $questionnaireRules["questions.*.answer_choices.*"],
        ];
    }
}

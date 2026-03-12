<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class QuestionnaireRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            "section_header_id" => "required|exists:section_headers,id",
            "questions" => "required|array",
            "questions.*.number" => "required|integer|min:1",
            "questions.*.question" => "required|string",
            "questions.*.type" =>
                "required|string|in:Text,Textarea,Multiple Choice,Checkbox,Attachment,Other,Optional",
            "questions.*.is_optional" => "nullable|boolean",
            "questions.*.attachment" =>
                "nullable|string|in:none,optional,required",
            "questions.*.answer_choices" => "nullable|array",
            "questions.*.answer_choices.*" => "required|exists:answers,id",
        ];
    }

    public function validated($key = null, $default = null)
    {
        $validated = parent::validated($key, $default);

        if (isset($validated["questions"])) {
            foreach ($validated["questions"] as &$question) {
                if (!isset($question["attachment"])) {
                    $question["attachment"] = "none";
                }
            }
        }

        return $validated;
    }
}

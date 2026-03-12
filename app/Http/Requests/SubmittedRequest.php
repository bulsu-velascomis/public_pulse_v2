<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SubmittedRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            // 'survey_form_id' => 'required|exists:survey_forms,id',
            // 'user_id' => 'required|exists:users,id',
            // 'charging_id' => 'required|exists:chargings,id',
            'survey_form_id.*.section_header_id' => 'required|exists:section_headers,id',
            'survey_form_id.*.questions' => 'required|array',
            'survey_form_id.*.questions.*.question_number' => 'required|integer',
            'survey_form_id.*.questions.*.answer_choices.*' => 'nullable|string',
            'survey_form_id.*.questions.*.answer' => 'required|string',
        ];
    }
}

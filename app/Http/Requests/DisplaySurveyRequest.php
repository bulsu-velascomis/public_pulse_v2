<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DisplaySurveyRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            "status" => "nullable|in:active,inactive",
            "scope" => "required|in:global,per_charging",
            "charging_id" =>
                "required_if:scope,per_charging|exists:chargings,id",
        ];
    }
}

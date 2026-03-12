<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RoleRequest extends FormRequest
{

    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => 'required|string|unique:roles,name,'.$this->route('role'),
            'access_permission' => 'required|array',
            'access_permission.*' => 'string',
            'is_read_only' => 'boolean',
        ];
    }
}

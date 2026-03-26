<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePunchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'number' => 'required|string|min:4',
            'grade' => 'required|string',
            'client_id' => 'required|exists:clients,id',
            'project_id' => 'required|exists:projects,id',
            'sub_project_id' => 'required|exists:sub_projects,id',
            'priority' => 'required|integer|between:1,5',
            'type' => 'nullable|string',
            'discipline' => 'nullable|string',
            'ref_no' => 'nullable|string',
            'tag_no' => 'nullable|string',
            'sys_no' => 'nullable|string',
            'issued_by' => 'nullable|string',
            'estimated_mh' => 'nullable|numeric|min:0',
            'issued_date' => 'nullable|date',
            'target_date' => 'nullable|date',
            'client_comment' => 'nullable|string',
            'vendor_comment' => 'nullable|string',
            'description' => 'nullable|string',
        ];
    }
}

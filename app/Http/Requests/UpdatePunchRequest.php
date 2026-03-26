<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePunchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'number' => 'sometimes|string|min:4',
            'grade' => 'sometimes|string',
            'client_id' => 'sometimes|exists:clients,id',
            'project_id' => 'sometimes|exists:projects,id',
            'sub_project_id' => 'sometimes|exists:sub_projects,id',
            'priority' => 'sometimes|integer|between:1,5',
            'type' => 'nullable|string',
            'discipline' => 'nullable|string',
            'ref_no' => 'nullable|string',
            'tag_no' => 'nullable|string',
            'sys_no' => 'nullable|string',
            'issued_by' => 'nullable|string',
            'estimated_mh' => 'nullable|numeric|min:0',
            'issued_date' => 'nullable|date',
            'target_date' => 'nullable|date',
            'closed_date' => 'nullable|date',
            'client_comment' => 'nullable|string',
            'vendor_comment' => 'nullable|string',
            'description' => 'nullable|string',
            'working_summary' => 'nullable|string',
        ];
    }
}

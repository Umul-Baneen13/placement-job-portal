<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OpportunityRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
 'company_id' => [$this->isMethod('post') ? 'required' : 'prohibited','integer','exists:companies,id'],
 'title' => ['required','string','max:255'], 'description' => ['required','string'],
 'type' => ['required','in:full_time,part_time,internship'], 'city' => ['nullable','string','max:100'],
 'status' => ['required','in:draft,active,closed'], 'deadline' => ['nullable','date'],
 'skill_ids' => ['sometimes','array'], 'skill_ids.*' => ['integer','exists:skills,id']];
    }
}

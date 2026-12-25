<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CandidateProfileRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()->role === 'candidate'; }

    public function rules(): array
    {
        return [
 'headline' => ['nullable','string','max:255'], 'city' => ['nullable','string','max:100'],
 'experience_years' => ['required','integer','between:0,60'], 'education' => ['nullable','array'],
 'experience' => ['nullable','array'], 'skill_ids' => ['sometimes','array'], 'skill_ids.*' => ['integer','exists:skills,id']];
    }
}

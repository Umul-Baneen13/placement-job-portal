<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    protected function prepareForValidation(): void { if (! $this->has('role')) { $this->merge(['role' => 'candidate']); } }

    public function rules(): array
    {
        return [
 'name' => ['required','string','max:255'],
 'email' => ['required','string','lowercase','email','max:255','unique:users,email'],
 'password' => ['required','confirmed', \Illuminate\Validation\Rules\Password::defaults()],
 'role' => ['required','in:candidate,employer']];
    }
}

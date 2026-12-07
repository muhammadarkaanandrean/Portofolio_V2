<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SkillRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $required = match ($this->method()) {
            'POST', 'PUT' => ['required'],
            default => ['sometimes', 'required'],
        };

        return [
            'name' => [...$required, 'string', 'max:255'],
            'category' => [...$required, Rule::in(['Frontend', 'Backend', 'Database', 'Tools'])],
            'level' => [...$required, Rule::in(['Beginner', 'Intermediate', 'Advanced'])],
            'icon' => ['sometimes', 'nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama keahlian wajib diisi.',
            'category.required' => 'Kategori keahlian wajib dipilih.',
            'category.in' => 'Kategori keahlian tidak valid.',
            'level.required' => 'Tingkat keahlian wajib dipilih.',
            'level.in' => 'Tingkat keahlian tidak valid.',
        ];
    }
}

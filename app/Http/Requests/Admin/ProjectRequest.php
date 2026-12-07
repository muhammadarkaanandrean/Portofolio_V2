<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProjectRequest extends FormRequest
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
        $project = $this->route('project');

        return [
            'title' => [...$required, 'string', 'max:255'],
            'slug' => [
                ...$required,
                'string',
                'max:255',
                Rule::unique('projects', 'slug')->ignore($project),
            ],
            'summary' => [...$required, 'string', 'max:255'],
            'description' => [...$required, 'string', 'max:10000'],
            'thumbnail_url' => ['sometimes', 'nullable', 'url', 'max:2048'],
            'demo_url' => ['sometimes', 'nullable', 'url', 'max:2048'],
            'github_url' => ['sometimes', 'nullable', 'url', 'max:2048'],
            'is_featured' => ['sometimes', 'boolean'],
            'skill_ids' => ['sometimes', 'array'],
            'skill_ids.*' => ['integer', 'distinct', 'exists:skills,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul proyek wajib diisi.',
            'slug.required' => 'Slug proyek wajib diisi.',
            'slug.unique' => 'Slug proyek sudah digunakan.',
            'summary.required' => 'Ringkasan proyek wajib diisi.',
            'description.required' => 'Deskripsi proyek wajib diisi.',
            'skill_ids.*.exists' => 'Keahlian yang dipilih tidak tersedia.',
        ];
    }
}

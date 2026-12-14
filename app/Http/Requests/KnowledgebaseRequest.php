<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class KnowledgebaseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->isMethod('post')
            ? $this->user()->can('create-knowledgebase')
            : $this->user()->can('update-knowledgebase');
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'slug'      => Str::slug($this->input('slug') ?: $this->input('title')),
            'is_active' => $this->boolean('is_active'),
            'priority'  => $this->input('priority', 0),
        ]);
    }

    public function rules(): array
    {
        $id = $this->route('id');

        return [
            'category'  => ['required', 'string', 'max:100'],
            'title'     => ['required', 'string', 'max:255'],
            'slug'      => ['required', 'string', 'max:255', Rule::unique('knowledge_bases', 'slug')->ignore($id)],
            'keywords'  => ['nullable', 'string', 'max:500'],
            'content'   => ['required', 'string'],
            'priority'  => ['required', 'integer', 'min:0'],
            'is_active' => ['required', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'category' => 'Category',
            'title'    => 'Title',
            'content'  => 'Content',
            'priority' => 'Priority',
        ];
    }
}

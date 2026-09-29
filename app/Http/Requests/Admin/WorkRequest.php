<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class WorkRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Dropdown creator yang dibiarkan kosong dibuang, lalu indeksnya dirapatkan
     * supaya pesan error (creators.N) cocok dengan dropdown saat form dirender ulang.
     */
    protected function prepareForValidation(): void
    {
        $creators = array_filter((array) $this->input('creators', []), fn ($id) => $id !== null && $id !== '');

        $this->merge(['creators' => array_values($creators)]);
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string'],
            'category' => ['required', 'string', 'max:50'],
            'year' => ['required', 'integer', 'between:2000,'.(now()->year + 1)],
            'creators' => ['required', 'array', 'min:1'],
            'creators.*' => ['integer', 'distinct', 'exists:creators,id'],
            'photo' => [$this->isMethod('post') ? 'required' : 'nullable', ...CreatorRequest::photoRules()],
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'Judul Product',
            'description' => 'Deskripsi Singkat Product',
            'category' => 'Kategori',
            'year' => 'Tahun Terbit / Pelaksanaan',
            'creators' => 'Creator',
            'creators.*' => 'Creator',
            'photo' => 'Foto Product',
        ];
    }
}

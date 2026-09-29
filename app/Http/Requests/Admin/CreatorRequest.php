<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class CreatorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Foto wajib saat tambah, opsional saat update (kosong = foto lama dipakai).
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'batch_year' => ['required', 'integer', 'between:2000,'.now()->year],
            'is_active' => ['required', 'boolean'],
            'photo' => [$this->isMethod('post') ? 'required' : 'nullable', ...self::photoRules()],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'Nama Lengkap Creator',
            'batch_year' => 'Angkatan Creator',
            'is_active' => 'Asisten Aktif',
            'photo' => 'Foto Creator',
        ];
    }

    /**
     * @return array<int, string>
     */
    public static function photoRules(): array
    {
        return ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'];
    }
}

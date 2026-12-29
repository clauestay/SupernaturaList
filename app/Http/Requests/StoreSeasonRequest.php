<?php

namespace App\Http\Requests;

use App\Models\Season;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class StoreSeasonRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Season::class) ?? false;
    }

    protected function prepareForValidation(): void
    {
        $slugSource = $this->input('slug') ?: $this->input('name');

        if (is_string($slugSource)) {
            $this->merge([
                'slug' => Str::slug($slugSource),
            ]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'number' => ['nullable', 'integer', 'min:1', 'max:100', 'unique:seasons,number'],
            'name' => ['required', 'string', 'max:100'],
            'slug' => ['required', 'string', 'max:128', 'unique:seasons,slug'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'number' => 'número de temporada',
            'name' => 'nombre',
            'slug' => 'URL amigable',
        ];
    }
}

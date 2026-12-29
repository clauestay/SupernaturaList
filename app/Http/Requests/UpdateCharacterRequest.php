<?php

namespace App\Http\Requests;

use App\Enums\CharacterStatus;
use App\Models\Character;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UpdateCharacterRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Character|null $character */
        $character = $this->route('character');

        return $character !== null && ($this->user()?->can('update', $character) ?? false);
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
        /** @var Character|null $character */
        $character = $this->route('character');

        return [
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['required', 'string', 'max:140', Rule::unique('characters', 'slug')->ignore($character?->id)],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'seasons' => ['required', 'array', 'min:1'],
            'seasons.*' => ['integer', 'exists:seasons,id'],
            'excerpt' => ['nullable', 'string', 'max:600'],
            'body' => ['required', 'string'],
            'status' => ['required', Rule::enum(CharacterStatus::class)],
            'danger_level' => ['nullable', 'string', Rule::in(['Bajo', 'Medio', 'Alto', 'Apocalíptico'])],
            'file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_file' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => 'nombre',
            'slug' => 'URL amigable',
            'category_id' => 'categoría',
            'seasons' => 'temporadas',
            'excerpt' => 'extracto',
            'body' => 'descripción',
            'status' => 'estado',
            'danger_level' => 'nivel de peligro',
            'file' => 'imagen',
        ];
    }
}

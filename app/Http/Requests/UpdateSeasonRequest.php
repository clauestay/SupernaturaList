<?php

namespace App\Http\Requests;

use App\Models\Season;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UpdateSeasonRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Season|null $season */
        $season = $this->route('season');

        return $season !== null && ($this->user()?->can('update', $season) ?? false);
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
        /** @var Season|null $season */
        $season = $this->route('season');

        return [
            'number' => ['nullable', 'integer', 'min:1', 'max:100', Rule::unique('seasons', 'number')->ignore($season?->id)],
            'name' => ['required', 'string', 'max:100'],
            'slug' => ['required', 'string', 'max:128', Rule::unique('seasons', 'slug')->ignore($season?->id)],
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

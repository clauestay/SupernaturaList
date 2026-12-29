<?php

namespace App\Models;

use App\Enums\CharacterStatus;
use Database\Factories\SeasonFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['number', 'name', 'slug'])]
class Season extends Model
{
    /** @use HasFactory<SeasonFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'number' => 'integer',
        ];
    }

    /**
     * @return BelongsToMany<Character, $this>
     */
    public function characters(): BelongsToMany
    {
        return $this->belongsToMany(Character::class)->withTimestamps();
    }

    /**
     * @return BelongsToMany<Character, $this>
     */
    public function publishedCharacters(): BelongsToMany
    {
        return $this->belongsToMany(Character::class)
            ->where('characters.status', CharacterStatus::Published)
            ->withTimestamps();
    }
}

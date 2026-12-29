<?php

namespace App\Models;

use App\Enums\CharacterStatus;
use Database\Factories\CharacterFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

#[Fillable(['category_id', 'name', 'slug', 'excerpt', 'body', 'status', 'danger_level', 'file'])]
class Character extends Model
{
    /** @use HasFactory<CharacterFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => CharacterStatus::class,
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * @return BelongsToMany<Season, $this>
     */
    public function seasons(): BelongsToMany
    {
        return $this->belongsToMany(Season::class)
            ->orderByRaw('COALESCE(seasons.number, seasons.id) ASC')
            ->withTimestamps();
    }

    /**
     * @param  Builder<Character>  $query
     * @return Builder<Character>
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', CharacterStatus::Published);
    }

    /**
     * @param  Builder<Character>  $query
     * @param  array<string, mixed>  $filters
     * @return Builder<Character>
     */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['search'] ?? null, function (Builder $query, string $search): void {
                $query->where(function (Builder $q) use ($search): void {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('excerpt', 'like', "%{$search}%")
                        ->orWhere('body', 'like', "%{$search}%");
                });
            })
            ->when($filters['category'] ?? null, function (Builder $query, string $categorySlug): void {
                $query->whereHas('category', fn (Builder $q) => $q->where('slug', $categorySlug));
            })
            ->when($filters['season'] ?? null, function (Builder $query, string $seasonSlug): void {
                $query->whereHas('seasons', fn (Builder $q) => $q->where('slug', $seasonSlug));
            })
            ->when($filters['danger'] ?? null, function (Builder $query, string $danger): void {
                $query->where('danger_level', $danger);
            });
    }

    /**
     * @return Attribute<string|null, never>
     */
    protected function imageUrl(): Attribute
    {
        return Attribute::get(function (): ?string {
            if (! $this->file) {
                return null;
            }

            if (Str::startsWith($this->file, ['http://', 'https://'])) {
                return $this->file;
            }

            return Storage::disk('public')->url($this->file);
        });
    }

    /**
     * Safely render Markdown content stripping any raw HTML and unsafe links.
     *
     * @return Attribute<string, never>
     */
    protected function renderedBody(): Attribute
    {
        return Attribute::get(fn (): string => Str::markdown((string) $this->body, [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]));
    }

    public function isPublished(): bool
    {
        return $this->status === CharacterStatus::Published;
    }
}

<?php

namespace App\Enums;

enum CharacterStatus: string
{
    case Published = 'PUBLISHED';
    case Draft = 'DRAFT';

    public function label(): string
    {
        return match ($this) {
            self::Published => 'Publicado',
            self::Draft => 'Borrador',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::Published => 'bg-emerald-500/15 text-emerald-300 ring-1 ring-inset ring-emerald-500/30',
            self::Draft => 'bg-amber-500/15 text-amber-300 ring-1 ring-inset ring-amber-500/30',
        };
    }
}

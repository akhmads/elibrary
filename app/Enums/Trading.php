<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum Trading: string implements HasLabel, HasColor
{
    case All = 'all';
    case Export = 'export';
    case Import = 'import';

    public function getLabel(): ?string
    {
        return $this->name;
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::All => 'success',
            self::Export => 'primary',
            self::Import => 'info',
        };
    }
}

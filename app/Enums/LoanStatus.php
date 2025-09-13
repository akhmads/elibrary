<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum LoanStatus: string implements HasLabel, HasColor
{
    case Loaned = 'loaned';
    case Returned = 'returned';
    case Lost = 'lost';

    public function getLabel(): ?string
    {
        return $this->name;
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::Loaned => 'danger',
            self::Returned => 'success',
            self::Lost => 'lost',
        };
    }
}

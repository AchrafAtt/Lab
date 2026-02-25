<?php

namespace App\Enums\Feature;

use BackedEnum;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Illuminate\Contracts\Support\Htmlable;
use Filament\Support\Contracts\HasLabel;

enum FeatureStatus : string implements HasLabel, HasColor, HasIcon
{
    case Proposed = 'Proposed';
    case InProgress = 'In Progress';
    case Completed = 'Completed';
    case Cancelled = 'Cancelled';

     public function getLabel(): string | Htmlable | null
    {
        return $this->value;
    }
    public function getColor(): string | null
    {
        return match ($this) {
            self::Proposed => 'info',
            self::InProgress => 'warning',
            self::Completed => 'success',
            self::Cancelled => 'danger',
        };
    }

     public function getIcon(): string|BackedEnum|Htmlable|null
    {
        return match ($this) {
            self::Proposed => 'heroicon-o-light-bulb',
            self::InProgress => 'heroicon-o-cog',
            self::Completed => 'heroicon-o-check-circle',
            self::Cancelled => 'heroicon-o-x-circle',
        };
    }
}


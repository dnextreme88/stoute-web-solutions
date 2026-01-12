<?php

namespace App\Enums\KnowledgeBase;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum ArticleStatuses: string implements HasColor, HasLabel
{
    case DRAFT = 'Draft';
    case PUBLISHED = 'Published';

    public function getColor(): string | array | null
    {
        return match ($this) {
            self::DRAFT => 'warning',
            self::PUBLISHED => 'success',
        };
    }

    public function getLabel(): string
    {
        return match ($this) {
            self::DRAFT => 'Draft',
            self::PUBLISHED => 'Published',
        };
    }
}

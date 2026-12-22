<?php

namespace App\Enums;

enum ConversationStatus: string
{
    case Active = 'active';
    case Completed = 'completed';

    public function label(): string
    {
        return $this === self::Active ? 'Aktif' : 'Selesai';
    }
}

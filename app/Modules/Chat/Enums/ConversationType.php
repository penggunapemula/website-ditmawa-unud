<?php

namespace App\Modules\Chat\Enums;

enum ConversationType: string
{
    case Bimbingan = 'bimbingan';
    case Koordinasi = 'koordinasi';
    case BantuanAdmin = 'bantuan_admin';

    public function label(): string
    {
        return match ($this) {
            self::Bimbingan => 'Bimbingan',
            self::Koordinasi => 'Koordinasi',
            self::BantuanAdmin => 'Bantuan Admin',
        };
    }
}

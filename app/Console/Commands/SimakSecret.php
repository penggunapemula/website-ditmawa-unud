<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Str;

class SimakSecret extends Command
{
    protected $signature = 'simak:secret';

    protected $description = 'Membuat rahasia bersama (SIMAK_SSO_SECRET) untuk ditempel di .env kedua sisi.';

    public function handle(): int
    {
        $this->line('SIMAK_SSO_SECRET='.Str::random(64));

        return self::SUCCESS;
    }
}

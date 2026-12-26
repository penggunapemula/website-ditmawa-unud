<?php

use App\Modules\PKM\Providers\PKMServiceProvider;
use App\Modules\Prestasi\Providers\PrestasiServiceProvider;
use App\Providers\AppServiceProvider;

return [
    AppServiceProvider::class,
    PrestasiServiceProvider::class,
    PKMServiceProvider::class,
];

<?php

return [
    App\Providers\AppServiceProvider::class,

    // Modul (modular monolith): satu provider per modul.
    App\Modules\Prestasi\Providers\PrestasiServiceProvider::class,
    App\Modules\PKM\Providers\PKMServiceProvider::class,
    App\Modules\Chat\Providers\ChatServiceProvider::class,
];

<?php

namespace App\Modules\Surat\Controllers\Dekanat;

use App\Modules\Surat\Controllers\StaffLetterController;

class LetterController extends StaffLetterController
{
    protected function area(): string
    {
        return 'dekanat';
    }
}

<?php

namespace App\Modules\Surat\Controllers\Prodi;

use App\Modules\Surat\Controllers\StaffLetterController;

class LetterController extends StaffLetterController
{
    protected function area(): string
    {
        return 'prodi';
    }
}

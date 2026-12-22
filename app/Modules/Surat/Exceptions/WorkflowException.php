<?php

namespace App\Modules\Surat\Exceptions;

use RuntimeException;

/** Pelanggaran aturan alur (status tidak valid, tahap sudah berubah, dsb.). */
class WorkflowException extends RuntimeException {}

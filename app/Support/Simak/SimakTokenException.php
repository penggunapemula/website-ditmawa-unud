<?php

namespace App\Support\Simak;

use RuntimeException;

/** Token SSO tidak sah. Pesannya aman ditampilkan kepada pengguna. */
class SimakTokenException extends RuntimeException {}

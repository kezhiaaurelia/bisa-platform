<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * Kesalahan yang aman ditampilkan ke pengguna (pesan sudah berbahasa Indonesia).
 */
class KakAiException extends RuntimeException
{
    public function __construct(string $message, public readonly int $status = 503)
    {
        parent::__construct($message);
    }
}

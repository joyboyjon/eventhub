<?php

declare(strict_types=1);

namespace App\Exceptions;

/**
 * Utilizatorul nu are voie sa faca actiunea ceruta (HTTP 403).
 */
class ForbiddenException extends AppException
{
    public function __construct(string $message = 'Nu ai drepturi pentru această pagină.')
    {
        parent::__construct($message);
    }
}
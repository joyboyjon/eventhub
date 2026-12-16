<?php

declare(strict_types=1);

namespace App\Exceptions;

/**
 * Pagina sau resursa ceruta nu exista (HTTP 404).
 */
class NotFoundException extends AppException
{
    public function __construct(string $message = 'Pagina căutată nu există.')
    {
        parent::__construct($message);
    }
}
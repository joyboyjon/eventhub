<?php

declare(strict_types=1);

namespace App\Core;

use PDO;

/**
 * Clasa de baza pentru modele: le ofera conexiunea la baza de date.
 */
abstract class Model
{
    protected PDO $db;

    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? Database::getConnection();
    }
}
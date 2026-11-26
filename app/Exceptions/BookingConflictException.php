<?php

namespace App\Exceptions;

use RuntimeException;

class BookingConflictException extends RuntimeException
{
    public function __construct(string $message = "Ce véhicule n'est pas disponible sur la période sélectionnée.")
    {
        parent::__construct($message);
    }
}

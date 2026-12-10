<?php

declare(strict_types=1);

namespace App\Domain\Domains\Exceptions;

use RuntimeException;

final class RegistrarNotConfigured extends RuntimeException
{
    public static function forOperation(string $operation): self
    {
        return new self("No registrar adapter is configured for: {$operation}");
    }
}

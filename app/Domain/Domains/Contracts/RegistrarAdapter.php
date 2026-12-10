<?php

declare(strict_types=1);

namespace App\Domain\Domains\Contracts;

use App\Domain\Domains\Data\DomainAvailabilityResult;

interface RegistrarAdapter
{
    public function identifier(): string;

    public function checkAvailability(string $domain): DomainAvailabilityResult;
}

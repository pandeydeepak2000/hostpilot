<?php

declare(strict_types=1);

namespace App\Domain\Domains\Data;

final readonly class DomainAvailabilityResult
{
    public function __construct(
        public string $domain,
        public bool $available,
        public ?string $reason = null,
        public ?string $currency = null,
        public ?int $registrationPriceMinor = null,
    ) {
    }
}

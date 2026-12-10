<?php

namespace Tests\Unit;

use App\Domain\Domains\Data\DomainAvailabilityResult;
use PHPUnit\Framework\TestCase;

class DomainAvailabilityResultTest extends TestCase
{
    public function test_it_holds_a_domain_availability_result(): void
    {
        $result = new DomainAvailabilityResult(
            domain: 'example.com',
            available: true,
            currency: 'USD',
            registrationPriceMinor: 1299,
        );

        $this->assertSame('example.com', $result->domain);
        $this->assertTrue($result->available);
        $this->assertSame('USD', $result->currency);
        $this->assertSame(1299, $result->registrationPriceMinor);
    }
}

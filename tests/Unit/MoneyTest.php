<?php

namespace Tests\Unit;

use App\Support\Money;
use PHPUnit\Framework\TestCase;

class MoneyTest extends TestCase
{
    public function test_prices_always_show_two_decimals(): void
    {
        $this->assertSame('RM 45.00', Money::format(4500));
        $this->assertSame('RM 12.50', Money::format(1250));
        $this->assertSame('RM 0.99', Money::format(99));
        $this->assertSame('RM 1,250.00', Money::format(125000));
        $this->assertSame('', Money::format(null));
    }
}

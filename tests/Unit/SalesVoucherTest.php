<?php

declare(strict_types=1);

namespace ZdenekGebauer\HeurekaCzFeed;

use Codeception\Test\Unit;
use Tests\Support\UnitTester;

class SalesVoucherTest extends Unit
{
    protected UnitTester $tester;

    public function testConstructor(): void
    {
        $voucher = new SalesVoucher('SLEVA10', 'Sleva 10 %');
        $this->tester->assertSame('SLEVA10', $voucher->code);
        $this->tester->assertSame('Sleva 10 %', $voucher->description);
    }

    public function testConstructorRejectsEmptyCode(): void
    {
        $this->tester->expectThrowable(
            new \InvalidArgumentException('code is required'),
            static function (): void {
                new SalesVoucher('', 'description');
            },
        );
    }
}

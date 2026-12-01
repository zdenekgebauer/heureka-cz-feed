<?php

declare(strict_types=1);

namespace ZdenekGebauer\HeurekaCzFeed;

use Codeception\Test\Unit;
use Tests\Support\UnitTester;

class ExtendedWarrantyTest extends Unit
{
    protected UnitTester $tester;

    public function testConstructor(): void
    {
        $warranty = new ExtendedWarranty(1, 'Prodloužená záruka');
        $this->tester->assertSame(1, $warranty->months);
        $this->tester->assertSame('Prodloužená záruka', $warranty->description);
    }

    public function testConstructorRejectsEmptyDescription(): void
    {
        $this->tester->expectThrowable(
            new \InvalidArgumentException('description is required'),
            static function (): void {
                new ExtendedWarranty(36, '');
            },
        );
    }

    public function testConstructorRejectsInvalidMonths(): void
    {
        foreach ([0, -1] as $months) {
            $this->tester->expectThrowable(
                new \InvalidArgumentException('months must be greater than zero'),
                static function () use ($months): void {
                    new ExtendedWarranty($months, 'warranty');
                },
            );
        }
    }
}

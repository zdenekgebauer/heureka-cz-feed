<?php

declare(strict_types=1);

namespace ZdenekGebauer\HeurekaCzFeed;

use Codeception\Test\Unit;
use Tests\Support\UnitTester;

class DeliveryTest extends Unit
{
    protected UnitTester $tester;

    public function testConstructor(): void
    {
        $delivery = new Delivery(DeliveryIdCz::PPL, 99.5, 129.0);
        $this->tester->assertSame(DeliveryIdCz::PPL, $delivery->id);
        $this->tester->assertSame(99.5, $delivery->price);
        $this->tester->assertSame(129.0, $delivery->priceCod);
    }

    public function testConstructorAcceptsSlovakCarrier(): void
    {
        $this->tester->assertSame(
            DeliveryIdSk::SLOVENSKA_POSTA,
            new Delivery(DeliveryIdSk::SLOVENSKA_POSTA, 3.9)->id,
        );
    }

    public function testConstructorAcceptsZeroPrices(): void
    {
        $delivery = new Delivery(DeliveryIdCz::PPL, 0.0, 0.0);
        $this->tester->assertSame(0.0, $delivery->price);
        $this->tester->assertSame(0.0, $delivery->priceCod);
    }

    public function testConstructorRejectsInvalidPrice(): void
    {
        foreach ([-0.01, INF, NAN] as $price) {
            $this->tester->expectThrowable(
                new \InvalidArgumentException('price must be a finite non-negative number'),
                static function () use ($price): void {
                    new Delivery(DeliveryIdCz::PPL, $price);
                },
            );
        }
    }

    public function testConstructorRejectsInvalidPriceCod(): void
    {
        foreach ([-0.01, INF, NAN] as $priceCod) {
            $this->tester->expectThrowable(
                new \InvalidArgumentException('priceCod must be a finite non-negative number'),
                static function () use ($priceCod): void {
                    new Delivery(DeliveryIdCz::PPL, 0.0, $priceCod);
                },
            );
        }
    }

    public function testConstructorWithoutCod(): void
    {
        $this->tester->assertNull(new Delivery(DeliveryIdCz::PPL, 99.5)->priceCod);
    }
}

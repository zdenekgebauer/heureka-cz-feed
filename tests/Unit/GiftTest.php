<?php

declare(strict_types=1);

namespace ZdenekGebauer\HeurekaCzFeed;

use Codeception\Test\Unit;
use Tests\Support\UnitTester;

class GiftTest extends Unit
{
    protected UnitTester $tester;

    public function testConstructor(): void
    {
        $gift = new Gift('Pouzdro', 'gift-1');
        $this->tester->assertSame('Pouzdro', $gift->name);
        $this->tester->assertSame('gift-1', $gift->id);
        $this->tester->assertNull(new Gift('Pouzdro')->id);
    }

    public function testConstructorRejectsEmptyName(): void
    {
        $this->tester->expectThrowable(
            new \InvalidArgumentException('name is required'),
            static function (): void {
                new Gift('');
            },
        );
    }
}

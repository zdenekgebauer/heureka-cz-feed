<?php

declare(strict_types=1);

namespace ZdenekGebauer\HeurekaCzFeed;

use Codeception\Test\Unit;
use Tests\Support\UnitTester;

class ParamTest extends Unit
{
    protected UnitTester $tester;

    public function testConstructor(): void
    {
        $param = new Param('Barva', 'černá');
        $this->tester->assertSame('Barva', $param->name);
        $this->tester->assertSame('černá', $param->value);
    }
}

<?php

declare(strict_types=1);

namespace ZdenekGebauer\HeurekaCzFeed;

class Param
{
    public function __construct(public readonly string $name, public readonly string $value)
    {
    }
}

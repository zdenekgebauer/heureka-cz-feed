<?php

declare(strict_types=1);

namespace ZdenekGebauer\HeurekaCzFeed;

class ExtendedWarranty
{
    /**
     * @param int $months length of the extension, more than 999 is shown as lifetime
     * @param string $description required for the warranty to be shown, max 128 characters
     */
    public function __construct(public readonly int $months, public readonly string $description)
    {
        if ($months <= 0) {
            throw new \InvalidArgumentException('months must be greater than zero');
        }
        if ($description === '') {
            throw new \InvalidArgumentException('description is required');
        }
    }
}

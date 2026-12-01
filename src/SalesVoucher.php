<?php

declare(strict_types=1);

namespace ZdenekGebauer\HeurekaCzFeed;

class SalesVoucher
{
    /**
     * @param string $code voucher code, max 24 characters
     * @param string $description max 128 characters
     */
    public function __construct(public readonly string $code, public readonly string $description)
    {
        if ($code === '') {
            throw new \InvalidArgumentException('code is required');
        }
    }
}

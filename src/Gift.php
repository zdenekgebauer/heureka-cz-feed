<?php

declare(strict_types=1);

namespace ZdenekGebauer\HeurekaCzFeed;

class Gift
{
    /**
     * @param string $name max 250 characters
     * @param string|null $id same format as ITEM_ID, recommended by Heureka
     */
    public function __construct(public readonly string $name, public readonly ?string $id = null)
    {
        if ($name === '') {
            throw new \InvalidArgumentException('name is required');
        }
    }
}

<?php

declare(strict_types=1);

namespace ZdenekGebauer\HeurekaCzFeed;

/**
 * DELIVERY_DATE value: number of days until the goods can be handed over (0 = in stock)
 * or the release date of a pre-order.
 *
 * @see https://sluzby.heureka.cz/napoveda/xml-feed/
 */
class DeliveryDate
{
    private function __construct(private readonly string $value)
    {
    }

    /** @param int $days number of days until dispatch, must be >= 0 */
    public static function days(int $days): self
    {
        if ($days < 0) {
            throw new \InvalidArgumentException('days must be >= 0');
        }
        return new self((string)$days);
    }

    public static function inStock(): self
    {
        return new self('0');
    }

    // only for products not released yet, never for a product that is out of stock for long
    public static function onDate(\DateTimeInterface $date): self
    {
        return new self($date->format('Y-m-d'));
    }

    public function value(): string
    {
        return $this->value;
    }
}

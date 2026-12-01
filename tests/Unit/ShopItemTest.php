<?php

declare(strict_types=1);

namespace ZdenekGebauer\HeurekaCzFeed;

use Codeception\Test\Unit;
use Tests\Support\UnitTester;

class ShopItemTest extends Unit
{
    protected UnitTester $tester;

    public function testAddAccessoryIdAllowsMax10(): void
    {
        $item = $this->createItem();
        for ($i = 1; $i <= 10; $i++) {
            $item->addAccessoryId('acc-' . $i);
        }
        $this->tester->assertCount(10, $item->getAccessoryIds());
        $this->tester->assertSame('acc-10', $item->getAccessoryIds()[9]);
        $this->tester->expectThrowable(
            new \InvalidArgumentException('Allowed max 10 ACCESSORY items'),
            static function () use ($item): void {
                $item->addAccessoryId('acc-11');
            },
        );
    }

    public function testAddDeliveryReplacesSameCarrier(): void
    {
        $item = $this->createItem();
        $item->addDelivery(new Delivery(DeliveryIdCz::PPL, 99));
        $item->addDelivery(new Delivery(DeliveryIdCz::DPD, 89));
        $replacement = new Delivery(DeliveryIdCz::PPL, 79);
        $item->addDelivery($replacement);
        $this->tester->assertSame(['PPL', 'DPD'], array_keys($item->getDeliveries()));
        $this->tester->assertSame($replacement, $item->getDeliveries()['PPL']);
    }

    public function testAddSpecialServiceAllowsMax5(): void
    {
        $item = $this->createItem();
        for ($i = 1; $i <= 5; $i++) {
            $item->addSpecialService('service ' . $i);
        }
        $this->tester->assertCount(5, $item->getSpecialServices());
        $this->tester->expectThrowable(
            new \InvalidArgumentException('Allowed max 5 SPECIAL_SERVICE items'),
            static function () use ($item): void {
                $item->addSpecialService('service 6');
            },
        );
    }

    public function testConstructor(): void
    {
        $item = $this->createItem();
        $this->tester->assertSame('item-1', $item->itemId);
        $this->tester->assertSame('Product name', $item->productName);
        $this->tester->assertSame('https://example.org/product', $item->url);
        $this->tester->assertSame(1234.5, $item->priceVat);
    }

    public function testListsKeepOrderAndDuplicates(): void
    {
        $item = $this->createItem();
        $gift = new Gift('gift');
        $item->addGift($gift);
        $item->addGift($gift);
        $item->addImgUrlAlternative('https://example.org/1.jpg');
        $item->addImgUrlAlternative('https://example.org/2.jpg');
        $first = new Param('Barva', 'černá');
        $second = new Param('Barva', 'bílá');
        $item->addParam($first);
        $item->addParam($second);
        $voucher = new SalesVoucher('CODE', 'description');
        $item->addSalesVoucher($voucher);

        $this->tester->assertSame([$gift, $gift], $item->getGifts());
        $this->tester->assertSame(
            ['https://example.org/1.jpg', 'https://example.org/2.jpg'],
            $item->getImgUrlAlternatives(),
        );
        $this->tester->assertSame([$first, $second], $item->getParams());
        $this->tester->assertSame([$voucher], $item->getSalesVouchers());
    }

    private function createItem(): ShopItem
    {
        return new ShopItem('item-1', 'Product name', 'https://example.org/product', 1234.5);
    }
}

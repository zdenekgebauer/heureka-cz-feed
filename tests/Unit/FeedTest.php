<?php

declare(strict_types=1);

namespace ZdenekGebauer\HeurekaCzFeed;

use Codeception\Test\Unit;
use Tests\Support\UnitTester;

class FeedTest extends Unit
{
    protected UnitTester $tester;

    private string $file = '';

    public function testAddAcceptsLongestUrls(): void
    {
        $item = $this->createItem();
        $item->url = 'https://example.org/' . str_repeat('u', 280);
        $item->imgUrl = 'https://example.org/' . str_repeat('i', 235);
        $item->addImgUrlAlternative('https://example.org/' . str_repeat('a', 235));
        $xpath = $this->writeFeed($item);
        $this->tester->assertSame(300, strlen($this->value($xpath, 'URL')));
        $this->tester->assertSame(255, strlen($this->value($xpath, 'IMGURL')));
        $this->tester->assertSame(255, strlen($this->value($xpath, 'IMGURL_ALTERNATIVE')));
    }

    public function testAddAcceptsUppercaseScheme(): void
    {
        $item = $this->createItem();
        $item->url = 'HTTPS://example.org/product';
        $item->imgUrl = 'Http://example.org/img.jpg';
        $xpath = $this->writeFeed($item);
        $this->tester->assertSame('HTTPS://example.org/product', $this->value($xpath, 'URL'));
        $this->tester->assertSame('Http://example.org/img.jpg', $this->value($xpath, 'IMGURL'));
    }

    public function testAddAcceptsValidIds(): void
    {
        $item = $this->createItem();
        $item->itemId = str_repeat('a', 30) . 'Z9_-/x';
        $item->itemGroupId = str_repeat('b', 32) . 'Z9_-';
        $item->addAccessoryId('acc/1');
        $item->addGift(new Gift('gift', 'gift_1-A'));
        $xpath = $this->writeFeed($item);
        $this->tester->assertSame($item->itemId, $this->value($xpath, 'ITEM_ID'));
        $this->tester->assertSame($item->itemGroupId, $this->value($xpath, 'ITEMGROUP_ID'));
    }

    public function testAddRejectsEmptyProductName(): void
    {
        $item = $this->createItem();
        $item->productName = '';
        $this->assertAddThrows($item, 'productName is required');
    }

    public function testAddRejectsInvalidHeurekaCpc(): void
    {
        foreach ([0.0, -1.0, INF, NAN] as $cpc) {
            $item = $this->createItem();
            $item->heurekaCpc = $cpc;
            $this->assertAddThrows($item, 'heurekaCpc must be a finite number greater than zero');
        }
    }

    public function testAddRejectsInvalidIds(): void
    {
        foreach (['', str_repeat('a', 37), 'a b', 'příliš', 'a.b', "a\n"] as $id) {
            $item = $this->createItem();
            $item->itemId = $id;
            $this->assertAddThrows($item, 'itemId must have 1-36 characters A-Z a-z 0-9 _ - /: ' . $id);

            $item = $this->createItem();
            $item->addAccessoryId($id);
            $this->assertAddThrows($item, 'accessoryId must have 1-36 characters A-Z a-z 0-9 _ - /: ' . $id);

            $item = $this->createItem();
            $item->addGift(new Gift('gift', $id));
            $this->assertAddThrows($item, 'gift id must have 1-36 characters A-Z a-z 0-9 _ - /: ' . $id);

            $item = $this->createItem();
            $item->itemGroupId = $id;
            $this->assertAddThrows($item, 'itemGroupId must have 1-36 characters A-Z a-z 0-9 _ -: ' . $id);
        }
        $item = $this->createItem();
        $item->itemGroupId = 'a/b';
        $this->assertAddThrows($item, 'itemGroupId must have 1-36 characters A-Z a-z 0-9 _ -: a/b');
    }

    public function testAddRejectsInvalidPriceVat(): void
    {
        foreach ([0.0, -1.0, INF, NAN] as $price) {
            $item = $this->createItem();
            $item->priceVat = $price;
            $this->assertAddThrows($item, 'priceVat must be a finite number greater than zero');
        }
    }

    public function testAddRejectsInvalidUrl(): void
    {
        $invalidUrls = [
            'ftp://example.org/',
            'xhttps://example.org/',
            'example.org/',
            'https://example.org/a b',
            'https://example.org/příliš',
            "https://example.org/\t",
        ];
        foreach ($invalidUrls as $url) {
            $message = ' must be an http(s) URL without spaces or non-ASCII characters: ' . $url;
            $item = $this->createItem();
            $item->url = $url;
            $this->assertAddThrows($item, 'url' . $message);

            $item = $this->createItem();
            $item->imgUrl = $url;
            $this->assertAddThrows($item, 'imgUrl' . $message);

            $item = $this->createItem();
            $item->addImgUrlAlternative($url);
            $this->assertAddThrows($item, 'imgUrlAlternative' . $message);
        }
    }

    public function testAddRejectsInvalidVat(): void
    {
        foreach ([-0.01, INF, NAN] as $vat) {
            $item = $this->createItem();
            $item->vat = $vat;
            $this->assertAddThrows($item, 'vat must be a finite non-negative number');
        }
    }

    public function testAddRejectsTooLongUrls(): void
    {
        $url = 'https://example.org/' . str_repeat('u', 281);
        $item = $this->createItem();
        $item->url = $url;
        $this->assertAddThrows($item, 'url must have max 300 characters: ' . $url);

        $imgUrl = 'https://example.org/' . str_repeat('i', 236);
        $item = $this->createItem();
        $item->imgUrl = $imgUrl;
        $this->assertAddThrows($item, 'imgUrl must have max 255 characters: ' . $imgUrl);

        $item = $this->createItem();
        $item->addImgUrlAlternative($imgUrl);
        $this->assertAddThrows($item, 'imgUrlAlternative must have max 255 characters: ' . $imgUrl);
    }

    public function testAddRequiresOpen(): void
    {
        $this->tester->expectThrowable(
            new \LogicException('output file is not set, call method open'),
            function (): void {
                new Feed()->add($this->createItem());
            },
        );
    }

    public function testCloseRequiresOpen(): void
    {
        $feed = new Feed();
        $feed->open($this->file);
        $feed->close();
        $this->tester->expectThrowable(
            new \LogicException('output file is not set, call method open'),
            static function () use ($feed): void {
                $feed->close();
            },
        );
    }

    public function testCutsLongValues(): void
    {
        $item = $this->createItem();
        $item->productName = str_repeat('n', 210);
        $item->addGift(new Gift(str_repeat('g', 260)));
        $item->extendedWarranty = new ExtendedWarranty(24, str_repeat('w', 140));
        $item->addSpecialService(str_repeat('s', 140));
        $item->addSalesVoucher(new SalesVoucher(str_repeat('c', 30), str_repeat('d', 140)));

        $xpath = $this->writeFeed($item);
        $lengths = [
            'PRODUCTNAME' => 200,
            'GIFT' => 250,
            'EXTENDED_WARRANTY/DESC' => 128,
            'SPECIAL_SERVICE' => 128,
            'SALES_VOUCHER/CODE' => 24,
            'SALES_VOUCHER/DESC' => 128,
        ];
        foreach ($lengths as $path => $length) {
            $this->tester->assertSame($length, mb_strlen($this->value($xpath, $path)), $path);
        }
    }

    public function testCutsMultibyteValuesByCharacters(): void
    {
        $item = $this->createItem();
        $item->productName = str_repeat('a', 199) . 'čřž';
        $item->addGift(new Gift(str_repeat('ř', 260)));

        $xpath = $this->writeFeed($item);
        $this->tester->assertSame(str_repeat('a', 199) . 'č', $this->value($xpath, 'PRODUCTNAME'));
        $this->tester->assertSame(str_repeat('ř', 250), $this->value($xpath, 'GIFT'));
    }

    public function testDeliveryWithoutCod(): void
    {
        $item = $this->createItem();
        $item->addDelivery(new Delivery(DeliveryIdSk::PACKETA, 2.5));
        $xpath = $this->writeFeed($item);
        $this->tester->assertSame('PACKETA', $this->value($xpath, 'DELIVERY/DELIVERY_ID'));
        $this->tester->assertSame('2.50', $this->value($xpath, 'DELIVERY/DELIVERY_PRICE'));
        $this->tester->assertSame(0, $this->query($xpath, '//DELIVERY_PRICE_COD')->length);
    }

    public function testEscapesCdataEndMarker(): void
    {
        foreach (['a ]]> b', ']]>', ']]>]]>', 'x]]]>y'] as $value) {
            $item = $this->createItem();
            $item->description = $value;
            $item->addParam(new Param('name ' . $value, 'value ' . $value));
            $item->addGift(new Gift('gift ' . $value));
            $xpath = $this->writeFeed($item);
            $this->tester->assertSame($value, $this->value($xpath, 'DESCRIPTION'));
            $this->tester->assertSame('name ' . $value, $this->value($xpath, 'PARAM/PARAM_NAME'));
            $this->tester->assertSame('value ' . $value, $this->value($xpath, 'PARAM/VAL'));
            $this->tester->assertSame('gift ' . $value, $this->value($xpath, 'GIFT'));
        }
        $this->tester->assertStringContainsString(
            '<DESCRIPTION><![CDATA[x]]]]]><![CDATA[>y]]></DESCRIPTION>',
            (string)file_get_contents($this->file),
        );
    }

    public function testFlushesToFileAfter1000Items(): void
    {
        $feed = new Feed();
        $feed->open($this->file);
        for ($i = 1; $i <= 1000; $i++) {
            $feed->add($this->createItem());
        }
        clearstatcache();
        $this->tester->assertSame(0, filesize($this->file));

        $feed->add($this->createItem());
        clearstatcache();
        $this->tester->assertGreaterThan(0, filesize($this->file));

        $feed->close();
        $this->tester->assertSame(1001, $this->query($this->loadFeed(), '/SHOP/SHOPITEM')->length);
    }

    public function testFullItem(): void
    {
        $item = $this->createItem();
        $item->product = 'Product - osobní odběr v Praze';
        $item->description = '<p>Description & more</p>';
        $item->imgUrl = 'https://example.org/img.jpg';
        $item->addImgUrlAlternative('https://example.org/img2.jpg?a=1&b=2');
        $item->addImgUrlAlternative('https://example.org/img3.jpg');
        $item->vat = 21;
        $item->itemType = ItemType::BAZAR;
        $item->heurekaCpc = 5.8;
        $item->manufacturer = 'Black & Decker';
        $item->manufacturerPostalAddress = 'Street 1, 110 00 Praha';
        $item->manufacturerElectronicAddress = 'info@example.org';
        $item->categoryText = 'Heureka.cz | Elektronika | Mobilní telefony';
        $item->ean = '8594000000001';
        $item->isbn = '978-0-123456-47-2';
        $item->productNo = 'MPN-1';
        $item->addParam(new Param('Barva', 'černá'));
        $item->addParam(new Param('Barva', 'bílá'));
        $item->deliveryDate = DeliveryDate::onDate(new \DateTimeImmutable('2026-12-24'));
        $item->addDelivery(new Delivery(DeliveryIdCz::PPL, 99.9, 129));
        $item->addDelivery(new Delivery(DeliveryIdCz::ZASILKOVNA, 0, 0));
        $item->itemGroupId = 'group-1';
        $item->addAccessoryId('acc-1');
        $item->addAccessoryId('acc/2');
        $item->addGift(new Gift('Pouzdro', '0'));
        $item->addGift(new Gift('Nabíječka'));
        $item->extendedWarranty = new ExtendedWarranty(36, 'Prodloužená záruka');
        $item->addSpecialService('Instalace zdarma');
        $item->addSalesVoucher(new SalesVoucher('SLEVA10', 'Sleva 10 %'));
        $item->addSalesVoucher(new SalesVoucher('FREE', 'Doprava zdarma'));

        $this->writeFeed($item);
        $this->tester->assertSame(
            (string)file_get_contents(__DIR__ . '/../Support/Data/feed.xml'),
            (string)file_get_contents($this->file),
        );
    }

    public function testMinimalItem(): void
    {
        $this->writeFeed($this->createItem());

        $expected = <<<'XML'
            <?xml version="1.0" encoding="UTF-8"?>
            <SHOP>
              <SHOPITEM>
                <ITEM_ID>item-1</ITEM_ID>
                <PRODUCTNAME><![CDATA[Product name]]></PRODUCTNAME>
                <URL>https://example.org/product</URL>
                <PRICE_VAT>1234.50</PRICE_VAT>
              </SHOPITEM>
            </SHOP>

            XML;
        $this->tester->assertSame($expected, (string)file_get_contents($this->file));
    }

    public function testOpenTruncatesFile(): void
    {
        file_put_contents($this->file, 'previous content');
        $feed = new Feed();
        $feed->open($this->file);
        $this->tester->assertSame('', file_get_contents($this->file));
        $feed->close();
        $this->tester->assertSame(0, $this->query($this->loadFeed(), '/SHOP/SHOPITEM')->length);
    }

    public function testPriceFormats(): void
    {
        $item = $this->createItem();
        $item->priceVat = 99.999;
        $item->heurekaCpc = 0.24;
        $xpath = $this->writeFeed($item);
        $this->tester->assertSame('100.00', $this->value($xpath, 'PRICE_VAT'));
        $this->tester->assertSame('0,24', $this->value($xpath, 'HEUREKA_CPC'));
    }

    public function testStripsTagsFromDescription(): void
    {
        $item = $this->createItem();
        $item->description = '<p>Bold <b>text</b> & more</p>';
        $this->tester->assertSame('Bold text & more', $this->value($this->writeFeed($item), 'DESCRIPTION'));
    }

    public function testVatFormat(): void
    {
        $values = [[0.0, '0%'], [10.0, '10%'], [10.5, '10.5%'], [12.25, '12.25%'], [10.125, '10.13%'], [100.0, '100%']];
        foreach ($values as [$vat, $text]) {
            $item = $this->createItem();
            $item->vat = $vat;
            $this->tester->assertSame($text, $this->value($this->writeFeed($item), 'VAT'));
        }
    }

    protected function _after(): void
    {
        if (is_file($this->file)) {
            unlink($this->file);
        }
    }

    protected function _before(): void
    {
        $this->file = (string)tempnam(sys_get_temp_dir(), 'heureka');
    }

    private function assertAddThrows(ShopItem $item, string $message): void
    {
        $feed = new Feed();
        $feed->open($this->file);
        $this->tester->expectThrowable(
            new \InvalidArgumentException($message),
            static function () use ($feed, $item): void {
                $feed->add($item);
            },
        );
    }

    private function createItem(): ShopItem
    {
        return new ShopItem('item-1', 'Product name', 'https://example.org/product', 1234.5);
    }

    private function loadFeed(): \DOMXPath
    {
        $document = new \DOMDocument();
        $this->tester->assertTrue($document->loadXML((string)file_get_contents($this->file)));
        return new \DOMXPath($document);
    }

    /** @return \DOMNodeList<\DOMNameSpaceNode|\DOMNode> */
    private function query(\DOMXPath $xpath, string $expression): \DOMNodeList
    {
        $nodes = $xpath->query($expression);
        if ($nodes === false) {
            throw new \LogicException('invalid XPath ' . $expression);
        }
        return $nodes;
    }

    private function value(\DOMXPath $xpath, string $path): string
    {
        $nodes = $this->query($xpath, '/SHOP/SHOPITEM/' . $path);
        $this->tester->assertSame(1, $nodes->length, $path);
        return (string)$nodes->item(0)?->nodeValue;
    }

    private function writeFeed(ShopItem $item): \DOMXPath
    {
        $feed = new Feed();
        $feed->open($this->file);
        $feed->add($item);
        $feed->close();
        return $this->loadFeed();
    }
}

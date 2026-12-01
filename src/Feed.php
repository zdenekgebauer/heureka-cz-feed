<?php

declare(strict_types=1);

namespace ZdenekGebauer\HeurekaCzFeed;

/**
 * @see https://sluzby.heureka.cz/napoveda/xml-feed/
 * @see https://sluzby.heureka.sk/napoveda/xml-feed/
 */
class Feed extends \XMLWriter
{
    private const string ITEM_GROUP_ID_PATTERN = '/^[A-Za-z0-9_-]{1,36}$/D';

    private const string ITEM_ID_PATTERN = '#^[A-Za-z0-9_/-]{1,36}$#D';

    private string $file = '';

    private int $itemCounter = 0;

    public function add(ShopItem $item): void
    {
        if ($this->file === '') {
            throw new \LogicException('output file is not set, call method open');
        }

        $this->assertValidItem($item);

        $this->startElement('SHOPITEM');
        $this->writeProduct($item);
        $this->writePrices($item);
        $this->writeClassification($item);
        $this->writeDeliveries($item);
        $this->writeExtras($item);
        $this->endElement(); // SHOPITEM

        $this->itemCounter++;
        if ($this->itemCounter > 1000) {
            file_put_contents($this->file, $this->flush(), FILE_APPEND);
            $this->itemCounter = 0;
        }
    }

    public function close(): void
    {
        if ($this->file === '') {
            throw new \LogicException('output file is not set, call method open');
        }

        $this->endElement(); // SHOP
        $this->endDocument();

        file_put_contents($this->file, $this->flush(), FILE_APPEND);
        $this->file = '';
    }

    public function open(string $xmlFile): void
    {
        file_put_contents($xmlFile, '');

        $this->file = $xmlFile;
        $this->openMemory();
        $this->startDocument('1.0', 'UTF-8');
        $this->setIndent(true);
        $this->setIndentString('  ');
        $this->startElement('SHOP');

        $this->itemCounter = 0;
    }

    private function assertValidIds(ShopItem $item): void
    {
        $this->assertValidItemId('itemId', $item->itemId);
        if ($item->itemGroupId !== null && preg_match(self::ITEM_GROUP_ID_PATTERN, $item->itemGroupId) !== 1) {
            throw new \InvalidArgumentException(
                'itemGroupId must have 1-36 characters A-Z a-z 0-9 _ -: ' . $item->itemGroupId,
            );
        }
        foreach ($item->getAccessoryIds() as $accessoryId) {
            $this->assertValidItemId('accessoryId', $accessoryId);
        }
        foreach ($item->getGifts() as $gift) {
            if ($gift->id !== null) {
                $this->assertValidItemId('gift id', $gift->id);
            }
        }
    }

    private function assertValidItem(ShopItem $item): void
    {
        if ($item->productName === '') {
            throw new \InvalidArgumentException('productName is required');
        }
        if ($item->priceVat <= 0 || !is_finite($item->priceVat)) {
            throw new \InvalidArgumentException('priceVat must be a finite number greater than zero');
        }
        if ($item->heurekaCpc !== null && ($item->heurekaCpc <= 0 || !is_finite($item->heurekaCpc))) {
            throw new \InvalidArgumentException('heurekaCpc must be a finite number greater than zero');
        }
        if ($item->vat !== null && ($item->vat < 0 || !is_finite($item->vat))) {
            throw new \InvalidArgumentException('vat must be a finite non-negative number');
        }
        $this->assertValidIds($item);
        $this->assertValidUrl('url', $item->url, 300);
        if ($item->imgUrl !== null) {
            $this->assertValidUrl('imgUrl', $item->imgUrl, 255);
        }
        foreach ($item->getImgUrlAlternatives() as $imgUrl) {
            $this->assertValidUrl('imgUrlAlternative', $imgUrl, 255);
        }
    }

    private function assertValidItemId(string $name, string $id): void
    {
        if (preg_match(self::ITEM_ID_PATTERN, $id) !== 1) {
            throw new \InvalidArgumentException($name . ' must have 1-36 characters A-Z a-z 0-9 _ - /: ' . $id);
        }
    }

    // Heureka requires URLs without spaces and diacritics
    private function assertValidUrl(string $name, string $url, int $maxLength): void
    {
        if (preg_match('#^https?://#i', $url) !== 1 || preg_match('/[^\x21-\x7E]/', $url) === 1) {
            throw new \InvalidArgumentException(
                $name . ' must be an http(s) URL without spaces or non-ASCII characters: ' . $url,
            );
        }
        if (strlen($url) > $maxLength) {
            throw new \InvalidArgumentException($name . ' must have max ' . $maxLength . ' characters: ' . $url);
        }
    }

    private function cut(string $value, int $maxLength): string
    {
        return mb_substr($value, 0, $maxLength, 'UTF-8');
    }

    private function formatPrice(float $price): string
    {
        return number_format($price, 2, '.', '');
    }

    private function writeCdataSafe(string $content): void
    {
        // "]]>" would end the section early, so it is split across two adjacent CDATA sections
        $parts = explode(']]>', $content);
        $last = count($parts) - 1;
        foreach ($parts as $index => $part) {
            $this->writeCdata(($index > 0 ? '>' : '') . $part . ($index < $last ? ']]' : ''));
        }
    }

    private function writeClassification(ShopItem $item): void
    {
        $this->writeElementCDataIfNotNull('MANUFACTURER', $item->manufacturer);
        $this->writeElementCDataIfNotNull('MANUFACTURER_POSTAL_ADDRESS', $item->manufacturerPostalAddress);
        $this->writeElementCDataIfNotNull('MANUFACTURER_ELECTRONIC_ADDRESS', $item->manufacturerElectronicAddress);
        $this->writeElementCDataIfNotNull('CATEGORYTEXT', $item->categoryText);
        $this->writeElementIfNotNull('EAN', $item->ean);
        $this->writeElementIfNotNull('ISBN', $item->isbn);
        $this->writeElementIfNotNull('PRODUCTNO', $item->productNo);
        foreach ($item->getParams() as $param) {
            $this->startElement('PARAM');
            $this->writeElementCData('PARAM_NAME', $param->name);
            $this->writeElementCData('VAL', $param->value);
            $this->endElement();
        }
    }

    private function writeDeliveries(ShopItem $item): void
    {
        $this->writeElementIfNotNull('DELIVERY_DATE', $item->deliveryDate?->value());
        foreach ($item->getDeliveries() as $delivery) {
            $this->startElement('DELIVERY');
            $this->writeElement('DELIVERY_ID', $delivery->id->value);
            $this->writeElement('DELIVERY_PRICE', $this->formatPrice($delivery->price));
            if ($delivery->priceCod !== null) {
                $this->writeElement('DELIVERY_PRICE_COD', $this->formatPrice($delivery->priceCod));
            }
            $this->endElement();
        }
    }

    private function writeElementCData(string $name, string $content): void
    {
        $this->startElement($name);
        $this->writeCdataSafe($content);
        $this->endElement();
    }

    private function writeElementCDataIfNotNull(string $name, ?string $content): void
    {
        if ($content !== null) {
            $this->writeElementCData($name, $content);
        }
    }

    private function writeElementIfNotNull(string $name, ?string $content): void
    {
        if ($content !== null) {
            $this->writeElement($name, $content);
        }
    }

    private function writeExtras(ShopItem $item): void
    {
        $this->writeElementIfNotNull('ITEMGROUP_ID', $item->itemGroupId);
        foreach ($item->getAccessoryIds() as $accessoryId) {
            $this->writeElement('ACCESSORY', $accessoryId);
        }
        foreach ($item->getGifts() as $gift) {
            $this->startElement('GIFT');
            if ($gift->id !== null) {
                $this->writeAttribute('ID', $gift->id);
            }
            $this->writeCdataSafe($this->cut($gift->name, 250));
            $this->endElement();
        }
        if ($item->extendedWarranty instanceof ExtendedWarranty) {
            $this->startElement('EXTENDED_WARRANTY');
            $this->writeElement('VAL', (string)$item->extendedWarranty->months);
            $this->writeElementCData('DESC', $this->cut($item->extendedWarranty->description, 128));
            $this->endElement();
        }
        foreach ($item->getSpecialServices() as $specialService) {
            $this->writeElementCData('SPECIAL_SERVICE', $this->cut($specialService, 128));
        }
        foreach ($item->getSalesVouchers() as $salesVoucher) {
            $this->startElement('SALES_VOUCHER');
            $this->writeElement('CODE', $this->cut($salesVoucher->code, 24));
            $this->writeElementCData('DESC', $this->cut($salesVoucher->description, 128));
            $this->endElement();
        }
    }

    private function writePrices(ShopItem $item): void
    {
        $this->writeElement('PRICE_VAT', $this->formatPrice($item->priceVat));
        if ($item->vat !== null) {
            $vat = rtrim(rtrim(number_format($item->vat, 2, '.', ''), '0'), '.');
            $this->writeElement('VAT', $vat . '%');
        }
        $this->writeElementIfNotNull('ITEM_TYPE', $item->itemType?->value);
        if ($item->heurekaCpc !== null) {
            $this->writeElement('HEUREKA_CPC', number_format($item->heurekaCpc, 2, ',', ''));
        }
    }

    private function writeProduct(ShopItem $item): void
    {
        $this->writeElement('ITEM_ID', $item->itemId);
        $this->writeElementCData('PRODUCTNAME', $this->cut($item->productName, 200));
        $this->writeElementCDataIfNotNull('PRODUCT', $item->product);
        if ($item->description !== null) {
            $this->writeElementCData('DESCRIPTION', strip_tags($item->description));
        }
        $this->writeElement('URL', $item->url);
        $this->writeElementIfNotNull('IMGURL', $item->imgUrl);
        foreach ($item->getImgUrlAlternatives() as $imgUrl) {
            $this->writeElement('IMGURL_ALTERNATIVE', $imgUrl);
        }
    }
}

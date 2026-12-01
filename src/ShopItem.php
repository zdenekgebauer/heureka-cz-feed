<?php

declare(strict_types=1);

namespace ZdenekGebauer\HeurekaCzFeed;

use function count;

/**
 * @see https://sluzby.heureka.cz/napoveda/xml-feed/
 * @see https://sluzby.heureka.sk/napoveda/xml-feed/
 */
class ShopItem
{
    /** full category path separated by " | ", ideally from the Heureka category tree */
    public ?string $categoryText = null;

    /** null = availability is shown in the shop */
    public ?DeliveryDate $deliveryDate = null;

    public ?string $description = null;

    /** EAN-13, required for books, films, music and comics */
    public ?string $ean = null;

    public ?ExtendedWarranty $extendedWarranty = null;

    /** max price per click, null = no bid */
    public ?float $heurekaCpc = null;

    public ?string $imgUrl = null;

    /** ISBN-10 or ISBN-13 with hyphens */
    public ?string $isbn = null;

    /** variants of clothing and footwear only */
    public ?string $itemGroupId = null;

    public ?ItemType $itemType = null;

    public ?string $manufacturer = null;

    /** e-mail or URL of a contact form */
    public ?string $manufacturerElectronicAddress = null;

    public ?string $manufacturerPostalAddress = null;

    /** product name with optional distribution or pickup info */
    public ?string $product = null;

    /** manufacturer part number */
    public ?string $productNo = null;

    /** VAT rate in percent */
    public ?float $vat = null;

    /** @var list<string> */
    private array $accessoryIds = [];

    /** @var array<string, Delivery> */
    private array $deliveries = [];

    /** @var list<Gift> */
    private array $gifts = [];

    /** @var list<string> */
    private array $imgUrlAlternatives = [];

    /** @var list<Param> */
    private array $params = [];

    /** @var list<SalesVoucher> */
    private array $salesVouchers = [];

    /** @var list<string> */
    private array $specialServices = [];

    /** @param float $priceVat final price incl. VAT, in CZK for heureka.cz, in EUR for heureka.sk */
    public function __construct(
        public string $itemId,
        public string $productName,
        public string $url,
        public float $priceVat,
    ) {
    }

    /** @param string $itemId ITEM_ID of the accessory */
    public function addAccessoryId(string $itemId): void
    {
        if (count($this->accessoryIds) >= 10) {
            throw new \InvalidArgumentException('Allowed max 10 ACCESSORY items');
        }
        $this->accessoryIds[] = $itemId;
    }

    public function addDelivery(Delivery $delivery): void
    {
        $this->deliveries[$delivery->id->value] = $delivery;
    }

    public function addGift(Gift $gift): void
    {
        $this->gifts[] = $gift;
    }

    public function addImgUrlAlternative(string $imgUrl): void
    {
        $this->imgUrlAlternatives[] = $imgUrl;
    }

    public function addParam(Param $param): void
    {
        $this->params[] = $param;
    }

    public function addSalesVoucher(SalesVoucher $salesVoucher): void
    {
        $this->salesVouchers[] = $salesVoucher;
    }

    // Heureka ignores all SPECIAL_SERVICE elements of an item that has more than 5
    public function addSpecialService(string $specialService): void
    {
        if (count($this->specialServices) >= 5) {
            throw new \InvalidArgumentException('Allowed max 5 SPECIAL_SERVICE items');
        }
        $this->specialServices[] = $specialService;
    }

    /** @return list<string> */
    public function getAccessoryIds(): array
    {
        return $this->accessoryIds;
    }

    /** @return array<string, Delivery> */
    public function getDeliveries(): array
    {
        return $this->deliveries;
    }

    /** @return list<Gift> */
    public function getGifts(): array
    {
        return $this->gifts;
    }

    /** @return list<string> */
    public function getImgUrlAlternatives(): array
    {
        return $this->imgUrlAlternatives;
    }

    /** @return list<Param> */
    public function getParams(): array
    {
        return $this->params;
    }

    /** @return list<SalesVoucher> */
    public function getSalesVouchers(): array
    {
        return $this->salesVouchers;
    }

    /** @return list<string> */
    public function getSpecialServices(): array
    {
        return $this->specialServices;
    }
}

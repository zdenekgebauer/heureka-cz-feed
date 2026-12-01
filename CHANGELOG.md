# Changelog

All notable changes to this project are documented in this file.
The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/)
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.0.0] - 2026-12-01

First release as a standalone library

### Added

- Composer package `zdenekgebauer/heureka-cz-feed`, requires PHP 8.4, `ext-libxml`, `ext-mbstring`, `ext-xmlreader`
  and `ext-xmlwriter`.
- Codeception unit tests with 100 % line coverage and 100 % mutation score (Infection).
- Lando environment, ECS, Rector, PHPStan (level max) and composer-dependency-analyser; GitHub Actions build on
  PHP 8.4 and 8.5.
- Heureka.sk support: enum `DeliveryIdSk` with the carriers of heureka.sk.
- Elements `HEUREKA_CPC` (the property existed but was never written), `MANUFACTURER_POSTAL_ADDRESS`,
  `MANUFACTURER_ELECTRONIC_ADDRESS` and `PRODUCTNO`.
- `DeliveryDate` with `inStock()`, `days()` and `onDate()`; enum `ItemType`.
- More than one `SALES_VOUCHER` per item (`ShopItem::addSalesVoucher()`).
- Validation in `Feed::add()`: format and length of `ITEM_ID`, `ITEMGROUP_ID`, `ACCESSORY` and the `GIFT` `ID`;
  `URL`, `IMGURL` and `IMGURL_ALTERNATIVE` must be `http(s)` URLs without spaces or diacritics, max 300 / 255
  characters; `heurekaCpc`, `vat` and all prices must be finite. Value objects validate their own values.
- Limits from the specification: max 10 `ACCESSORY` and max 5 `SPECIAL_SERVICE` per item.

### Changed

- `ShopItem::__construct(itemId, productName, url, priceVat)` — `description` is an optional property now,
  `priceVatCzk` is renamed to `priceVat` (EUR for heureka.sk).
- `deliveryDate` takes a `DeliveryDate` instead of `int|DateTimeInterface`; `null` omits the element instead of
  writing an empty one.
- `itemType` takes `ItemType` instead of a string.
- `Delivery` takes a `DeliveryIdCz` / `DeliveryIdSk` enum instead of a string with class constants, and the
  properties are `price` / `priceCod` instead of `priceVatCzk` / `priceCodVatCzk`. The carrier lists follow the current
  specifications — removed from heureka.cz: `123KURIER`, `CESKA_POSTA_NAPOSTU`, `HDS`, `TNT`, `WEDO_BOX`,
  `WEDO_HOME`, `WEDO_POINT`; added: `BALIKOVNA_NA_ADRESU`, `DB_SCHENKER`, `EMONS`, `GLS_PARCELBOX`, `ONE_BOX`,
  `ONE_COURIER`, `ONE_POINT`, `QDL`, `UPS_ACCESS_POINT`.
- `Voucher` is renamed to `SalesVoucher`, `ShopItem::$salesVoucher` to `addSalesVoucher()` / `getSalesVouchers()`.
- Lists are filled by `add*()`: `addAccessoryId()`, `addImgUrlAlternative()`, `addSpecialService()` replace the
  `set*()` methods, `addParam()` / `getParams()` replace `addParameter()` / `getParameters()`.
- Params and gifts with the same name are kept (two values of `Barva`), they used to overwrite each other.
- `Param::$value` and `Gift::$id` are strings; value objects are `readonly`.
- `VAT` is written as `21%` as in the specification, it used to be `21`.
- Prices are always written with two decimal places (`1234.50`), `HEUREKA_CPC` with a decimal comma.
- `ITEM_ID` and `ITEMGROUP_ID` are validated instead of silently truncated to 36 characters.

### Removed

- `VIDEO_URL`, `DUES` (`$duesVat`), `$brand` and `get/setShopDepots()` — not part of the specification.
  `setShopDepots()` wrote to an undeclared property and `getShopDepots()` failed with a `TypeError` before it.

### Fixed

- **Truncated values no longer split a character.** The length limits were applied with `substr()`, which counts
  bytes; a limit falling inside a Czech character produced invalid UTF-8 and a feed no XML parser would read.
  Values are now truncated by characters with `mb_substr()`, which also matches the limits of the specification.
- **Text containing `]]>` no longer breaks the feed.** The sequence ended the CDATA section early and the rest of the
  text was parsed as markup. It is now split across two adjacent CDATA sections, so the text reads back unchanged.
- **A gift with `ID` `0` keeps its attribute.** The ID was checked as a boolean, so `0` and `"0"` were dropped.
- **Missing limits of the specification are applied:** `GIFT` 250, `EXTENDED_WARRANTY` `DESC` 128,
  `SALES_VOUCHER` `CODE` 24 and `DESC` 128. `PRODUCT` is no longer cut to 255, the specification sets no limit.

[1.0.0]: https://github.com/zdenekgebauer/heureka-cz-feed/releases/tag/1.0.0

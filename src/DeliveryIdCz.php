<?php

declare(strict_types=1);

namespace ZdenekGebauer\HeurekaCzFeed;

/**
 * DELIVERY_ID values, other values are rejected by Heureka
 *
 * @see https://sluzby.heureka.cz/napoveda/xml-feed/
 */
enum DeliveryIdCz: string
{
    case ALZABOX = 'ALZABOX';

    case ALZAPOINT = 'ALZAPOINT';

    case BALIKOVNA_BOX = 'BALIKOVNA_BOX';

    case BALIKOVNA_DEPOTAPI = 'BALIKOVNA_DEPOTAPI';

    case BALIKOVNA_NA_ADRESU = 'BALIKOVNA_NA_ADRESU';

    case CESKA_POSTA = 'CESKA_POSTA';

    case CESKA_POSTA_DOPORUCENA_ZASILKA = 'CESKA_POSTA_DOPORUCENA_ZASILKA';

    case CSAD_LOGISTIK_OSTRAVA = 'CSAD_LOGISTIK_OSTRAVA';

    case DB_SCHENKER = 'DB_SCHENKER';

    case DHL = 'DHL';

    case DPD = 'DPD';

    case DPD_BOX = 'DPD_BOX';

    case DPD_PICKUP = 'DPD_PICKUP';

    case DSV = 'DSV';

    case EMONS = 'EMONS';

    case FEDEX = 'FEDEX';

    case FOFR = 'FOFR';

    case GEBRUDER_WEISS = 'GEBRUDER_WEISS';

    case GEIS = 'GEIS';

    case GLS = 'GLS';

    case GLS_PARCELBOX = 'GLS_PARCELBOX';

    case GLS_PARCELSHOP = 'GLS_PARCELSHOP';

    case MESSENGER = 'MESSENGER';

    case ONE_BOX = 'ONE_BOX';

    case ONE_COURIER = 'ONE_COURIER';

    case ONE_POINT = 'ONE_POINT';

    case ONLINE = 'ONLINE';

    case PPL = 'PPL';

    case PPL_PARCELBOX = 'PPL_PARCELBOX';

    case PPL_PARCELSHOP = 'PPL_PARCELSHOP';

    case QDL = 'QDL';

    case RABEN_LOGISTICS = 'RABEN_LOGISTICS';

    case RHENUS_LOGISTICS = 'RHENUS_LOGISTICS';

    case SEEGMULLER = 'SEEGMULLER';

    case TOPTRANS = 'TOPTRANS';

    case UPS = 'UPS';

    case UPS_ACCESS_POINT = 'UPS_ACCESS_POINT';

    case VLASTNI_PREPRAVA = 'VLASTNI_PREPRAVA';

    case Z_BOX = 'Z_BOX';

    case ZASILKOVNA = 'ZASILKOVNA';

    case ZASILKOVNA_NA_ADRESU = 'ZASILKOVNA_NA_ADRESU';
}

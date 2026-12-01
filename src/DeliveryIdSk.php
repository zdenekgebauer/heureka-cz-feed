<?php

declare(strict_types=1);

namespace ZdenekGebauer\HeurekaCzFeed;

/**
 * DELIVERY_ID values, other values are rejected by Heureka
 *
 * @see https://sluzby.heureka.sk/napoveda/xml-feed/
 */
enum DeliveryIdSk: string
{
    case ALZABOX = 'ALZABOX';

    case ALZAPOINT = 'ALZAPOINT';

    case BALIKOBOX = 'BALIKOBOX';

    case BALIKOVO = 'BALIKOVO';

    case BALIKOVO_BOX = 'BALIKOVO_BOX';

    case DACHSER = 'DACHSER';

    case DB_SCHENKER = 'DB_SCHENKER';

    case DEPO = 'DEPO';

    case DHL = 'DHL';

    case DPD = 'DPD';

    case DPD_BOX = 'DPD_BOX';

    case DPD_PICKUP = 'DPD_PICKUP';

    case DSV = 'DSV';

    case EMONS = 'EMONS';

    case EXPRES_KURIER = 'EXPRES_KURIER';

    case EXPRESS_ONE = 'EXPRESS_ONE';

    case FEDEX = 'FEDEX';

    case FOFR = 'FOFR';

    case GEBRUDER_WEISS = 'GEBRUDER_WEISS';

    case GEIS = 'GEIS';

    case GLS = 'GLS';

    case GLS_BALIKOMAT = 'GLS_BALIKOMAT';

    case GLS_DEPO = 'GLS_DEPO';

    case GLS_PARCELSHOP = 'GLS_PARCELSHOP';

    case GO4 = 'GO4';

    case MESSENGER = 'MESSENGER';

    case ONLINE = 'ONLINE';

    case PACKETA = 'PACKETA';

    case PACKETA_DOMOV = 'PACKETA_DOMOV';

    case PALETEXPRESS = 'PALETEXPRESS';

    case POSTA_POINT = 'POSTA_POINT';

    case PPL_PARCELBOX = 'PPL_PARCELBOX';

    case PPL_PARCELSHOP = 'PPL_PARCELSHOP';

    case QDL = 'QDL';

    case RABEN_LOGISTICS = 'RABEN_LOGISTICS';

    case RHENUS_LOGISTICS = 'RHENUS_LOGISTICS';

    case SDS = 'SDS';

    case SLOVENSKA_POSTA = 'SLOVENSKA_POSTA';

    case SLOVENSKA_POSTA_NAPOSTU_DEPOTAPI = 'SLOVENSKA_POSTA_NAPOSTU_DEPOTAPI';

    case SPS = 'SPS';

    case TOPTRANS = 'TOPTRANS';

    case UPS = 'UPS';

    case VLASTNA_PREPRAVA = 'VLASTNA_PREPRAVA';

    case WEDO_BOX = 'WEDO_BOX';

    case WEDO_HOME = 'WEDO_HOME';

    case WEDO_POINT = 'WEDO_POINT';

    case Z_BOX = 'Z_BOX';
}

<?php
/**
 * 2007-2026 PrestaShop
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Academic Free License (AFL 3.0)
 * that is bundled with this package in the file LICENSE.txt.
 * It is also available through the world-wide-web at this URL:
 * http://opensource.org/licenses/afl-3.0.php
 * If you did not receive a copy of the license and are unable to
 * obtain it through the world-wide-web, please send an email
 * to license@prestashop.com so we can send you a copy immediately.
 *
 * DISCLAIMER
 *
 * Do not edit or add to this file if you wish to upgrade PrestaShop to newer
 * versions in the future. If you wish to customize PrestaShop for your
 * needs please refer to http://www.prestashop.com for more information.
 *
 * @author    Boxtal
 * @copyright 2007-2026 PrestaShop SA / 2018-2026 Boxtal
 * @license   http://opensource.org/licenses/afl-3.0.php  Academic Free License (AFL 3.0)
 * International Registered Trademark & Property of PrestaShop SA
 */
/**
 * Contains code for frontend util class.
 */

namespace Boxtal\BoxtalConnectPrestashop\Util;

if (!defined('_PS_VERSION_')) {
    exit;
}

/**
 * Frontend util class.
 *
 * Helper for frontend calls.
 */
class FrontendUtil
{
    /**
     * Get map url.
     *
     * @return string|null
     */
    public static function getMapUrl()
    {
        $path = ConfigurationUtil::get('BX_MAP_TOKEN_URL');
        $token = ShippingApiUtil::getMapToken($path);

        if (null !== $token) {
            return str_replace(
                '${access_token}',
                $token,
                ConfigurationUtil::get('BX_MAP_BOOTSTRAP_URL')
            );
        }

        return null;
    }

    /**
     * Get closest parcel point for a cart and shipping method.
     *
     * @param \Cart $cart cart
     * @param int $carrierId shipping method id
     *
     * @return mixed|null
     */
    public static function getCartClosestPoint($cart, $carrierId)
    {
        $parcelPoints = self::getCartParcelPoints($cart, $carrierId);
        if (null !== $parcelPoints && count($parcelPoints->nearbyParcelPoints) > 0) {
            foreach ($parcelPoints->nearbyParcelPoints as $parcelPoint) {
                $distanceFromSearchLocation = null;
                if (property_exists($parcelPoint, 'distanceFromSearchLocation')) {
                    $distanceFromSearchLocation = $parcelPoint->distanceFromSearchLocation;
                }
                $parcelPoint->parcelPoint->{'distanceFromSearchLocation'} = $distanceFromSearchLocation;

                return ParcelPointUtil::normalizePoint((object) $parcelPoint->parcelPoint);
            }
        }

        return null;
    }

    /**
     * Get Parcel points list for the current cart address and carrier
     *
     * @param \Cart $cart cart
     * @param int $carrierId shipping method id
     *
     * @return mixed|null
     */
    public static function getCartParcelPoints($cart, $carrierId)
    {
        $networks = ShippingMethodUtil::getSelectedParcelPointNetworks($carrierId);
        $address = AddressUtil::convert(new \Address((int) $cart->id_address_delivery));
        $result = null;

        if (!empty($networks)) {
            $storageKey = EncodeUtil::hash(
                'bx' . EncodeUtil::encode($networks) . EncodeUtil::encode($address)
            );
            $storageData = CartStorageUtil::get($cart->id, $storageKey);

            if ($storageData !== null) {
                $result = EncodeUtil::decode($storageData);
            } else {
                $response = ShippingApiUtil::getParcelPoints($address, $networks);
                if ($response !== null
                    && property_exists($response, 'nearbyParcelPoints')
                    && is_array($response->nearbyParcelPoints)) {
                    $result = $response;
                    CartStorageUtil::set((int) $cart->id, $storageKey, EncodeUtil::encode($result));
                }
            }
        }

        return $result;
    }
}

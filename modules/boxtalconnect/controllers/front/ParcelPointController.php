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
 * Contains code for the parcel point controller class.
 */

namespace Boxtal\BoxtalConnectPrestashop\Controllers\Front;

if (!defined('_PS_VERSION_')) {
    exit;
}

use Boxtal\BoxtalConnectPrestashop\Util\CartStorageUtil;
use Boxtal\BoxtalConnectPrestashop\Util\ConfigurationUtil;
use Boxtal\BoxtalConnectPrestashop\Util\FrontendUtil;
use Boxtal\BoxtalConnectPrestashop\Util\ParcelPointUtil;
use Boxtal\BoxtalConnectPrestashop\Util\ShippingMethodUtil;

/**
 * Parcel point controller class.
 *
 * @class       ParcelPointController
 */
class ParcelPointController
{
    /**
     * Add scripts.
     *
     * @return string html
     */
    public static function addScripts()
    {
        $instance = \BoxtalConnect::getInstance();
        $translation = [
            'error' => [
                'carrierNotFound' => $instance->l('Unable to find a carrier'),
                'couldNotSelectPoint' => $instance->l('An error occurred during parcel point selection'),
                'webglNotSupported' => $instance->l('Cannot display map: WebGl not supported'),
            ],
            'text' => [
                'chooseParcelPoint' => $instance->l('Choose this parcel point'),
                'closeMap' => $instance->l('Close map'),
                'closedLabel' => $instance->l('Closed     '),
            ],
            'distance' => $instance->l('%s km away'),
        ];

        $smarty = $instance->getSmarty();
        $smarty->assign('translation', $translation);
        $smarty->assign('token', \Tools::getToken(false));
        $smarty->assign('mapLogoImageUrl', ConfigurationUtil::getMapLogoImageUrl());
        $smarty->assign('mapLogoHrefUrl', ConfigurationUtil::getMapLogoHrefUrl());
        $smarty->assign('module', $instance->name);

        $instance->addJs('bx-maplibre-gl', 'views/js/maplibre-gl.min.js', 99);
        $instance->addJs('bx-parcel-point', 'views/js/parcel-point.min.js', 100);

        $instance->addCss('bx-maplibre-gl', 'views/css/maplibre-gl.css', 100);
        $instance->addCss('bx-parcel-point', 'views/css/parcel-point.css', 100);

        return $instance->displayTemplate('front/shipping-method/header.tpl');
    }

    /**
     * Add point info.
     *
     * @param array $params cart info
     *
     * @return string|null html
     */
    public static function initPoints($params)
    {
        if (!isset($params['cart'])) {
            return null;
        }
        $cart = $params['cart'];

        $address = new \Address((int) $cart->id_address_delivery);
        $parcelPointNetworks = ShippingMethodUtil::getAllSelectedParcelPointNetworks();
        if (!empty($parcelPointNetworks)) {
            $instance = \BoxtalConnect::getInstance();
            $smarty = $instance->getSmarty();
            $smarty->assign('cartId', (int) $cart->id);
            $smarty->assign('token', \Tools::getToken(false));

            return $instance->displayTemplate('front/shipping-method/parcelPoint.tpl');
        }

        return null;
    }

    /**
     * Order creation.
     *
     * @param array $params list of order params
     *
     * @void
     */
    public static function orderCreated($params)
    {
        if (!isset($params['cart'], $params['order'])) {
            return;
        }

        $cart = $params['cart'];
        $order = $params['order'];
        $carrierId = $cart->id_carrier;

        $orderPoint = null;
        $chosenPoint = ParcelPointUtil::getChosenPoint($cart->id, $carrierId);
        $closestPoint = FrontendUtil::getCartClosestPoint($cart, $carrierId);

        if (null !== $chosenPoint) {
            $orderPoint = $chosenPoint;
        } elseif (null !== $closestPoint) {
            $orderPoint = $closestPoint;
        }

        CartStorageUtil::delete($cart->id);
        ParcelPointUtil::setOrderParcelPoint($order->id, $orderPoint);
    }
}

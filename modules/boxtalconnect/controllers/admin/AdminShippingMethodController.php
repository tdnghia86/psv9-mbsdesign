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
// phpcs:disable PSR1.Classes.ClassDeclaration.MissingNamespace

if (!defined('_PS_VERSION_')) {
    exit;
}

/*
 * Contains code for the shipping method admin controller.
 */
use Boxtal\BoxtalConnectPrestashop\Controllers\Misc\NoticeController;
use Boxtal\BoxtalConnectPrestashop\Util\AuthUtil;
use Boxtal\BoxtalConnectPrestashop\Util\ConfigurationUtil;
use Boxtal\BoxtalConnectPrestashop\Util\EncodeUtil;
use Boxtal\BoxtalConnectPrestashop\Util\OrderUtil;
use Boxtal\BoxtalConnectPrestashop\Util\ShippingMethodUtil;
use Boxtal\BoxtalConnectPrestashop\Util\ShopUtil;

/**
 * Shipping method admin controller class.
 */
class AdminShippingMethodController extends ModuleAdminController
{
    /**
     * Construct function.
     *
     * @void
     */
    public function __construct()
    {
        $this->bootstrap = true;
        $this->className = 'AdminShippingMethodController';
        parent::__construct();
    }

    /**
     * Controller init.
     *
     * @void
     */
    public function init()
    {
        NoticeController::removeNotice(
            NoticeController::$pairing,
            ShopUtil::$shopGroupId,
            ShopUtil::$shopId
        );

        parent::init();
        if (Tools::isSubmit('submitParcelPointNetworks')) {
            $this->handleParcelPointNetworksForm();
        }
        if (Tools::isSubmit('submitPluginParameters')) {
            $this->handlePluginParametersForm();
        }
        $instance = BoxtalConnect::getInstance();
        $smarty = $instance->getSmarty();
        $smarty->assign('title', 'Boxtal Connect');
        $smarty->assign('notices', NoticeController::renderNotices($instance->getContext()->controller));
        if (true === ShopUtil::$multistore && null === ShopUtil::$shopId) {
            $this->content = $instance->displayTemplate('admin/multistoreAccessDenied.tpl');

            return;
        } elseif (!AuthUtil::canUsePlugin()) {
            $shopGroupId = ShopUtil::$shopGroupId;
            $shopId = ShopUtil::$shopId;
            $onboardingLink = ConfigurationUtil::getOnboardingLink($shopGroupId, $shopId);
            $helpCenterLink = $instance->getContext()->language->locale == 'fr-FR'
                ? 'https://help.boxtal.com/fr/fr/article/getting-started-bc-prestashop'
                : 'https://help.boxtal.com/fr/en/article/getting-started-bc-prestashop';
            $smarty->assign('onboardingLink', $onboardingLink);
            $smarty->assign('moduleName', $instance->displayName);
            $smarty->assign('companyName', 'Boxtal');
            $smarty->assign('pluginName', 'Boxtal Connect');
            $smarty->assign('helpCenterLink', $helpCenterLink);
            $this->content = $instance->displayTemplate('admin/onboarding.tpl');

            return;
        }

        $parcelPointNetworks = (array) EncodeUtil::decode(
            ConfigurationUtil::get('BX_PP_NETWORKS')
        );
        uasort($parcelPointNetworks, 'Boxtal\BoxtalConnectPrestashop\Util\MiscUtil::compare');

        $smarty->assign('parcelPointNetworks', $parcelPointNetworks);
        $carriers = ShippingMethodUtil::getShippingMethods();
        foreach ((array) $carriers as $c => $carrier) {
            if (file_exists(_PS_SHIP_IMG_DIR_ . (int) $carrier['id_carrier'] . '.jpg')) {
                $carriers[$c]['logo'] = _THEME_SHIP_DIR_ . (int) $carrier['id_carrier'] . '.jpg';
            }
            $carriers[$c]['parcel_point_networks'] = EncodeUtil::decode($carriers[$c]['parcel_point_networks']);
        }
        $smarty->assign('carriers', $carriers);

        $langId = $instance->getContext()->language->id;
        $orderStatuses = OrderUtil::getOrderStatuses($langId);
        $orderPrepared = ConfigurationUtil::getAsInt('BX_ORDER_PREPARED');
        $orderShipped = ConfigurationUtil::getAsInt('BX_ORDER_SHIPPED');
        $orderDelivered = ConfigurationUtil::getAsInt('BX_ORDER_DELIVERED');
        $logging = ConfigurationUtil::getAsInt('BX_LOGGING');

        if (null !== $orderPrepared) {
            $isValidOrderPrepared = false;
            foreach ($orderStatuses as $status) {
                if ($status['id_order_state'] === $orderPrepared) {
                    $isValidOrderPrepared = true;
                }
            }

            if (false === $isValidOrderPrepared) {
                $orderPrepared = null;
                ConfigurationUtil::set('BX_ORDER_PREPARED', $orderPrepared);
            }
        }

        if (null !== $orderShipped) {
            $isValidOrderShipped = false;
            foreach ($orderStatuses as $status) {
                if ($status['id_order_state'] === $orderShipped) {
                    $isValidOrderShipped = true;
                }
            }

            if (false === $isValidOrderShipped) {
                $orderShipped = null;
                ConfigurationUtil::set('BX_ORDER_SHIPPED', $orderShipped);
            }
        }

        if (null !== $orderDelivered) {
            $isValidOrderDelivered = false;
            foreach ($orderStatuses as $status) {
                if ($status['id_order_state'] === $orderDelivered) {
                    $isValidOrderDelivered = true;
                }
            }

            if (false === $isValidOrderDelivered) {
                $orderDelivered = null;
                ConfigurationUtil::set('BX_ORDER_DELIVERED', $orderDelivered);
            }
        }

        $trackingUrlPattern = ConfigurationUtil::getTrackingUrlPattern();
        $helpCenterUrl = ConfigurationUtil::getHelpCenterUrl();
        $shippingRulesUrl = ConfigurationUtil::getShippingRulesUrl();
        $mapSetupUrl = ConfigurationUtil::getMapSetupUrl();
        $smarty->assign('trackingUrlPattern', str_replace('%s', '@', $trackingUrlPattern));
        $smarty->assign('shippingRulesUrl', $shippingRulesUrl);
        $smarty->assign('helpCenterUrl', $helpCenterUrl);
        $smarty->assign('mapSetupUrl', $mapSetupUrl);
        $smarty->assign('carriersUrl', $instance->getContext()->link->getAdminLink('AdminCarriers'));
        $smarty->assign('zonesSettingsUrl', $instance->getContext()->link->getAdminLink('AdminZones'));
        $smarty->assign('companyName', 'Boxtal');
        $smarty->assign('orderStatuses', $orderStatuses);
        $smarty->assign('orderPrepared', $orderPrepared);
        $smarty->assign('orderShipped', $orderShipped);
        $smarty->assign('orderDelivered', $orderDelivered);
        $smarty->assign('logging', $logging);

        // fix 1.2.7 => 1.2.8 update cache issues
        $smarty->assign('tutoUrl', $helpCenterUrl);

        $this->content = $instance->displayTemplate('admin/configuration/settings.tpl');
    }

    /**
     * Handle parcel point networks form.
     *
     * @void
     */
    private function handleParcelPointNetworksForm()
    {
        $carriers = ShippingMethodUtil::getShippingMethods();
        foreach ((array) $carriers as $carrier) {
            $parcelPointNetworks = Tools::isSubmit('parcelPointNetworks_' . (int) $carrier['id_carrier']) ?
                Tools::getValue('parcelPointNetworks_' . (int) $carrier['id_carrier']) : [];
            ShippingMethodUtil::setSelectedParcelPointNetworks((int) $carrier['id_carrier'], $parcelPointNetworks);
        }
    }

    /**
     * Handle tracking events form.
     *
     * @void
     */
    private function handlePluginParametersForm()
    {
        if (Tools::isSubmit('orderPrepared')) {
            $status = Tools::getValue('orderPrepared');
            if ('' === $status) {
                ConfigurationUtil::set('BX_ORDER_PREPARED', null);
            } else {
                ConfigurationUtil::set('BX_ORDER_PREPARED', (int) $status);
            }
        }

        if (Tools::isSubmit('orderShipped')) {
            $status = Tools::getValue('orderShipped');
            if ('' === $status) {
                ConfigurationUtil::set('BX_ORDER_SHIPPED', null);
            } else {
                ConfigurationUtil::set('BX_ORDER_SHIPPED', (int) $status);
            }
        }

        if (Tools::isSubmit('orderDelivered')) {
            $status = Tools::getValue('orderDelivered');
            if ('' === $status) {
                ConfigurationUtil::set('BX_ORDER_DELIVERED', null);
            } else {
                ConfigurationUtil::set('BX_ORDER_DELIVERED', (int) $status);
            }
        }

        $logging = Tools::isSubmit('logging') && Tools::getValue('logging') === '1';
        ConfigurationUtil::set('BX_LOGGING', $logging);
    }
}

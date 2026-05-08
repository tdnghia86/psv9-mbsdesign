<?php
/**
 * 2007-2025 PrestaShop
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
 * @author    PrestaShop SA <contact@prestashop.com>
 * @copyright 2007-2025 PrestaShop SA
 * @license   http://opensource.org/licenses/afl-3.0.php  Academic Free License (AFL 3.0)
 *  International Registered Trademark & Property of PrestaShop SA
 */
if (!defined('_PS_VERSION_')) {
    exit;
}

/**
 * Class AdminColissimoAjaxController
 */
class AdminColissimoAjaxController extends ModuleAdminController
{
    /** @var Colissimo $module */
    public $module;

    public function __construct()
    {
        parent::__construct();
    }

    public function ajaxProcessUseReturnAddress()
    {
        $return_adr = Tools::getValue('returnAddress');
        Configuration::updateValue('COLISSIMO_USE_RETURN_ADDRESS', (int) $return_adr);
        $return = [
            'error' => false,
            'message' => $this->module->l('Settings saved successfully'),
        ];
        die(json_encode($return));
    }

    /**
     * @return void
     */
    public function ajaxProcessConnectToColissimobox()
    {
        $credentials = ColissimoTools::getCredentials();
        $urlCbox = Tools::getValue('redirectUrl');
        $request = new ColissimoboxConnectRequest($credentials);
        $client = new ColissimoClient();
        $client->setRequest($request);
        $this->module->logger->info(sprintf('Request Connect Colissimo Box :'), ['request' => json_decode($request->getRequest(true), true)]);
        try {
            /** @var ColissimoboxConnectResponse $response */
            $colissimoLinks = $client->request();
            $response = $colissimoLinks->response;
            switch ($urlCbox) {
                case 'services':
                    $redirectUrl = $response['urlParamServices'];
                    break;

                case 'contact':
                    $redirectUrl = $response['urlConnectedCbox'];
                    break;

                case 'labelsPackaging':
                    $redirectUrl = $response['urlEtiquettesEtEmballages'];
                    break;

                default:
                    $redirectUrl = $response['urlConnectedCbox'];
                    break;
            }
            $return = [
                'error' => false,
                'redirect_url' => $redirectUrl,
            ];
            die(json_encode($return));
        } catch (Exception $e) {
            $this->module->logger->error('Exception thrown: ' . $e->getMessage());
        }
        $return = [
            'error' => true,
            'message' => $this->module->l('An error occurred. Please try again.'),
        ];
        die(json_encode($return));
    }

    /**
     * @return void
     * @throws SmartyException
     */
    public function ajaxProcessBackOrderColissimoAssignment()
    {
        $carrierId = (int)Tools::getValue('id_carrier');
        $carrier = new Carrier((int)$carrierId);
        $idCarrierReference = $carrier->id_reference;
        if ($carrier->external_module_name == $this->module->name) {
            $serviceType = ColissimoService::getServiceTypeByIdCarrier((int)$idCarrierReference);
            if ($serviceType == ColissimoService::TYPE_RELAIS) {
                $widgetToken = $this->module->getWidgetToken();
                $idDeliveryAddress = (int)Tools::getValue('delivery_address');
                $deliveryAddress = new Address($idDeliveryAddress);
                $this->context->smarty->assign(
                    [
                        'colissimo_widget_token' => $widgetToken,
                        'colissimo_widget_lang' => $this->context->language->iso_code,
                        'preparation_time' => Configuration::get('COLISSIMO_ORDER_PREPARATION_TIME'),
                        'delivery_address' => [
                            'address' => $deliveryAddress->address1,
                            'zipcode' => $deliveryAddress->postcode,
                            'city' => $deliveryAddress->city,
                            'iso_country' => Country::getIsoById($deliveryAddress->id_country),
                        ],
                    ]
                );
                $widget = $this->context->smarty->fetch($this->module->getTemplatePath('views/templates/admin/admin_order/widget.tpl'));
                $pickupPoint = $this->context->smarty->fetch($this->module->getTemplatePath('views/templates/admin/admin_order/pickup-point-address.tpl'));
                $return = [
                    'is_relais' => true,
                    'html_result' => $pickupPoint . $widget,
                ];
                die(json_encode($return));
            }
        }
        $return = [
            'is_relais' => false,
        ];
        die(json_encode($return));
    }

    /**
     * @return void
     * @throws SmartyException
     */
    public function ajaxProcessBackOrderSelectPickupPoint()
    {
        $infoSelectedPoint = json_decode(Tools::getValue('infoPoint'), true);
        $colissimoId = $infoSelectedPoint['colissimo_id'];
        $pickupPoint = ColissimoPickupPoint::getPickupPointByIdColissimo($colissimoId);
        $pickupPoint->hydrate(array_map('pSQL', $infoSelectedPoint));
        $cartId = Tools::getValue('cartId');
        $cart = new Cart((int)$cartId);
        $deliveryAddress = new Address((int)$cart->id_address_delivery);
        try {
            $pickupPoint->save();
            ColissimoCartPickupPoint::updateCartPickupPoint(
                (int)$cartId,
                (int)$pickupPoint->id,
                $deliveryAddress->phone_mobile
            );
        } catch (Exception $e) {
            $this->module->logger->error($e->getMessage());
        }
        $widgetToken = $this->module->getWidgetToken();
        $this->context->smarty->assign(
            [
                'colissimo_pickup_point' => $pickupPoint,
                'colissimo_widget_token' => $widgetToken,
                'colissimo_widget_lang' => $this->context->language->iso_code,
                'preparation_time' => Configuration::get('COLISSIMO_ORDER_PREPARATION_TIME'),
                'delivery_address' => [
                    'address' => $deliveryAddress->address1,
                    'zipcode' => $deliveryAddress->postcode,
                    'city' => $deliveryAddress->city,
                    'iso_country' => Country::getIsoById($deliveryAddress->id_country),
                ],
            ]
        );
        $html = $this->context->smarty->fetch($this->module->getTemplatePath('views/templates/admin/admin_order/pickup-point-address.tpl'));
        die(json_encode((['html_result' => $html])));
    }

}

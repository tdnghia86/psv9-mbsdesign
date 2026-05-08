<?php
/**
 * NOTICE OF LICENSE
 *
 * @author Mondial Relay <offrestart@mondialrelay.fr>
 * @copyright Copyright (c) Mondial Relay
 * @license http://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */
require_once _PS_MODULE_DIR_ . '/mondialrelay/classes/MondialrelayCarrierMethod.php';

use MondialRelay\MondialRelay\Component\DeliveryModeInterface;
use MondialRelay\MondialRelay\Component\DeliveryTypeInterface;
use MondialrelayClasslib\Actions\DefaultActions;

if (!defined('_PS_VERSION_')) {
    exit;
}

class NewCarrierActions extends DefaultActions
{
    public function setConveyor($conveyorData)
    {
        if (!isset($conveyorData['errors'])) {
            $conveyorData['errors'] = [];
        }
        parent::setConveyor($conveyorData);
    }

    protected function getCarrierFromConveyor()
    {
        if (empty($this->conveyor['carrier']) && !empty($this->conveyor['id_carrier'])) {
            $carrier = new Carrier($this->conveyor['id_carrier']);
        } else {
            $carrier = $this->conveyor['carrier'];
        }
        if (!$carrier || !Validate::isLoadedObject($carrier)) {
            return false;
        }
        return $carrier;
    }

    public function addNativeCarrier()
    {
        if (empty($this->conveyor['name'])) {
            return false;
        }
        if (empty($this->conveyor['delay'])) {
            return false;
        }

        // Create carrier
        $carrier = new Carrier();

        $delay_lang = [];
        foreach (Language::getLanguages(false) as $lang) {
            $delay_lang[$lang['id_lang']] = $this->conveyor['delay'];
        }

        $carrier->name = $this->conveyor['name'];
        $carrier->active = 1;
        $carrier->range_behavior = 1;
        $carrier->need_range = 1;
        $carrier->external_module_name = 'mondialrelay';
        $carrier->shipping_method = Carrier::SHIPPING_METHOD_WEIGHT;
        $carrier->delay = $delay_lang;
        $carrier->is_module = 1;
        $carrier->id_shop_list = MondialrelayTools::getShopsWithModuleEnabled(
            Module::getModuleIdByName('mondialrelay'),
            Shop::getContextListShopID()
        );

        try {
            if (!$carrier->add()) {
                $this->conveyor['errors'][] = $this->l('Failed to create Prestashop carrier.', 'NewCarrierActions');
                return false;
            }
        } catch (Exception $e) {
            $this->conveyor['errors'][] = sprintf(
                $this->l('Failed to create Prestashop carrier : %s', 'NewCarrierActions'),
                $e->getMessage()
            );
            return false;
        }

        if ($this->conveyor['delivery_type'] === DeliveryTypeInterface::INPOST) {
            $carrierIconFile = 'logo_inpost.png';
        } elseif ($this->conveyor['delivery_type'] === DeliveryTypeInterface::MONDIAL_RELAY) {
            if ($this->conveyor['delivery_mode'] === DeliveryModeInterface::MONDIAL_RELAY_LOCKER) {
                $carrierIconFile = 'icone-locker.png';
            } elseif ($this->conveyor['delivery_mode'] === 'HOM') {
                $carrierIconFile = 'logo-home.png';
            } else {
                $carrierIconFile = 'icone-mr.png';
            }
        }

        if (isset($carrierIconFile) && $carrierIconFile) {
            copy(
                _PS_MODULE_DIR_ . 'mondialrelay/views/img/' . $carrierIconFile,
                _PS_SHIP_IMG_DIR_ . '/' . (int) $carrier->id . '.jpg'
            );
        }

        $this->conveyor['carrier'] = $carrier;
        return true;
    }

    public function addMondialRelayCarrierMethod()
    {
        if (empty($this->conveyor['delivery_mode'])) {
            $this->conveyor['errors'][] = $this->l('Failed to create Mondial Relay carrier method : missing Delivery mode.', 'NewCarrierActions');
            return false;
        }
        if (empty($this->conveyor['insurance_level']) && (string) $this->conveyor['insurance_level'] != '0') {
            $this->conveyor['errors'][] = $this->l('Failed to create Mondial Relay carrier method : missing Insurance level.', 'NewCarrierActions');
            return false;
        }

        $carrier = $this->getCarrierFromConveyor();
        if (!$carrier || !Validate::isLoadedObject($carrier)) {
            $this->conveyor['errors'][] = $this->l('Failed to create Mondial Relay carrier method : invalid Prestashop carrier', 'NewCarrierActions');
            return false;
        }

        // Create our Mondial Relay Carrier method
        $carrierMethod = new MondialrelayCarrierMethod();
        $carrierMethod->id_carrier = (int) $carrier->id;
        $carrierMethod->delivery_mode = $this->conveyor['delivery_mode'];
        $carrierMethod->delivery_type = $this->conveyor['delivery_type'];
        $carrierMethod->insurance_level = $this->conveyor['insurance_level'];
        $carrierMethod->id_reference = (int) $carrier->id;

        try {
            if (!$carrierMethod->add()) {
                $this->conveyor['errors'][] = $this->l('Failed to create Mondial Relay carrier method.', 'NewCarrierActions');
                return false;
            }
        } catch (Exception $e) {
            $this->conveyor['errors'][] = sprintf(
                $this->l('Failed to create Mondial Relay carrier method : %s.', 'NewCarrierActions'),
                $e->getMessage()
            );
            return false;
        }

        return true;
    }

    public function setDefaultZones()
    {
        $carrier = $this->getCarrierFromConveyor();
        if (!$carrier || !Validate::isLoadedObject($carrier)) {
            $this->conveyor['errors'][] = $this->l('Failed to add default zones to carrier : invalid Prestashop carrier', 'NewCarrierActions');
            return true;
        }

        // Set default carrier zones (all zones)
        // This will automatically associate all carrier ranges to the zone, if any (i.e. the 'delivery' table will be filled)
        $zones = Zone::getZones();
        foreach ($zones as $zone) {
            if (!$carrier->addZone($zone['id_zone'])) {
                // This can be configured in BO later, so don't fail the process
                $this->errors[] = sprintf(
                    $this->l('Failed to add zone "%s" to carrier.', 'NewCarrierActions'),
                    $zone['name']
                );
            }
        }

        return true;
    }

    public function setDefaultRangeWeight()
    {
        return true;
    }

    public function setDefaultRangePrice()
    {
        return true;
    }

    public function setDefaultGroups()
    {
        $carrier = $this->getCarrierFromConveyor();
        if (!$carrier || !Validate::isLoadedObject($carrier)) {
            $this->conveyor['errors'][] = $this->l('Failed to associate customer groups to carrier : invalid Prestashop carrier', 'NewCarrierActions');
            return true;
        }

        // This can be configured in BO later, so don't fail the process
        try {
            $groups = Group::getGroups(Configuration::get('PS_LANG_DEFAULT'));
            if (!$carrier->setGroups(array_column($groups, 'id_group'))) {
                $this->conveyor['errors'][] = $this->l('Failed to associate customer groups to carrier.', 'NewCarrierActions');
            }
        } catch (Exception $e) {
            $this->conveyor['errors'][] = sprintf(
                $this->l('Failed to associate customer groups to carrier : %s.', 'NewCarrierActions'),
                $e->getMessage()
            );
        }

        return true;
    }
}

<?php

class mbsproductcarrier extends Module
{
    const HOOK_ADD_URLS = 'mbsproductcarrier';
    const MBS_DELIVERY_PRICE = 'mbsdeliveryprice';
    public function __construct()
    {
        $this->name = 'mbsproductcarrier';
        $this->tab = 'seo';
        $this->version = '4.2.0';
        $this->author = 'PrestaShop';
        $this->need_instance = 0;
        $this->bootstrap = true;
        parent::__construct();
        $this->displayName = $this->trans('mbsproductcarrier', array(), 'Modules.Gsitemap.Admin');
        $this->description = $this->trans('Generate your Google sitemap file', array(), 'Modules.Gsitemap.Admin');
        $this->ps_versions_compliancy = array(
            'min' => '1.7.1.0',
            'max' => _PS_VERSION_,
        );

    }

    public function install() {
        return parent::install() && $this->installHook() && $this->registerHook(self::HOOK_ADD_URLS) /*&& $this->registerHook(self::MBS_DELIVERY_PRICE)*/;
    }

    public function uninstall() {
        $hook = new Hook(Hook::getIdByName(self::HOOK_ADD_URLS));
        if (Validate::isLoadedObject($hook)) {
            $hook->delete();
        }
        $hook = new Hook(Hook::getIdByName(self::MBS_DELIVERY_PRICE));
        if (Validate::isLoadedObject($hook)) {
            $hook->delete();
        }
        return parent::uninstall();
    }


public function isUsingNewTranslationSystem()
{
    return true;
}


    /**
     * Registers hook(s)
     *
     * @return bool
     */
    protected function installHook()
    {
        $hook = new Hook();
        $hook->name = self::HOOK_ADD_URLS;
        $hook->title = 'MBS product carrier';
        $hook->description = 'Hook returning if the product is an heavy product';
        $hook->position = true;

       /* $result = $hook->save();
        $hook = new Hook();
        $hook->name = self::MBS_DELIVERY_PRICE;
        $hook->title = 'MBS delivery price';
        $hook->description = 'Hook returning delivery price from cart';
        $hook->position = true;*/

        return $hook->save();/* && $result;*/
    }

    public function hookMbsproductcarrier($params) {
        $product = new Product($params['product']['id']);
        $weight = $product->weight;
        $status = 0;

        $features = $product->getFrontFeatures((int)$this->context->language->id);
        foreach ($features as $key => $value) {
            if ($value['id_feature'] == 61) {
                $status = 1;
            }
        }

        foreach($product->getCarriers() as $carrier) {
            if ($carrier['id_carrier'] == 245 || $carrier['id_carrier'] == 246 || $carrier['id_carrier'] == 247 || $carrier['id_carrier'] == 237) {
                $status = 1;
            }
        }
        if ($weight > 1) {
            $status = 1;
        }

        if ($status) {
            return $this->display(__FILE__, 'views/templates/front/hook/heavy.tpl');
        } else {
            return $this->display(__FILE__, 'views/templates/front/hook/light.tpl');
        }
        

       //  //if(in_array($_SERVER['REMOTE_ADDR'], array('172.71.122.126', '172.71.122.127', '172.71.134.104', '141.101.68.229', '141.101.68.228'))){
       //      $heavyCarriers= Db::getInstance()->executeS('select id_carrier from '._DB_PREFIX_.'carrier where name like \'Objet lourd%\'');
       //      $idList=[];
       //      foreach ($heavyCarriers as $c){
       //          $idList[]=$c['id_carrier'];
       //      }
       //      foreach($product->getCarriers() as $carrier) {             
       //          if(in_array($carrier['id_carrier'], $idList)){
       //              return $this->display(__FILE__, 'views/templates/front/hook/heavy.tpl');
       //          }
       //      }
       //      return $this->display(__FILE__, 'views/templates/front/hook/light.tpl');
       // /* }else{
       //      foreach($product->getCarriers() as $carrier) {
       //          if($carrier['id_carrier'] === "183" || $carrier['id_carrier'] === "185" || $carrier['id_carrier'] === "199" || $carrier['id_carrier'] === "184" || $carrier['id_carrier'] === "200" || $carrier['id_carrier'] === "203" || $carrier['id_carrier'] === "204") {
       //              return $this->display(__FILE__, 'views/templates/front/hook/heavy.tpl');
       //          }
       //      }
       //      return $this->display(__FILE__, 'views/templates/front/hook/light.tpl');
       //  }*/

    }
/*
    public function hookMbsdeliveryprice() {
        $id_zone = Context::getContext()->country->id_zone;
        $groups = Context::getContext()->customer->getGroups();
        $cart = Context::getContext()->cart;
        $weightTotal = Context::getContext()->cart->getTotalWeight();
        $priceTotal = Context::getContext()->cart->getOrderTotal(true, Cart::BOTH_WITHOUT_SHIPPING);
        $price = 999999999;
        $carriers = Carrier::getCarriersForOrder($id_zone, $groups, $cart);
        foreach($carriers as $carrier) {
            if($carrier->id !== '') {
                if($carrier->is_free) {
                   return 0;
                }
                if($carrier->shipping_method == '1') {
                    $new_price = $carrier->getDeliveryPriceByWeight($weightTotal, $id_zone);
                    if($price < $new_price) {
                        $price = $new_price;
                    }
                }
                if($carrier->shipping_method == '2') {
                    $new_price = $carrier->getDeliveryPriceByPrice($priceTotal, $id_zone);
                    if($price < $new_price) {
                        $price = $new_price;
                    }
                }
            }
        }
        return $price;
    }
*/
}

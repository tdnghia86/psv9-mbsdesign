<?php
/**
 * NOTICE OF LICENSE
 *
 * This file is licenced under the Software License Agreement.
 * With the purchase or the installation of the software in your application
 * you accept the licence agreement.
 *
 * You must not modify, adapt or create derivative works of this source code
 *
 *  @author    Frederic Moreau
 *  @copyright 2020 -2023 BeComWeb
 *  @license   LICENSE.txt
 */

declare(strict_types=1);

use PrestaShop\Module\ChangeProductCreationDate\Form\Modifier\ProductFormModifier;
use PrestaShop\PrestaShop\Core\Domain\Product\ValueObject\ProductId;

if (!defined('_PS_VERSION_')) {
    exit;
}

require_once __DIR__ . '/vendor/autoload.php';

class ChangeProductCreationDate extends Module
{
    /**
     * @var array
     * List of hooks
     */
    protected $hooks;
    
    public function __construct()
    {
        $this->name                   = 'changeproductcreationdate';
        $this->tab                    = 'administration';
        $this->version                = '1.3.0';
        $this->author                 = 'BeComWeb';
        $this->need_instance          = 0;
        $this->ps_versions_compliancy = ['min' => '8.1.0', 'max' => _PS_VERSION_];
        $this->bootstrap              = true;
        
        parent::__construct();

        $this->displayName = $this->trans('Product creation date', [], 'Modules.Changeproductcreationdate.Admin');
        $this->description = $this->trans('Change product creation date from product add/edit form', [], 'Modules.Changeproductcreationdate.Admin');
        
        $this->confirmUninstall = $this->trans('Are you sure you want to uninstall this module ?', [], 'Admin.Notifications.Warning');

        $this->hooks = [
            'displayAdminProductsOptionsStepTop',
            'actionAdminControllerSetMedia',
            'actionProductFormBuilderModifier'
        ];
    }
    
    /**
     * For "old" product page only
     */
    public function hookDisplayAdminProductsOptionsStepTop($params)
    {
        if (!$this->newAdminProductPageIsEnabled()) {
            //Instantiate current product
            $product = new \Product((int)$params['id_product']);
            $this->smarty->assign(array(
                'product_id' => $product->id,
                'product_creation_date' => \Tools::substr($this->getProductCreationDate($product), 0, -9),
                'module_token' => \Tools::getAdminToken('AdminChangeproductcreationdate'),
                'ajax_error_text' => $this->trans('Technical error ! Unable to contact update controller. If this problem persists please reset this module.', [], 'Modules.Changeproductcreationdate.Admin')
            ));
            return $this->fetch('module:changeproductcreationdate/views/templates/admin/changeproductcreationdate.tpl');
        }
    }

    
    /**
     * Add JS file to admin product page
     */
    public function hookActionAdminControllerSetMedia()
    {
        if (!$this->newAdminProductPageIsEnabled() && isset($this->context->controller->controller_name) && $this->context->controller->controller_name == 'AdminProducts') {
            $this->context->controller->addJS($this->_path.'views/js/changeproductcreationdate.js');
        }
    }

    /**
     * For product page V2
     *
     * @param array $params
     */
    public function hookActionProductFormBuilderModifier(array $params): void
    {
        /** @var ProductFormModifier $productFormModifier */
        $productFormModifier = $this->get(ProductFormModifier::class);
        $productId = isset($params['id']) ? new ProductId((int) $params['id']) : null;

        $productFormModifier->modify($productId, $params['form_builder']);
    }
 
    /**
     * Product creation date to display is different if we are in multistore context or not
     */
    public function getProductCreationDate(\Product $product)
    {
        $multishop_is_active = (bool)\Configuration::get('PS_MULTISHOP_FEATURE_ACTIVE');
        //Returns date_add property in single store context
        if (!$multishop_is_active || ($multishop_is_active && (\Shop::getContext() != \Shop::CONTEXT_SHOP))) {
            return \Db::getInstance()->getValue('
                SELECT `date_add` FROM ' . _DB_PREFIX_ . 'product
                WHERE `id_product` = "' . (int) $product->id . '" 
            ');
        } else {
            return \Db::getInstance()->getValue('
                SELECT `date_add` FROM ' . _DB_PREFIX_ . 'product_shop
                WHERE `id_product` = "' . (int) $product->id . '" AND `id_shop` = "' . (int) $this->context->shop->id . '" 
            ');
        }
    }

    /**
     * Update prodct creation date - for one-shop or all shops, depending on context
     */
    public function updateProductCreationDate(int $productId, string $newDate)
    {
        if (\Shop::isFeatureActive() && (\Shop::getContext() != \Shop::CONTEXT_SHOP)) {
            foreach (\Shop::getContextListShopID(true) as $id_shop) {
                $product = new Product($productId, false, null, (int)$id_shop);
                if (\Validate::isLoadedObject($product)) {
                    $product->date_add = $newDate;
                    $productUpdate = $product->update();
                    if (!$productUpdate) {
                        break;
                    }
                }
            }
            $updateMsg = $this->trans('Creation date has been updated successfully for all your shops.', [], 'Modules.Changeproductcreationdate.Admin');
        } else {
            $product = new \Product($productId, false, null, (int)$this->context->shop->id);
            $product->date_add = $newDate;
            $productUpdate = $product->update();
            $updateMsg = $this->trans('Creation date has been updated successfully for the current shop.', [], 'Modules.Changeproductcreationdate.Admin');
        }

        return [
            'result' => (isset($productUpdate) && (false !== $productUpdate)),
            'msg' => $updateMsg ?? $this->trans('An error occured while updating creation date. At least one of your shop has not been updated. Please try again.', [], 'Modules.Changeproductcreationdate.Admin')
        ];
    }

    /**
     * Check if admin product page V2 is enabled
     */
    public function newAdminProductPageIsEnabled() : bool
    {
        $status = (bool)\Db::getInstance()->getValue('
            SELECT `state` FROM `'._DB_PREFIX_.'feature_flag` WHERE `name` = "product_page_v2"
        ');
        return (true === $status);
    }
    
    /**
     * Install process
     */
    public function install()
    {
        if (\Shop::isFeatureActive()) {
            \Shop::setContext(\Shop::CONTEXT_ALL);
        }
        if (!parent::install() || !$this->registerHooks()  || !$this->installAdminController()) {
            return false;
        }
        return true;
    }

    /**
     * Register module on each j=hook it belongs
     */
    public function registerHooks() : bool
    {
        foreach ($this->hooks as $h) {
            if (!$this->registerHook($h)) {
                return false;
            }
        }
        return true;
    }

    /**
     * Register admin controller
     */
    public function installAdminController()
    {
        $tab = new \Tab();
        $tab->active = 1;
        foreach (\Language::getLanguages(false) as $lang) {
            $tab->name[$lang['id_lang']] = 'ChangeproductcreationdateController';
        }
        $tab->class_name = 'AdminChangeproductcreationdate';
        $tab->module = $this->name;
        $tab->id_parent = - 1;
        if ($tab->add()) {
            return true;
        } else {
            return false;
        }
    }
    
    /**
     * Uninstall process
     */
    public function uninstall()
    {
        if (!parent::uninstall() || !$this->uninstallAdminController()) {
            return false;
        }
        return true;
    }

    /**
     * Remove admin controller
     */
    public function uninstallAdminController()
    {
        $tab = Tab::getInstanceFromClassName('AdminChangeproductcreationdate');
        if (Validate::isLoadedObject($tab)) {
            $tab->delete();
        }
        return true;
    }

    /**
     * Reset process
     */
    public function reset()
    {
        if (!$this->uninstall()) {
            return false;
        }
        if (!$this->install()) {
            return false;
        }
        return true;
    }

    /**
     * @see https://devdocs.prestashop.com/8/modules/creation/module-translation/new-system/#translating-your-module
     *
     * @return bool
     */
    public function isUsingNewTranslationSystem(): bool
    {
        return true;
    }
}

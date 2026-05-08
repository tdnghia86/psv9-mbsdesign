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

class AdminChangeproductcreationdateController extends ModuleAdminController
{
    public $ssl = true;

    public function __construct()
    {
        parent::__construct();
        $this->token = \Tools::getAdminToken('AdminChangeproductcreationdate');
    }

    public function ajaxProcessUpdateCreationDate()
    {
        if (empty($productId = (int)\Tools::getValue('id_product'))) { // Check if product id is valid
            $return = [
                'result' => false,
                'msg' => $this->module->getTranslator()->trans('An error occured while retrieving product. Please refresh this page and try again.', [], 'Modules.Changeproductcreationdate.Admin')
            ];
        } else if (!\Validate::isDate($newDate = \Tools::getValue('product_creation_date'))) { // Then check if date is valid
            $return = [
                'result' => false,
                'msg' => $this->module->getTranslator()->trans('Invalid date. Please correct it then submit it again', [], 'Modules.Changeproductcreationdate.Admin')
            ];
        } else {
            $return = $this->module->updateProductCreationDate($productId, $newDate);
        }

        // Return data
        die(json_encode($return));
    }
}

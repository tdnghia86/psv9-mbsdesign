<?php

use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class deliverytimedeliveryModuleFrontController extends ModuleFrontController {

    /**
     * @arrayAccess
     *
     * @return string|null
     */
    public function getDeliveryInformation($product, $id_lang, $out_of_stock)
    {
        if ($product['quantity'] > 0) {
            return Configuration::get('PS_LABEL_DELIVERY_TIME_AVAILABLE', $id_lang);
        } elseif ($out_of_stock) {
            return Configuration::get('PS_LABEL_DELIVERY_TIME_OOSBOA', $id_lang);
        }

        return null;
    }

    public function display()
    {
$productId = Tools::getValue('product_id');
        $combinaisonId = Tools::getValue('combinaison_id');
        $product = new Product($productId);
        if(! $product->id) {
            throw new NotFoundHttpException();
        }
        $response = [
            'status' => 'success',
            'data' => ''
        ];
        $combinaison = $product->getAttributeCombinationsById($combinaisonId, Context::getContext()->language->id);

        if(count($combinaison) == 0) {
            $combinaison = [];
            $combinaison['quantity'] = StockAvailable::getQuantityAvailableByProduct($product->id);
        } else {
            $combinaison = $combinaison[0];
        }


        StockManager::getStockByCarrier($combinaison);
        $delivery_information = $this->getDeliveryInformation($combinaison, Context::getContext()->language->id, Product::isAvailableWhenOutOfStock(StockAvailable::outOfStock($productId)));

	$out_stock_available = Product::isAvailableWhenOutOfStock(StockAvailable::outOfStock($productId));
        
        if($product->additional_delivery_times == 1) {
            if($delivery_information) {
                $response['data'] = "<span class='delivery-information product-available'>
              <i class='material-icons rtl-no-flip product-available'>&#xE5CA;</i>
              {$delivery_information}
          </span>";
                $this->ajaxRender(json_encode($response));
                return;
            }
        }

        if($product->additional_delivery_times == 2) {
            if($combinaison['quantity'] > 0) {
                $icon = $out_stock_available ? '&#xE5CA;' : '&#xE002;';
                $response['data'] = "<span class='delivery-information' class='product-last-items'>
              <i class='material-icons product-last-items'>$icon</i>
              {$product->delivery_in_stock[Context::getContext()->language->id]}
          </span>";
                $this->ajaxRender(json_encode($response));
                return;
            } elseif ($combinaison['quantity'] <= 0) {
                if ($product->availability == 'available') {
                    if(array_key_exists(Context::getContext()->language->id, $product->delivery_out_stock)) {
                        $delivery_out_stock = $product->delivery_out_stock[Context::getContext()->language->id];
                    } else {
                        $delivery_out_stock = '';
                    }

                    $response['data'] = "<span class='delivery-information' class='product-unavailable'><i class='material-icons rtl-no-flip product-available'>&#xE5CA;</i>{$delivery_out_stock}</span>";
                    $this->ajaxRender(json_encode($response));
                    return;
                } else {
                    $icon = $out_stock_available ? '&#xE5CA;' : '&#xE14B;';
                    if(array_key_exists(Context::getContext()->language->id, $product->delivery_out_stock)) {
                        $delivery_out_stock = $product->delivery_out_stock[Context::getContext()->language->id];
                    } else {
                        $delivery_out_stock = '';
                    }
                    $response['data'] = "<span class='delivery-information' class='product-unavailable'><i class='material-icons product-unavailable'>$icon</i>{$delivery_out_stock}</span>";
                    $this->ajaxRender(json_encode($response));
                    return;
                }
            }
        }
        $this->ajaxRender(json_encode($response));
        return;
    }
}

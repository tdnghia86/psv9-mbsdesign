{*
* 2007-2024 PrestaShop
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
*  @author     PrestaShop SA <contact@prestashop.com>
*  @copyright  2007-2024 PrestaShop SA
*  @license    http://opensource.org/licenses/afl-3.0.php  Academic Free License (AFL 3.0)
*  International Registered Trademark & Property of PrestaShop SA
*}

<div class="row">
    <div class="col-md-12">
        <p class="subtitle">{l s='Please fill in the customs information of your product' mod='colissimo'}</p>
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-control-label">{l s='Hs code' mod='colissimo'}</label>
                    <input name="colissimo_hs_code"
                           type="text"
                           class="form-control"
                           value="{$product_details->hs_code|escape:'html':'UTF-8'}"/>
                </div>
                <div class="form-group">
                    <label class="form-control-label">{l s='Country origin' mod='colissimo'}</label>
                    <select class="form-control" name="colissimo_country_origin">
                        <option value="0">{l s='-- Please select a country --' mod='colissimo'}</option>
                        {foreach $countries as $country}
                            <option value="{$country['id_country']|intval}"
                                    {if $product_details->id_country_origin == $country['id_country']}selected{/if}>
                                {$country['name']|escape:'html':'UTF-8'}
                            </option>
                        {/foreach}
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-control-label">{l s='Short description' mod='colissimo'}</label>
                    <input name="colissimo_short_desc"
                           class="form-control"
                           maxLenght="64"
                           value="{$product_details->short_desc|escape:'html':'UTF-8'}"/>
                </div>
                <input name="colissimo_update_product" type="hidden" value="1"/>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-control-label">
                        {l s='Is it a hazardous product?' mod='colissimo'}
                    </label>
                    <div class="input-group ps-disabling-switch colissimo-is-dangerous">
                        <span class="ps-switch" id="colissimo_is_dangerous_switch">
                            <input type="radio"
                                   class="ps-switch"
                                   name="colissimo_is_dangerous"
                                   id="colissimo_is_dangerous_0"
                                   value="0"
                                   data-matching-value="0"
                                   {if !$product_details->is_dangerous}checked{/if}>

                            <input type="radio"
                                   class="ps-switch"
                                   name="colissimo_is_dangerous"
                                   id="colissimo_is_dangerous_1"
                                   value="1"
                                   data-matching-value="0"
                                   {if $product_details->is_dangerous}checked{/if}>
                            <span class="slide-button"></span>
                        </span>
                    </div>
                </div>
                <div class="form-group"
                     id="colissimo_dangerous_category_block"
                     {if !$product_details->is_dangerous}style="display:none"{/if}>
                    <label class="form-control-label">{l s='Hazardous product, product type, classification' mod='colissimo'}</label>
                    <select name="colissimo_dangerous_category" class="form-control fixed-width-xl">
                        {foreach $dangerous_categories as $category}
                            <option value="{$category|escape:'htmlall':'UTF-8'}"
                                    {if $product_details->dangerous_category == $category}selected{/if}>
                                {$category|escape:'htmlall':'UTF-8'}
                            </option>
                        {/foreach}
                    </select>
                </div>
            </div>
        </div>
    </div>
</div>

{**


 * Copyright  PrestaShop SA and Contributors


 * PrestaShop is an International Registered Trademark & Property of PrestaShop SA


 *


 * NOTICE OF LICENSE


 *


 * This source file is subject to the Academic Free License 3.0 (AFL-3.0)


 * that is bundled with this package in the file LICENSE.md.


 * It is also available through the world-wide-web at this URL:


 * https://opensource.org/licenses/AFL-3.0


 * If you did not receive a copy of the license and are unable to


 * obtain it through the world-wide-web, please send an email


 * to license@prestashop.com so we can send you a copy immediately.


 *


 * DISCLAIMER


 *


 * Do not edit or add to this file if you wish to upgrade PrestaShop to newer


 * versions in the future. If you wish to customize PrestaShop for your


 * needs please refer to https://devdocs.prestashop.com/ for more information.


 *


 * @author    PrestaShop SA and Contributors <contact@prestashop.com>


 * @copyright PrestaShop SA and Contributors


 * @license   https://opensource.org/licenses/AFL-3.0 Academic Free License 3.0 (AFL-3.0)


 *}


{if $product.show_price}


  <div class="product-prices js-product-prices">


    {block name='product_discount'}


      {if $product.has_discount}


        <div class="product-discount">


          {hook h='displayProductPriceBlock' product=$product type="old_price"}


          <span class="regular-price">{$product.regular_price}</span>


        </div>


      {/if}


    {/block}





    {block name='product_price'}


      <div


        class="product-price h5 {if $product.has_discount}has-discount{/if}">





        <div class="current-price">


          <span class='current-price-value' content="{$product.rounded_display_price}">


            {capture name='custom_price'}{hook h='displayProductPriceBlock' product=$product type='custom_price' hook_origin='product_sheet'}{/capture}


            {if '' !== $smarty.capture.custom_price}


              {$smarty.capture.custom_price nofilter}


            {else}


              {$product.price}


            {/if}


          </span>

          
          <span class="price-tax-label">
            {if $priceDisplay == 0}TTC{else}HT{/if}
          </span>
        





          {if $product.has_discount}


            {if $product.discount_type === 'percentage'}


              <span class="discount discount-percentage">{l s='-%percentage%' d='Shop.Theme.Catalog' sprintf=['%percentage%' => $product.discount_percentage_absolute]}</span>


            {else}


              <span class="discount discount-amount">


                  {l s='-%amount%' d='Shop.Theme.Catalog' sprintf=['%amount%' => $product.discount_to_display]}


              </span>


            {/if}


          {/if}


        </div>





        {block name='product_unit_price'}


          {if $displayUnitPrice}


            <p class="product-unit-price sub">{$product.unit_price_full}</p>


          {/if}


        {/block}


      </div>


    {/block}





    {block name='product_without_taxes'}


      {if $priceDisplay == 2}


        <p class="product-without-taxes">{l s='%price% tax excl.' d='Shop.Theme.Catalog' sprintf=['%price%' => $product.price_tax_exc]}</p>


      {/if}


    {/block}





    {block name='product_pack_price'}


      {if $displayPackPrice}


        <p class="product-pack-price"><span>{l s='Instead of %price%' d='Shop.Theme.Catalog' sprintf=['%price%' => $noPackPrice]}</span></p>


      {/if}


    {/block}





    {block name='product_ecotax'}


    


      {if $product.ecotax.amount > 0}


        {if $language.iso_code == 'fr'}


        <p class="price-ecotax">Dont {$product.ecotax.value}


            <a class="ecotax-link" data-toggle="modal" data-target="#ecotax-modal"> d'éco-part</a>


          {if $product.has_discount}


            {l s='(not impacted by the discount)' d='Shop.Theme.Catalog'}


          {/if}


        </p>


        {else}


        <p class="price-ecotax">{l s='Including %amount%' d='Shop.Theme.Catalog' sprintf=['%amount%' => $product.ecotax.value]}


            <a class="ecotax-link" data-toggle="modal" data-target="#ecotax-modal">{l s=' for ecotax' d='Shop.Theme.Catalog'}</a>


          {if $product.has_discount}


            {l s='(not impacted by the discount)' d='Shop.Theme.Catalog'}


          {/if}


        </p>


        {/if}


          <div id="ecotax-modal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">


              <div class="modal-dialog" role="document">


                  <div class="modal-content">


                      <div class="modal-header">


                          <button type="button" class="close" data-dismiss="modal" aria-label="Close">


                              <span aria-hidden="true">×</span>


                          </button>


                          {if $language.iso_code == 'fr'}


                            <h4 class="modal-title h2 text-sm-center" id="myModalLabel">Éco-participation</h4>


                          {else}


                          <h4 class="modal-title h2 text-sm-center" id="myModalLabel">{l s='Eco-Contribution' d='Shop.Theme.Catalog'}</h4>


                          {/if}


                      </div>


                      <div class="modal-body">


                          <div class="row">


                              <div class="col-md-12">


                                  <div class="cart-content">


                                    {if $language.iso_code == 'fr'}


                                      <p class="">L’éco-participation pour les meubles est entièrement reversée à Eco-mobilier et consacrée au développement d’une filière de collecte, de recyclage et de réutilisation des meubles usagés.<strong> Chacun contribue ainsi à la protection de l’environnement et au développement de l’économie solidaire.</strong></p>


                                      <p></p><a  href="{l s='https://www.eco-mobilier.fr/' d='Shop.Theme.Catalog'}" class="eco-pop-up-link">En savoir plus sur l'éco-organisme ESR.</a></p>


                                      <p class="">Les produits électriques et électroniques et les ampoules sont soumis à une éco-participation. Son montant est entièrement reversé à l’éco-organisme ESR et sert à financer le recyclage des déchets d’équipements électriques et électroniques (DEEE). <strong>Grâce à cette éco-participation, chacun contribue à l’amélioration de la collecte, à la dépollution et au recyclage des anciens produits.</strong></p>


                                      <a href="{l s='https://www.ecosystem.eco/en/article/missions' d='Shop.Theme.Catalog'}" class="eco-pop-up-link">En savoir plus sur l'éco-organisme ESR.</a>


                                      <p></p>


                                    {else}


                                      <p class="">{l s='The eco-contribution for furniture is entirely donated to Eco-mobilier and is dedicated to the development of a collection, recycling and reuse channel for used furniture.' d='Shop.Theme.Catalog'} <strong>{l s='In this way, everyone contributes to the protection of the environment and the development of the solidarity economy.' d='Shop.Theme.Catalog'}</strong></p>


                                      <p></p><a  href="{l s='https://www.eco-mobilier.fr/' d='Shop.Theme.Catalog'}" class="eco-pop-up-link">{l s='Learn more about the Eco-mobilier eco-organization.' d='Shop.Theme.Catalog'}</a></p>


                                      <p class="">{l s='Electrical and electronic products and light bulbs are subject to eco-participation. The amount is entirely paid to the ESR eco-organization and is used to finance the recycling of waste electrical and electronic equipment (WEEE).' d='Shop.Theme.Catalog'} <strong>{l s='Thanks to this eco-participation, everyone contributes to improving the collection, depollution and recycling of old products.' d='Shop.Theme.Catalog'}</strong></p>


                                      <a href="{l s='https://www.ecosystem.eco/en/article/missions' d='Shop.Theme.Catalog'}" class="eco-pop-up-link">{l s='Find out more about the ESR eco-organization.' d='Shop.Theme.Catalog'}</a>


                                      <p></p>


                                    {/if}


                                      <div class="cart-content-btn">


                                          <button type="button" class="btn btn-secondary eco-pop-up-btn" data-dismiss="modal">{if $language.iso_code == 'fr'}Retourner au produit{else}{l s='Back to the product' d='Shop.Theme.Catalog'}{/if}</button>


                                      </div>


                                  </div>


                              </div>


                          </div>


                      </div>


                  </div>


              </div>


          </div>


      {/if}


    {/block}





    

    <div class="alma-price-container">
    {hook h='displayProductPriceBlock' product=$product type="after_price"}
    </div>


    


  </div>


  


{/if}



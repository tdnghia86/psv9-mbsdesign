{**

 *

 * NOTICE OF LICENSE

 *

 * This source file is subject to the Academic Free License 3.0 (AFL-3.0)

 * that is bundled with this package in the file LICENSE.txt.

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

 * needs please refer to http://www.prestashop.com for more information.

 *

 * @author    PrestaShop SA <contact@prestashop.com>

 * @copyright PrestaShop SA

 * @license   https://opensource.org/licenses/AFL-3.0 Academic Free License 3.0 (AFL-3.0)

 * International Registered Trademark & Property of PrestaShop SA

 *}

{block name='brand_miniature_item'}

  <li class="brand">

    <div class="brand-img col-xl-3 col-lg-3 col-xs-12">

    <a href="{$brand.url}">

        <picture>

          {if !empty($brand.image.bySize.manu_default.sources.avif)}<source srcset="{$brand.image.bySize.manu_default.sources.avif}" type="image/avif">{/if}

          {if !empty($brand.image.bySize.manu_default.sources.webp)}<source srcset="{$brand.image.bySize.manu_default.sources.webp}" type="image/webp">{/if}

          <img

            src="{$brand.image.bySize.manu_default.url}"

            alt="{if !empty($brand.image.legend)}{$brand.image.legend}{else}{$brand.name}{/if}"

            class="img-fluid"

            loading="lazy"

          >

        </picture>

      </a>

    

    </div>

    <div class="brand-infos col-xl-4 col-lg-4 col-xs-12">

      <p><a href="{$brand.url}">{$brand.name}</a></p>

      {$brand.text nofilter}

    </div>

    <div class="brand-products">

      <a href="{$brand.url}">

        {if $brand.nb_products > 1}

          {l s='%number% products' d='Shop.Theme.Catalog' sprintf=['%number%' => $brand.nb_products]}

        {elseif $brand.nb_products == 1}

          {l s='%number% product' d='Shop.Theme.Catalog' sprintf=['%number%' => $brand.nb_products]}

        {else}

          {l s='No products' d='Shop.Theme.Catalog'}

        {/if}

      </a>

      <a href="{$brand.url}" class="btn btn-outline float-md-right text-xs-center">{l s='View products' d='Shop.Theme.Actions'}</a>

    </div>

  </li>

{/block}


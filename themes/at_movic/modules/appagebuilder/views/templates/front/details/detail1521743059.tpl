{* 
* @Module Name: AP Page Builder
* @Website: apollotheme.com - prestashop template provider
* @author Apollotheme <apollotheme@gmail.com>
* @copyright Apollotheme
* @description: ApPageBuilder is module help you can build content for your shop
*}

<section id="main" class="product-detail product-image-thumbs-bottom product-image-thumbs product-thumbs-left"><div class="row product-container"><div class="col-form_id-form_9367402777406408 col-md-6 col-lg-6 col-xl-6">

{block name='page_content_container'}
  <section class="page-content" id="content" data-templateview="left" data-numberimage="5" data-numberimage1200="4" data-numberimage992="4" data-numberimage768="4" data-numberimage576="4" data-numberimage480="3" data-numberimage360="3" data-templatemodal="0" data-templatezoomtype="in" data-zoomposition="right" data-zoomwindowwidth="400" data-zoomwindowheight="400">
    {block name='page_content'}
      <div class="images-container">
        {block name='product_cover_thumbnails'}
        {if $isMobile && $dmobile_swipe}
          <div class="list-images-mobile">
            {foreach from=$product.images item=image}
              <div>
                <img
                  class="thumb js-thumb {if $image.id_image == $product.default_image.id_image} selected {/if}"
                  data-image-medium-src="{$image.bySize.medium_default.url}"
                  data-image-large-src="{$image.bySize.large_default.url}"
                  src="{$image.bySize.large_default.url}"
                  {if !empty($product.default_image.legend)}
	            alt="{$product.default_image.legend}"
	            title="{$product.default_image.legend}"
	          {else}
	            alt="{$product.name}"
	          {/if}
                  title="{$image.legend}"
                >
              </div>
            {/foreach}
          </div>
        {else}
          {block name='product_cover'}
            <div class="product-cover">
              {block name='product_flags'}
                <ul class="product-flags">
                  {foreach from=$product.flags item=flag}
                    <li class="product-flag {$flag.type}">{$flag.label}</li>
                  {/foreach}
                </ul>
              {/block}
              {if $product.default_image}
                <img id="zoom_product" data-type-zoom="" class="js-qv-product-cover img-fluid" src="{$product.default_image.bySize.large_default.url}" alt="{$product.default_image.legend}" title="{$product.default_image.legend}">
                <div class="layer hidden-sm-down" data-toggle="modal" data-target="#product-modal">
                  <i class="material-icons zoom-in">&#xE8FF;</i>
                </div>
              {else}
                <img id="zoom_product" data-type-zoom="" class="js-qv-product-cover img-fluid" src="{$urls.no_picture_image.bySize.large_default.url}" alt="{$product.name}" title="{$product.name}">
              {/if}
            </div>
          {/block}

          {block name='product_images'}
            <div id="thumb-gallery" class="product-thumb-images">
              {if $product.default_image}
                {foreach from=$product.images item=image}
                  <div class="thumb-container {if $image.id_image == $product.default_image.id_image} active {/if}">
                    <a href="javascript:void(0)" data-image="{$image.bySize.large_default.url}" data-zoom-image="{$image.bySize.large_default.url}"> 
                      <img
                        class="thumb js-thumb {if $image.id_image == $product.default_image.id_image} selected {/if}"
                        data-image-medium-src="{$image.bySize.medium_default.url}"
                        data-image-large-src="{$image.bySize.large_default.url}"
                        src="{$image.bySize.home_default.url}"
                        {if !empty($product.default_image.legend)}
		            alt="{$product.default_image.legend}"
		            title="{$product.default_image.legend}"
		          {else}
		            alt="{$product.name}"
		          {/if}
                        title="{$image.legend}"
                      >
                    </a>
                  </div>
                {/foreach}
              {else}
                <div class="thumb-container">
                  <a href="javascript:void(0)" data-image="{$urls.no_picture_image.bySize.large_default.url}" data-zoom-image="{$urls.no_picture_image.bySize.large_default.url}"> 
                    <img 
                      class="thumb js-thumb img-fluid" 
                      data-image-medium-src="{$urls.no_picture_image.bySize.medium_default.url}"
                      data-image-large-src="{$urls.no_picture_image.bySize.large_default.url}"
                      src="{$urls.no_picture_image.bySize.home_default.url}"
                      alt="{$product.name}"
                      title="{$product.name}"
                    >
                  </a>
                </div>
              {/if}
            </div>
            
            {if $product.images|@count > 1}
              <div class="arrows-product-fake slick-arrows">
                <button class="slick-prev slick-arrow" aria-label="Previous" type="button" >{l s='Previous' d='Shop.Theme.Catalog'}</button>
                <button class="slick-next slick-arrow" aria-label="Next" type="button">{l s='Next' d='Shop.Theme.Catalog'}</button>
              </div>
            {/if}
          {/block}
        {/if}
        {/block}
        {hook h='displayAfterProductThumbs'}
      </div>
    {/block}
  </section>
{/block}

{block name='product_images_modal'}
  {include file='catalog/_partials/product-images-modal.tpl'}
{/block}
                            </div><div class="col-form_id-form_15874367062488778 col-md-6 col-lg-6 col-xl-6">
{block name='page_header_container'}
	{block name='page_header'}
		{$categories=Product::getProductCategoriesFull($product.id)}
		{$collections=Category::getChildren(87, Context::getContext()->language->id)}
		<div class="product-title-container">
			
			<h2 class="product-details-brand"> <a href="{Context::getContext()->link->getManufacturerLink($product.id_manufacturer)}">{Manufacturer::getnamebyid($product.id_manufacturer)}</a>
			{foreach from=$categories item=category}
				{foreach from=$collections item=collection}
				{if $category.id_category == $collection.id_category}
					- <a class="collection" href="{Context::getContext()->link->getCategoryLink($category.id_category)}">{l s='Collection' d='Shop.Theme.Catalog'} {$category.name}</a>
				{/if}
				{/foreach}
			{/foreach}
			</h2>
                        <h1 class="h1 product-detail-name" itemprop="name">{block name='page_title'}{$product.name}{/block}</h1>
		</div>
	{/block}
{/block}
{block name='product_prices'}
	{include file='catalog/_partials/product-prices.tpl'}
{/block}

{hook h='displayLeoProductReviewExtra' product=$product}{if $product.grouped_features}


        <div>


            {foreach from=$product.grouped_features item=feature}


                {if $feature.id_feature == 34}


                    <div class="features-highlight eco">


                        {if $feature.value == 'Fabriqué en France' || $feature.value == 'Made in France'}


                            <img src="/themes/at_movic/assets/img/createdfr.png" alt="{$feature.name}"/>


                        {else}


                            <img src="/themes/at_movic/assets/img/created.png" alt="{$feature.name}"/>


                        {/if}


                        <p class="value">{$feature.value|escape:'htmlall'|nl2br nofilter}</p>


                    </div>


                {/if}


                {if $feature.id_feature == 35}


                  <div class="features-highlight rse">


                      <img src="/themes/at_movic/assets/img/rse.png" alt="{$feature.name}"/>


                      <p class="value">{$feature.value|escape:'htmlall'|nl2br nofilter}</p>


                  </div>


                {/if}


  		{if $feature.id_feature == 60}


                  <div class="features-highlight warrant">


                      <img src="/themes/at_movic/assets/img/warrant.png" alt="{$feature.name}"/>


                      <p class="value">{$feature.value|escape:'htmlall'|nl2br nofilter}</p>


                  </div>


                {/if}





            {/foreach}


        </div>


  {/if}
{block name='product_description_short'}
  <div id="product-description-short-{$product.id}" class="description-short">{$product.description_short nofilter}</div>
{/block}
{if $product.is_customizable && count($product.customizations.fields)}
	{block name='product_customization'}
	 	{include file="catalog/_partials/product-customization.tpl" customizations=$product.customizations}
	{/block}
{/if}<div class="leo-more-cdown" data-idproduct="{$product.id_product}"></div>
<div class="product-actions">
  {block name='product_buy'}
    <form action="{$urls.pages.cart}" method="post" id="add-to-cart-or-refresh">
      <input type="hidden" name="token" value="{$static_token}">
      <input type="hidden" name="id_product" value="{$product.id}" id="product_page_product_id">
      <input type="hidden" name="id_customization" value="{$product.id_customization}" id="product_customization_id">

      {block name='product_variants'}
        {include file='catalog/_partials/product-variants.tpl'}
      {/block}

      {block name='product_pack'}
        {if $packItems}
          <section class="product-pack">
            <h3 class="h4">{l s='This pack contains' d='Shop.Theme.Catalog'}</h3>
            {foreach from=$packItems item="product_pack"}
              {block name='product_miniature'}
                {include file='catalog/_partials/miniatures/pack-product.tpl' product=$product_pack showPackProductsPrice=$product.show_price}
              {/block}
            {/foreach}
        </section>
        {/if}
      {/block}

      {block name='product_discounts'}
        {include file='catalog/_partials/product-discounts.tpl'}
      {/block}

      {block name='product_add_to_cart'}
        {include file='catalog/_partials/product-add-to-cart.tpl'}
      {/block}

      {block name='product_refresh'}
        <input class="product-refresh ps-hidden-by-js" name="refresh" type="submit" value="{l s='Refresh' d='Shop.Theme.Actions'}">
      {/block}
    </form>
  {/block}
</div><div class="tax-shipping-delivery-label">
            {if $product.additional_delivery_times == 1}
        {if $product.delivery_information}
          <span class="delivery-information product-available">
              <i class="material-icons rtl-no-flip product-available"></i>
              {$product.delivery_information}
          </span>
        {/if}
      {elseif $product.additional_delivery_times == 2}
        {if $product.quantity > 0}
          <span class="delivery-information" class="product-last-items">
{if $product.availability == 'available'}
<i class="material-icons rtl-no-flip product-available"></i>
            {else}
              <i class="material-icons product-last-items"></i>
{/if}
              {$product.delivery_in_stock}
          </span>
        
        {elseif $product.quantity <= 0 && $product.add_to_cart_url}
          <span class="delivery-information" class="product-unavailable">
	    {if $product.availability == 'available'}
                <i class="material-icons rtl-no-flip product-available"></i>
            {else}
              <i class="material-icons product-unavailable"></i>
	    {/if}
              {$product.delivery_out_stock}
          </span>
        {/if}
      {/if}
    </div>
{block name='product_additional_info'}
	{include file='catalog/_partials/product-additional-info.tpl'}
{/block}
{include file="sub/product_info/accordions.tpl"}
                            </div><div class="col-form_id-form_4666379129988496 col-md-12 col-lg-12 col-xl-12">
{block name='hook_display_reassurance'}
  {hook h='displayReassurance'}
{/block}
{include file="sub/product_info/tab.tpl"}

{block name='product_accessories'}

  {if $accessories}

    <section class="product-accessories clearfix">

      <h3 class="h5 products-section-title">{l s='You might also like' d='Shop.Theme.Catalog'}</h3>

      <div class="products">

        <div class="owl-row {if isset($productClassWidget)} {$productClassWidget}{/if}">

          <div id="category-products2">

            {foreach from=$accessories item="product_accessory"}

              <div class="item{if $smarty.foreach.mypLoop.index == 0} first{/if}">

                {block name='product_miniature'}

                  {if isset($productProfileDefault) && $productProfileDefault}

                      

                      {hook h='displayLeoProfileProduct' product=$product_accessory profile=$productProfileDefault}

                  {else}

                      {include file='catalog/_partials/miniatures/product.tpl' product=$product_accessory}

                  {/if}

                {/block}

              </div>

            {/foreach}

          </div>

        </div>

      </div>

    </section>

  {/if}

{/block}



<script type="text/javascript">



  products_list_functions.push(

    function(){

      $('#category-products2').owlCarousel({

        {if isset($IS_RTL) && $IS_RTL}

          direction:'rtl',

        {else}

          direction:'ltr',

        {/if}

        items : 4,

        itemsCustom : false,

        itemsDesktop : [1200, 4],

        itemsDesktopSmall : [992, 3],

        itemsTablet : [768, 2],

        itemsTabletSmall : false,

        itemsMobile : [480, 2],

        singleItem : false,         // true : show only 1 item

        itemsScaleUp : false,

        slideSpeed : 200,  //  change speed when drag and drop a item

        paginationSpeed :800, // change speed when go next page



        autoPlay : true,   // time to show each item

        stopOnHover : true,

        navigation : true,

        navigationText : ["&lsaquo;", "&rsaquo;"],



        scrollPerPage :true,

        responsive :true,

        

        pagination : false,

        paginationNumbers : false,

        

        addClassActive : true,

        

        mouseDrag : true,

        touchDrag : true,



      });

    }

  ); 

  

</script>
{block name='product_footer'}
	{hook h='displayFooterProduct' product=$product category=$category}
{/block}<div class="contact">
   <div class="border">
   <div class="logo">

<p>  <i class="fas fa-phone-alt"></i> Nous distribuons tous les articles de cette marque. Si vous ne trouvez pas l'article souhaité ou désirez une offre individuelle, adressez-nous votre <a href="{$urls.pages.contact}">demande par courriel</a> ou par téléphone au <a href="tel:+33755548721">+33(0)7 55 54 87 21</a></p>
</div>
</div>
                            </div></div>
{block name='page_footer_container'}
	  <footer class="page-footer">
	    {block name='page_footer'}
	    	<!-- Footer content -->
	    {/block}
	  </footer>
	{/block}
</section>


{* 
* @Module Name: AP Page Builder
* @Website: apollotheme.com - prestashop template provider
* @author Apollotheme <apollotheme@gmail.com>
* @copyright Apollotheme
* @description: ApPageBuilder is module help you can build content for your shop
*}
{block name='product_accessories'}
  {if $accessories}
    {if !isset($productClassWidget)}
      {assign var="productClassWidget" value={hook h="pagebuilderConfig" configName="productClass"}}
    {/if}
    <section class="product-accessories clearfix">
      <h3 class="h5 products-section-title">{l s='You might also like' d='Shop.Theme.Catalog'}</h3>
      <div class="products">
        <div class="row owl-row {$productClassWidget}">
          <div id="accessories-products" class="owl-carousel owl-theme owl-loading">
            {foreach from=$accessories item="product_accessory" name=product_accessory}
              <div class="item{if $smarty.foreach.product_accessory.index == 0} first{/if}">
                {block name='product_miniature'}
                  {if isset($productProfileDefault) && $productProfileDefault}
                      {* exits THEME_NAME/profiles/profile_name.tpl -> load template*}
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
  <script type="text/javascript">

    products_list_functions.push(
      function(){
        if($('#accessories-products').parents('.tab-pane').length)
        {   
            if(!$('#accessories-products').parents('.tab-pane').hasClass('active'))
            {
                var width_owl_active_tab = $('#accessories-products').parents('.tab-pane').siblings('.active').find('.owl-carousel').width();    
                $('#accessories-products').width(width_owl_active_tab);
            }
        }
        $('#accessories-products').owlCarousel({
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
          itemsMobile : [480, 1],
          singleItem : false,         // true : show only 1 item
          itemsScaleUp : false,
          slideSpeed : 200,  //  change speed when drag and drop a item
          paginationSpeed :800, // change speed when go next page

          autoPlay : false,   // time to show each item
          stopOnHover : false,
          navigation : true,
          navigationText : ["&lsaquo;", "&rsaquo;"],

          scrollPerPage :true,
          responsive :true,
          
          pagination : false,
          paginationNumbers : false,
          
          addClassActive : true,
          
          mouseDrag : true,
          touchDrag : true,

          addClassActive :    true,
          afterInit: OwlLoaded,
          afterAction : SetOwlCarouselFirstLast,

        });
      }
    ); 
    function OwlLoaded(el){
      el.removeClass('owl-loading').addClass('owl-loaded').parents('.owl-row').addClass('hide-loading');
      if ($(el).parents('.tab-pane').length && !$(el).parents('.tab-pane').hasClass('active'))
          el.width('100%');
    };
  </script>
{/block}
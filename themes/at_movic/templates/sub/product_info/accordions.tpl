{* 

* @Module Name: AP Page Builder

* @Website: apollotheme.com - prestashop template provider

* @author Apollotheme <apollotheme@gmail.com>

* @copyright Apollotheme

* @description: ApPageBuilder is module help you can build content for your shop

*}

{block name='product_accordion'}

<div>

<div class="products-accordion" id="accordion1" role="tablist" aria-multiselectable="true">

<div class="card" id="description1">

<div class="card-header" role="tab" id="headingdescription">

<h5 class="h5">

<a data-toggle="collapse" data-parent="#accordion1" href="#collapsedescription1" aria-expanded="false" aria-controls="collapsedescription" class="collapsed">

<img src="/themes/at_movic/assets/img/tab-delivery.svg" class="icon" />

<span>{if $language.iso_code == 'fr'}Livraison{else}{l s='Delivery' d='Shop.Theme.Catalog'}{/if}</span>

</a>

</h5>

</div>

<div id="collapsedescription1" class="collapse" role="tabpanel" aria-labelledby="headingdescription" aria-expanded="false" style="">

<div class="card-block">            

<div class="product-description">

 {hook h='mbsproductcarrier' product=$product}            

</div>

</div>

</div>

</div>

<div class="card" id="product-detail">

<div class="card-header" role="tab" id="headingdetails">

<h5 class="h5">

<a class="collapsed" data-toggle="collapse" data-parent="#accordion" href="#collapsehelp" aria-expanded="false" aria-controls="collapsedetails">

<img src="/themes/at_movic/assets/img/tab-help.svg" class="icon" /> 

<span>{if $language.iso_code == 'fr'}Besoin d'un conseil ?{else}{l s='Need some help?' d='Shop.Theme.Catalog'}{/if}</span>

</a>

</h5>

</div>

<div id="collapsehelp" class="collapse" role="tabpanel" aria-labelledby="headingdetails" aria-expanded="true" style="">

<div class="card-block">

<div>

<div id="product-help">              

<h4><i class="side-icon fa fa-envelope"></i> {l s='Email' d='Shop.Theme.Catalog'}</h4><p><a href="mailto:contact@mbsdesign.fr">contact@mbsdesign.fr</a></p>

<h4><i class="fa fa-comments"></i> {l s='Chat' d='Shop.Theme.Catalog'}</h4><p>{if $language.iso_code == 'fr'}Icône en bas de l'écran{else}{l s='Icon on the bottom from the screen' d='Shop.Theme.Catalog'}{/if}</p><h4><i class="fa fa-phone

  "></i> {if $language.iso_code == 'fr'}Téléphone{else}{l s='Phone' d='Shop.Theme.Catalog'}{/if}</h4><p><a href="tel:+33755548721">+33 (0)7 55 54 87 21</a></p></div>

</div> </div>

</div>

</div><div class="card" id="product-detail">

<div class="card-header" role="tab" id="headingdetails">

<h5 class="h5">

<p><a class="collapsed link accordion-product-link" href="#product-details" >

<img src="/themes/at_movic/assets/img/tab-details.svg" class="icon" />

<span>{if $language.iso_code == 'fr'}Caractéristiques techniques{else}{l s='Product details' d='Shop.Theme.Catalog'}{/if}</span>

</a></p>

</h5>

</div></div><div class="card" id="product-detail">

<div class="card-header" role="tab" id="headingdetails">

<h5 class="h5">

<p><a class="collapsed link accordion-product-link" href="#reviews" >

<img src="/themes/at_movic/assets/img/tab-reviews.svg" class="icon" /> 

<span>{if $language.iso_code == 'fr'}Avis clients{else}{l s='Reviews' d='Shop.Theme.Catalog'}{/if}</span>
<span class="stamped-product-reviews-badge stamped-main-badge" data-id="{$product.id}" data-widget-language ="{Context::getContext()->language->iso_code}"></span>

</a></p>

</h5>

</div></div></div>

</div>

{/block}
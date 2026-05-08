{if isset($product.manufacturer_name)}

<a class="brand_name" href="{$link->getManufacturerLink($product.id_manufacturer)}" title="{$product.manufacturer_name|escape:'htmlall':'UTF-8'}" target="_blank">

{$product.manufacturer_name|escape:'htmlall':'UTF-8'}

</a>

{/if}
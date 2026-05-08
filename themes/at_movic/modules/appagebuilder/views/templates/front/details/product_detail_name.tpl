{* 
* @Module Name: AP Page Builder
* @Website: apollotheme.com - prestashop template provider
* @author Apollotheme <apollotheme@gmail.com>
* @copyright Apollotheme
* @description: ApPageBuilder is module help you can build content for your shop
*}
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
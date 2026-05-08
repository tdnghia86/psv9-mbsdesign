{* 
* @Module Name: Leo Blog
* @Website: leotheme.com.com - prestashop template provider
* @author Leotheme <leotheme@gmail.com>
* @copyright  Leotheme
* @description: Content Management
*}

{extends file=$layout}

{block name='content'}
	<section id="main">
		{if isset($category) && $category->id_leoblogcat && $category->active}
		{if isset($no_follow) AND $no_follow}
			{assign var='no_follow_text' value='rel="nofollow"'}
		{else}
			{assign var='no_follow_text' value=''}
		{/if}
		<div id="blog-category" class="blogs-container">


				{if $childrens && $config->get('listing_show_subcategories',1)}
						
						{if $category->show_title}
							<h1 class="section-title">{$category->title|escape:'html':'UTF-8'}</h1>
						{/if}
				{else}
			
					{if $parent_category || (isset($sibling_categories) && count($sibling_categories) > 0)}
						{if $parent_category}
						<h1 class="section-title">{$parent_category.title|escape:'html':'UTF-8'}</h1>
						{/if}
					{/if}
				{/if}
				

				<div class="blog__top">
				<button id="btnFilters">
                	<svg fill="currentColor" width="30px" height="30px" viewBox="0 0 0.9 0.9" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M0.825 0.637v0.075H0.075v-0.075zm0 -0.225v0.075H0.075v-0.075zm0 -0.225v0.075H0.075V0.188z"/></svg>
              	</button>
				<div class="blog__menu">
					{hook h='displayApSC' sc_key=sc2634723657}
				</div>
			</div>
			<div class="inner">
				{*{if $config->get('listing_show_categoryinfo',1)}
					<div class="panel panel-default">
						<div class="panel-body">
							{if $category->image}
								<div class="row">
									<div class="category-image col-xs-12 col-sm-12 col-lg-4 col-md-6 text-center">
										<img loading="lazy" {if isset($aplazyload) && $aplazyload}data-src{else}src{/if}="{$category->image|escape:'html':'UTF-8'}" class="img-fluid{if isset($aplazyload) && $aplazyload} lazy{/if}" alt="" />
									</div>
									<div class="col-xs-12 col-sm-12 col-lg-8 col-md-6 category-info caption">
										{$category->content_text|cleanHtml nofilter}
									</div>	
								</div>	
							{else}
								<div class="category-info caption">
									{$category->content_text|cleanHtml nofilter}
								</div>
							{/if}					 
						</div>
					</div> 
				{/if}*}


				

				{if $childrens && $config->get('listing_show_subcategories',1)}
					<div class="childrens" data-parent-src="{$parent_category.category_link|escape:'html':'UTF-8'}">
						
						

							

							<div class="blog__categories">
								<div class="blog__category--item active"><h4><a href="#">{l s='All' d='Shop.Theme.Global'}</a></h4></div>
								
								{foreach $childrens item=children name=children}
									<div class="blog__category--item">
										{if isset($children.thumb)}
										<img src="{$children.thumb|escape:'html':'UTF-8'}" class="img-fluid"/>
										{/if}
										<h4><a href="{$children.category_link|escape:'html':'UTF-8'}" title="{$children.title|escape:'html':'UTF-8'}">{$children.title|escape:'html':'UTF-8'}</a></h4>
										<div class="child-desc">{$children.content_text|cleanHtml nofilter}</div>{* HTML form , no escape necessary *}
									</div>
								{/foreach}
							</div>
					</div>
				{else}
					
			
					{if $parent_category || (isset($sibling_categories) && count($sibling_categories) > 0)}
					<div class="childrens" data-parent-src="{$parent_category.category_link|escape:'html':'UTF-8'}">
						
						
						<div class="blog__categories">
							{if $parent_category}
								<div class="blog__category--item">
									<h4><a href="{$parent_category.category_link|escape:'html':'UTF-8'}" title="{$parent_category.title|escape:'html':'UTF-8'}">
										{l s='All' d='Shop.Theme.Global'}
									</a></h4>
								</div>
							{/if}
							
							
							{if isset($sibling_categories) && count($sibling_categories) > 0}
										{foreach $sibling_categories item=sibling}
											<div class="blog__category--item {if $sibling.category_link == '#'}active{/if}">
												<h4><a href="{$sibling.category_link|escape:'html':'UTF-8'}" title="{$sibling.title|escape:'html':'UTF-8'}">
													{$sibling.title|escape:'html':'UTF-8'}
												</a></h4>
											</div>
										{/foreach}
							{/if}
						</div>
						</div>
					{/if}
				{/if}

				<div class="clearfix"></div>


				

			 
				{if count($leading_blogs)+count($secondary_blogs)}
					<h3 class="section-title">{l s='Recent blog posts' mod='leoblog'}</h3>
					{if count($leading_blogs)}
					<div class="leading-blog">  
						{foreach from=$leading_blogs item=blog name=leading_blog}
						 
							{if ($smarty.foreach.leading_blog.iteration%$listing_leading_column==1)&&$listing_leading_column>1}
								<div class="row">
							{/if}
							<div class="{if $listing_leading_column<=1}no{/if}col-lg-{floor(12/$listing_leading_column|escape:'html':'UTF-8')}">
								{include file="$_listing_blog"}
							</div>	
							{if ($smarty.foreach.leading_blog.iteration%$listing_leading_column==0||$smarty.foreach.leading_blog.last)&&$listing_leading_column>1}
								</div>
							{/if}
						
						{/foreach}
					</div>
					{/if}


					{if count($secondary_blogs)}
					<div class="secondary-blog">

						{foreach from=$secondary_blogs item=blog name=secondary_blog}
							{if ($smarty.foreach.secondary_blog.iteration%$listing_secondary_column==1)&&$listing_secondary_column>1}
							  <div class="row">
							{/if}

							<div class="{if $listing_secondary_column<=1}no{/if}col-lg-{floor(12/$listing_secondary_column|escape:'html':'UTF-8')}">
								{include file="$_listing_blog"}
							</div>	
							{if ($smarty.foreach.secondary_blog.iteration%$listing_secondary_column==0||$smarty.foreach.secondary_blog.last)&&$listing_secondary_column>1}
							</div>
							{/if}
						{/foreach}
					</div>
					{/if}
				
					<div class="top-pagination-content clearfix bottom-line">
						{include file="$_pagination"}
					</div>
				{elseif empty($childrens)}
					<div class="alert alert-warning">{l s='Sorry, We are updating data, please come back later!!!!' mod='leoblog'}</div>
				{/if}  
				  
			</div>
		</div>
		{else}
		<div class="alert alert-warning">{l s='Sorry, We are updating data, please come back later!!!!' mod='leoblog'}</div>
		{/if}
	</section>
{/block}
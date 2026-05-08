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

		{if isset($no_follow) AND $no_follow}

			{assign var='no_follow_text' value='rel="nofollow"'}

		{else}

			{assign var='no_follow_text' value=''}

		{/if} 

		{if $tree}

            <div id="category_blog_listing">

                {$tree|cleanHtml nofilter}{* HTML form , no escape necessary *}

            </div>

        {/if}

		<div id="blog-listing" class="blogs-container box">

		TESTTTTTTTTTTTTTTT

			{if isset($filter.type)}

				{if $filter.type=='tag'}

					<h1>{l s='Filter Blogs By Tag' mod='leoblog'} : <span>{$filter.tag|escape:'html':'UTF-8'}</span></h1>

				{elseif $filter.type=='author'}

					{if isset($filter.id_employee)}

						<h1>{l s='Filter Blogs By Blogger' mod='leoblog'} : <span>{$filter.employee->firstname|escape:'html':'UTF-8'} {$filter.employee->lastname|escape:'html':'UTF-8'}</span></h1>

					{else}

						<h1>{l s='Filter Blogs By Blogger' mod='leoblog'} : <span>{$filter.author_name|escape:'html':'UTF-8'}</span></h1>

					{/if}

					

				{/if}

			{else}

				<h1 class="blog-lastest-title">{l s='All Articles' mod='leoblog'}</h1>

				{if $url_rss != ''}

					<h4 class="blog-lastest-rss"><a href="{$url_rss|escape:'htmlall':'UTF-8'}">{l s='RSS' mod='leoblog'}</a></h4>

				{/if}

			{/if}



			<div class="inner">

				{if count($leading_blogs)+count($secondary_blogs)>0}

					{if count($leading_blogs)}

					<div class="leading-blog blog-cat-items">  

						{foreach from=$leading_blogs item=blog name=leading_blog}

						    {include file="$_listing_blog"}

						{/foreach}

					</div>

					{/if}



					{* <div class="top-pagination-content clearfix bottom-line">

							{include file="$_pagination"}

					</div> *}

				{* {else}

					<div class="alert alert-warning">{l s='Sorry, We are update data, please come back later!!!!' mod='leoblog'}</div> *}

				{/if}    



			</div>

		</div>

		{foreach from=$blogsEachCategory item=$cat_blog}

		    <h1 class="cat-blog-title">{$cat_blog.name}</h1>

		    <div class="blog-cat-items">

    		{foreach from=$cat_blog.blogs item=blog}

    		    {include file="$_listing_blog"}

    		{/foreach}

    		</div>

		{/foreach}

	</section>

{/block}
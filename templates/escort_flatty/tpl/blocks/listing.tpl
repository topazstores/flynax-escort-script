<!-- listing item -->

{rlHook name='listingTop'}

{if $listing.Listing_type}
	{assign var='listing_type' value=$listing_types[$listing.Listing_type]}
{/if}

{if $listing_type.Photo || $pageInfo.Controller|in_array:$_mixedListingControllers || $smarty.request.mode == 'rvLoadListings'}
    {assign var='pictures_available' value=true}
{else}
    {assign var='pictures_available' value=false}
{/if}

{assign var='price' value=$listing.fields[$config.price_tag_field]}

<article class="item {if $listing.Featured} featured{/if} col-sm-4 col-xs-6{if !$side_bar_exists} col-md-3{/if} {rlHook name='tplListingItemClass'}">
	<div class="main-column clearfix">
		{if $pictures_available}
			<a title="{$listing.listing_title}" {if $config.view_details_new_window}target="_blank"{/if} href="{$listing.url}">
				<div class="picture{if !$listing.Main_photo} no-picture{/if}">
                    <img src="{if $listing.Main_photo}{$smarty.const.RL_FILES_URL}{$listing.Main_photo}{else}{$rlTplBase}img/blank_10x7.gif{/if}"
                        {if $listing.Main_photo_x2}srcset="{$smarty.const.RL_FILES_URL}{$listing.Main_photo_x2} 2x"{/if}
                        alt="{$listing.listing_title}"
                        loading="lazy" />
                    {rlHook name='tplListingItemPhoto'}
					{if $listing.Featured}<div class="label" title="{$lang.featured}">{$lang.featured}</div>{/if}
					{if !empty($listing.Main_photo) && $config.grid_photos_count}
						<span accesskey="{$listing.Photos_count}"></span>
					{/if}
				</div>
			</a>
		{/if}

		<div class="data-container">
			<ul class="info{if $config.sf_display_fields} with-names{/if}">
				<li class="title">
					<a class="link-large" 
                        title="{$listing.listing_title}" 
                        {if $config.view_details_new_window}target="_blank"{/if} 
                        href="{$listing.url}">
                        {$listing.listing_title}
                    </a>
				</li>
				<li class="two-inline">
                    <ul class="nav-column">
                        {rlHook name='listingNavIcons'}

                        <li id="fav_{$listing.ID}" class="favorite add" title="{$lang.add_to_favorites}"><span class="icon"></span><span class="link">{$lang.add_to_favorites}</span></li>
                    </ul>

                    <div class="fields">
    					{foreach from=$listing.fields item='item' key='field' name='fListings'}
    					   {if empty($item.value) || !$item.Details_page || ($item.Key == $config.price_tag_field || $item.Key|in_array:$tpl_settings.listing_grid_except_fields)}{continue}{/if}

    						{if $config.sf_display_fields}
    							<div class="table-cell small clearfix">
    								<div class="name">{$item.name}</div>
    								<div class="value">{$item.value}</div>
    							</div>
    						{else}
    							<span>{$item.value}</span>
    						{/if}
    					{/foreach}
    					
    					{rlHook name='listingAfterFields'}
                    </div>
				</li>

                {if $price.value}
                    <li class="system d-flex flex-wrap gap-2 mt-2 justify-content-between">
                        <span class="price-tag">
                            {if $price.Options.from}{$lang.price_from}{/if}
                            <span>
                                {if $price.Options.option && $price.Options.option == $price.Contact_form_option}
                                    <a href="javascript://"
                                        class="contact-owner price-contact-form"
                                        data-listing-id="{$listing.ID}"
                                        data-account-id="{$listing.Account_ID}"
                                    >
                                {/if}
                                {$price.value}
                                {if $price.Options.option && $price.Options.option == $price.Contact_form_option}</a>{/if}
                            </span>
                            {if $listing.sale_rent == 2 && $listing.fields.time_frame.value}
                                / {$listing.fields.time_frame.value}
                            {/if}
                        </span>

                        <div class="stat-line">{rlHook name='listingAfterStats'}</div>
                    </li>
                {/if}
			</ul>
		</div>
	</div>

	<span class="category-info hide">
        <a href="{$rlBase}{if $config.mod_rewrite}{$pages[$listing_type.Page_key]}/{$listing.Path}{if $listing_type.Cat_postfix}.html{else}/{/if}{else}?page={$pages[$listing_type.Page_key]}&amp;category={$listing.Category_ID}{/if}">
            {$listing.name}
        </a>
	</span>
</article>

<!-- listing item end -->

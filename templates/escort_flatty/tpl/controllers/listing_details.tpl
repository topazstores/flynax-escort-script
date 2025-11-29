<!-- listing details -->

{if !$errors}

{if $config.map_module && $location.direct}
    {mapsAPI assign='mapAPI'}

    <script>
    rlConfig['mapAPI'] = [];
    rlConfig['mapAPI']['css'] = JSON.parse('{$mapAPI.css|@json_encode}');
    rlConfig['mapAPI']['js']  = JSON.parse('{$mapAPI.js|@json_encode}');
    </script>
{/if}

<div class="listing-details">
    {rlHook name='listingDetailsTopTpl'}

    <div class="d-flex flex-wrap flex-md-nowrap align-items-center top-navigation mb-3">
        <div class="d-flex flex-fill flex-nowrap mr-0 mr-md-3 mb-md-0">
            <div class="d-flex justify-content-between">
                {rlHook name='tplListingDetailsNavLeft'}
                {rlHook name='tplListingDetailsNavRight'}
            </div>
            <h1 class="flex-fill">{$pageInfo.name}</h1>
        </div>
        {include file=$controllerDir|cat:'listing_details/navigation.tpl'}
    </div>

    <!-- tabs -->
    {if $tabs|@count > 1}
        <ul class="tabs tabs-hash">
            {foreach from=$tabs item='tab' name='tabF'}{strip}
                <li {if $smarty.foreach.tabF.first}class="active"{/if} id="tab_{$tab.key}">
                    <a href="#{$tab.key}" data-target="{$tab.key}">{$tab.name}</a>
                </li>
            {/strip}{/foreach}
        </ul>
    {/if}
    <!-- tabs end -->

    <!-- tabs content -->

    <!-- listing details -->
    <div id="area_listing" class="tab_area row">
        {rlHook name='listingDetailsPreFields'}

        {if $photos}
            <div class="col-md-6">
                {include file=$componentDir|cat:'listing-details-fancyapps-gallery/_listing-details-fancyapps-gallery.tpl' enlargeNav=true}
            </div>
        {/if}

        <div class="details{if $photos} col-md-6{/if} mt-4 mt-md-0">
            <div class="d-flex flex-wrap align-items-center gap-3 mb-4">
                <!-- price tag -->
                {if $price_tag.value}
                    <div class="price-tag mr-auto" id="df_field_price">
                        {if $price_tag.Options.from}{$lang.price_from}{/if}
                        <span>
                            {if $price_contact_form}
                                <a href="javascript://"
                                    class="contact-owner price-contact-form"
                                    data-listing-id="{$listing_data.ID}"
                                    data-account-id="{$listing_data.Account_ID}"
                                >
                            {/if}
                            {$price_tag.value}
                            {if $price_contact_form}</a>{/if}
                        </span>
                        {if $listing_data.sale_rent == 2 && $listing.common.Fields.time_frame.value}
                            / {$listing.common.Fields.time_frame.value}
                        {/if}
                    </div>
                {/if}
                <!-- price tag end -->

                {rlHook name='tplListingDetailsRating'}
            </div>

            <div class="content-padding">
                {include file=$controllerDir|cat:'listing_details/details.tpl' locationMode='column'}
            </div>

            <div class="plugins-inline">{rlHook name='listingDetailsBeforeStats'}</div>
        </div>

        <script class="fl-js-dynamic">
        {if isset($smarty.get.highlight)}
            flynaxTpl.highlightResults("{$smarty.session.keyword_search_data.keyword_search}", true);
        {/if}

        var ld_inactive = {if $pageInfo.Listing_details_inactive}'{$lang.ld_inactive_notice}'{else}false{/if};

        {literal}
            if ($('#df_field_vin .value').length > 0) {
                var html = '<a style="font-size: 14px;" href="javascript:void(0);">{/literal}{if $lang.check_vin}{$lang.check_vin}{else}Check Vin{/if}{literal}</a>';
                var vin = trim( $('#df_field_vin .value').text() );
                var frame = '<iframe scrolling="auto" height="600" frameborder="0" width="100%" src="http://www.carfax.com/cfm/check_order.cfm?vin='+vin+'" style="border: 0pt none;overflow-x: hidden; overflow-y: auto;background: white;"></iframe>';
                var source = '';
            }   
        {/literal}
        </script>

        {rlHook name='listingDetailsBottomJs'}

        <script class="fl-js-dynamic">
        {literal}

        $(document).ready(function(){
            if (ld_inactive) {
                printMessage('warning', ld_inactive, false, true);
            }
        });

        {/literal}
        </script>
    </div>
    <!-- listing details end -->

    {if $config.tell_a_friend_tab}
        <!-- tell a friend tab -->
        <div id="area_tell_friend" class="tab_area hide">
        <div class="content-padding">
            <div class="submit-cell">
                <div class="name">{$lang.friend_name} <span class="red">*</span></div>
                <div class="field"><input class="wauto" type="text" id="friend_name" name="friend_name" maxlength="50" size="30" value="{$smarty.post.friend_name}" /></div>
            </div>

            <div class="submit-cell">
                <div class="name">{$lang.friend_email} <span class="red">*</span></div>
                <div class="field"><input class="wauto" type="text" id="friend_email" name="friend_email" maxlength="50" size="30" value="{$smarty.post.friend_email}" /></div>
            </div>

            <div class="submit-cell">
                <div class="name">{$lang.your_name}</div>
                <div class="field"><input class="wauto" type="text" id="your_name" name="your_name" maxlength="100" size="30" value="{$account_info.Full_name}" /></div>
            </div>

            <div class="submit-cell">
                <div class="name">{$lang.your_email}</div>
                <div class="field"><input class="wauto" type="text" id="your_email" name="your_email" maxlength="30" size="30" value="{$account_info.Mail}" /></div>
            </div>

            <div class="submit-cell">
                <div class="name">{$lang.message}</div>
                <div class="field"><textarea id="message" name="message" rows="6" cols="50">{$smarty.post.message}</textarea></div>
            </div>

            {if $config.security_img_tell_friend}
            <div class="submit-cell">
                <div class="name">{$lang.security_code} <span class="red">*</span></div>
                <div class="field">
                    {include file='captcha.tpl' no_caption=true}
                </div>
            </div>
            {/if}

            <div class="submit-cell buttons">
                <div class="name"></div>
                <div class="field"><input onclick="xajax_tellFriend($('#friend_name').val(), $('#friend_email').val(), $('#your_name').val(), $('#your_email').val(), $('#message').val(), $('#security_code').val(), '{$print.id}');$(this).val('{$lang.loading}');" type="button" name="finish" value="{$lang.send}" /></div>
            </div>
        </div>
    </div>
    <!-- tell a friend tab end -->
    {/if}

    {rlHook name='listingDetailsBottomTpl'}

    <!-- tabs content end -->

	<!-- statistics area -->
	<section class="side_block statistics clearfix">
		<ul class="controls">
			{rlHook name='listingDetailsAfterStats'}
		</ul>
		<ul class="counters">
			{if $config.count_listing_visits}<li><span class="count">{$listing_data.Shows}</span> {$lang.shows}</li>{/if}
			{rlHook name='listingDetailsCounters'}
		</ul>
	</section>
	<!-- statistics area end -->

    {if !$allow_photos}
        <div id="picture_locked_mobile" class="hide">
            <div class="tmp-dom">
                <div class="restricted-content">
                {if $isLogin}
                    <p class="picture-hint hide">{$lang.view_picture_not_available}</p>
                    <p class="video-hint hide">{$lang.watch_video_not_available}</p>
                    <span>
                        <a class="button" title="{$lang.registration}" href="{pageUrl key='my_profile'}#membership">{$lang.change_plan}</a>
                    </span>
                {else}
                    <p class="picture-hint hide">{$lang.view_picture_hint}</p>
                    <p class="video-hint hide">{$lang.watch_video_hint}</p>
                    <span>
                        {include file='blocks'|cat:$smarty.const.RL_DS|cat:'login_modal.tpl'}
                    </span>
                {/if}
                </div>
            </div>
        </div>
    {/if}

</div>
{else}
    <!-- TODO HERE -->
{/if}

<!-- listing details end -->

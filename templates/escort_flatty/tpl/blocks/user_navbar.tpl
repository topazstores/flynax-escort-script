<!-- user navigation bar -->

<span class="user-navigation-bar">
    {if $isLogin}
        <span class="circle selector" id="user-navbar">
            <span class="default">{$isLogin}<span></span></span>
            <span class="content hide">
                {include file='menus/user_navbar_menu.tpl'}
            </span>
        </span>
    {else}
        {if $pages.registration}
            <a class="circle registration d-none d-lg-inline-block" title="{$lang.create_account}" href="{$rlBase}{if $config.mod_rewrite}{$pages.registration}.html{else}?page={$pages.registration}{/if}">{$lang.registration}</a>
        {/if}
        <a class="circle login" title="{$lang.login}" href="javascript://">{$lang.login}</a>
    {/if}
</span>

<!-- user navigation bar end -->

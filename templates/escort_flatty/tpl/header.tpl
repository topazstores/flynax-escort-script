{include file='head.tpl'}

	<div id="floor" class="d-flex flex-column min-vh-100 overflow-hidden">
	{if $smarty.cookies.content_accepted}

    {if $config.header_banner_space}
        <div class="header-banner-cont w-100 pt-2 pb-2">
            <div class="point1">
                <div id="header-banner">
                    {include file='blocks'|cat:$smarty.const.RL_DS|cat:'header_banner.tpl'}
                </div>
            </div>
        </div>
    {/if}

	<header class="position-relative">
		<section>
			<div class="point1">
				<div id="hline1"></div>
				<div id="hline2"></div>

				<div id="logo">
					<a href="{$rlBase}" title="{$config.site_name}">
						<img alt="{$config.site_name}"
                            src="{$rlTplBase}img/logo.png?rev={$config.static_files_revision}"
                            srcset="{$rlTplBase}img/@2x/logo.png?rev={$config.static_files_revision} 2x" />
					</a>
				</div>

				<div id="top-navigation" class="clearfix">
					{include file='blocks'|cat:$smarty.const.RL_DS|cat:'lang_selector.tpl'}

					{rlHook name='tplHeaderUserNav'}

                    <span class="fright">
    					{rlHook name='tplHeaderUserArea'}

                        {include file='blocks'|cat:$smarty.const.RL_DS|cat:'user_navbar.tpl'}
                    </span>
				</div>

				{rlHook name='tplHeaderNav'}
			</div>
		</section>
		<section class="main-menu">
			<nav class="point1">
				<div id="mline1"></div>
				<div id="mline2"></div>

				{include file='menus'|cat:$smarty.const.RL_DS|cat:'main_menu.tpl'}
			</nav>
		</section>
	</header>
	{/if}

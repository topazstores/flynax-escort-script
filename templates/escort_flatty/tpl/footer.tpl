{if $smarty.cookies.content_accepted}
    {include file='../img/social.svg'}

    <footer>
        <div>
            <div class="point1 position-relative mx-auto">
                <nav class="footer-menu">{include file='menus'|cat:$smarty.const.RL_DS|cat:'footer_menu.tpl'}</nav>
                <span class="scroll-top"></span>

                <div id="fline2"></div>
            </div>
        </div>
        <div>
            <div class="point1 position-relative mx-auto">
                <div class="d-block d-md-flex footer-copyrights align-items-center text-center text-md-left">
                    <div class="cp flex-fill">
                        &copy; {$smarty.now|date_format:'%Y'}, {$lang.powered_by} <a title="{$lang.powered_by} {$lang.copy_rights}" href="{$lang.flynax_url}">{$lang.copy_rights}</a>
                    </div>
                    <div class="icons justify-content-center justify-content-md-start d-flex">
                        {include file='menus/footer_social_icons.tpl' marginClass='mr-2 ml-3'}
                    </div>
                </div>
                <div id="fline1"></div>
            </div>
        </div>
    </footer>

    {rlHook name='tplFooter'}
{/if}
</div>

{if !$isLogin && $smarty.cookies.content_accepted}
    <div id="login_modal_source" class="hide">
        <div class="tmp-dom">
            {include file='blocks/login_modal.tpl'}
        </div>
    </div>
{/if}

{include file='footerScript.tpl'}

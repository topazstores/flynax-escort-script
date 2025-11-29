<!-- escort_rates.tpl -->

{if !empty($field.Condition)}
    {assign var='df_source' value=$field.Condition|df}
{else}
    {assign var='df_source' value=$field.Values}
{/if}

{assign var='escort_rates' value=$smarty.post.f.escort_rates}
{assign var='df_currency' value="currency"|df}
{assign var="esc_val" value='*cust0m*'}

<div id="esf-rates-master-container">
    <div class="esf-rates-field-container">
        {foreach from=$escort_rates item='profile_rate' key='index'}

        {assign var='custom_rate' value=false}
        {if $profile_rate.rate == $esc_val}
            {assign var='custom_rate' value=true}
        {/if}

        <div class="submit-cell">
            <div class="name"></div>
            <div id="sf_field_{$field.Key}_{$index}" class="esf field">{strip}
                <div class="esf-div-rates">
                    <select name="f[escort_rates][{$index}][rate]"
                            class="esf-select-rates{if $custom_rate} hide{/if}"
                            index="{$index}">
                        <option value="-1">{$lang.not_available}</option>

                        {foreach from=$df_source item='erate'}
                            <option {if $erate.Key == $profile_rate.rate}selected {/if}
                                value="{$erate.Key}">
                                    {if $erate.name}
                                        {$erate.name}
                                    {else}
                                        {$lang[$erate.pName]}
                                    {/if}
                            </option>
                        {/foreach}

                        <option {if $custom_rate}selected{/if} value="{$esc_val}">{$lang.escort_custom_rate}</option>
                    </select>

                    <input type="text"
                            value="{$profile_rate.custom_rate}"
                            name="f[escort_rates][{$index}][custom_rate]"
                            class="esf-input-custom-rate {if !$custom_rate}hide{/if}" />

                    <img class="remove{if !$custom_rate} hide{/if}"
                            id="reset-rate-{$index}" src="{$rlTplBase}img/blank.gif" />
                </div>

                <input type="text" name="f[escort_rates][{$index}][price]"
                        value="{$profile_rate.price}"
                        class="esf-input-price numeric" />

                <select name="f[escort_rates][{$index}][currency]" class="esf-select-currency">
                    {foreach from=$df_currency item='currency'}
                        <option {if $currency.Key == $profile_rate.currency}
                                    selected
                                {/if} value="{$currency.Key}">{$currency.name}</option>
                    {/foreach}
                </select>

                <img class="remove" id="remove-rate-{$index}" src="{$rlTplBase}img/blank.gif" />
            {/strip}
            </div>
        </div>
        {/foreach}
    </div>

    <div class="esf-rates-add-field-container">
        <div class="submit-cell buttons">
            <div class="name"></div>
            <div id="sf_field_add_{$field.Key}" class="field">
                <a href="javascript:escortRates.create()" rel="nofollow">{$lang.add_new_escort_rate}</a>
            </div>
        </div>
    </div>
</div>

<script class="fl-js-dynamic">
var escort_rates_count = parseInt('{if $escort_rates}{$escort_rates|@count}{else}0{/if}');
var df_source = '<option value="-1">{$lang.not_available}</option>';
var df_currency = '';

{foreach from=$df_source item='js_source'}
    df_source += '{strip}
        <option value="{$js_source.Key}">
            {if $js_source.name}
                {$js_source.name}
            {else}
                {$lang[$js_source.pName]}
            {/if}</option>{/strip}';
{/foreach}
df_source += '<option value="{$esc_val}">{$lang.escort_custom_rate}</option>';

{foreach from=$df_currency item='js_currency'}
    df_currency += '<option value="{$js_currency.Key}">{$js_currency.name}</option>';
{/foreach}

{literal}
    var escortRatesClass = function() {
        // desc
        this.onChange = function(index, selector) {
            if ($(selector).val() == '{/literal}{$esc_val}{literal}') {
                $(selector).fadeOut('fast', function() {
                    $('input[name="f[escort_rates]['+ index +'][custom_rate]"]').fadeIn('fast');
                    $('img#reset-rate-'+ index).fadeIn('fast');
                });
            }
        }
        // desc
        this.onReset = function(index) {
            $('input[name="f[escort_rates]['+ index +'][custom_rate]"]').fadeOut('fast', function() {
                $('select[name="f[escort_rates]['+ index +'][rate]"] option:eq(0)').attr('selected', true);
                $('select[name="f[escort_rates]['+ index +'][rate]"]').fadeIn('fast');
                $('img[id^="reset-rate-'+ index +'"]').hide();
            });
        }
        // desc
        this.onRemove = function(index) {
            $('div#sf_field_escort_rates_'+ index)
            .closest('div.submit-cell')
            .fadeOut('fast', function() {
                $(this).remove()
            });
        }
        // desc
        this.create = function addEscortRate() {
            var index = escort_rates_count++;

            $('<div/>', {'class':'submit-cell'}).append(
                $('<div/>', {'class':'name'})).append(
                $('<div/>', {'class':'esf field', 'id':'sf_field_escort_rates_'+ index}).append(
                    $('<div/>', {'class':'esf-div-rates'}).append(
                        $('<select/>', {
                            'class': 'esf-select-rates',
                            'name' : 'f[escort_rates]['+ index +'][rate]',
                            on: {
                                change: function() {
                                    escortRates.onChange(index, this);
                                }
                            }
                        }).append(df_source),
                        $('<input/>', {
                            'type' : 'text',
                            'class': 'esf-input-custom-rate hide',
                            'name' : 'f[escort_rates]['+ index +'][custom_rate]'
                        }),
                        $('<img/>', {
                            'class': 'remove hide',
                            'src'  : rlConfig['tpl_base'] + 'img/blank.gif',
                            'id'   : 'reset-rate-'+ index,
                            on: {
                                click: function() {
                                    escortRates.onReset(index);
                                }
                            }
                        })
                    ),
                    $('<input/>', {
                        'type' : 'text',
                        'name' : 'f[escort_rates]['+ index +'][price]',
                        'class': 'esf-input-price'
                    }).numeric(),
                    $('<select/>', {
                        'class': 'esf-select-currency',
                        'name' : 'f[escort_rates]['+ index +'][currency]',
                    }).append(df_currency),
                    $('<img/>', {
                        'class': 'remove',
                        'src'  : rlConfig['tpl_base'] + 'img/blank.gif',
                        'id'   : 'remove-rate-'+ index,
                        on: {
                            click: function() {
                                escortRates.onRemove(index);
                            }
                        }
                    })
                )
            ).appendTo('div.esf-rates-field-container');
        }
    }
    var escortRates = new escortRatesClass();

    $('select.esf-select-rates').change(function() {
        var index = parseInt($(this).attr('index'));
        escortRates.onChange(index, this);
    });
    $('img[id^="reset-rate-"]').click(function() {
        var index = parseInt($(this).attr('id').split('-')[2]);
        escortRates.onReset(index);
    });
    $('img[id^="remove-rate-"]').click(function() {
        var index = parseInt($(this).attr('id').split('-')[2]);
        escortRates.onRemove(index);
    });
{/literal}
</script>

<!-- escort_rates.tpl end -->

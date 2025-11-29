<!-- escort_rates.tpl -->

{assign var="field" value=$form.escort_rates.Fields.escort_rates}

{if !empty($field.Condition)}
    {assign var='df_source' value=$field.Condition|df}
{else}
    {assign var='df_source' value=$field.Values}
{/if}

{assign var='escort_rates' value=$smarty.post.f.escort_rates}
{assign var='df_currency' value="currency"|df}
{assign var="esc_val" value='*cust0m*'}

<style type="text/css">{literal}
.esf-select-rates {width: 180px;}
.esf-select-currency {width: 80px;}
.esf-input-custom-rate {width: 147px !important;}
.esf-input-price {width: 80px !important;margin: 0 10px;}
.esf-rates-field-container .remove {vertical-align: middle;}
{/literal}</style>

<table id="esf-rates-master-container" class="form hide">
    {foreach from=$escort_rates item='profile_rate' key='index'}
        {assign var='custom_rate' value=false}
        {if $profile_rate.rate == $esc_val}
            {assign var='custom_rate' value=true}
        {/if}

        <tr class="esf-rates-field-container">
            <td class="name"></td>
            <td class="field">
                <div id="sf_field_{$field.Key}_{$index}" class="field">{strip}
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
            </td>
        </tr>
    {/foreach}
</table>

<table id="esf-rates-add-field-container" class="form hide">
    <tr>
        <td class="name" style="background: none"></td>
        <td class="field">
            <a href="javascript:escortRates.create()" rel="nofollow">{$lang.add_new_escort_rate}</a>
        </td>
    </tr>
</table>

<script type="text/javascript">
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
            .closest('tr.esf-rates-field-container')
            .fadeOut('fast', function() {
                $(this).remove()
            });
        }
        // desc
        this.create = function addEscortRate() {
            var index = escort_rates_count++;

            $('<tr/>', {'class':'esf-rates-field-container'}).append(
                $('<td/>', {'class':'name'})).append(
                $('<td/>', {'class':'field'}).append(
                    $('<div/>', {'class':'field', 'id': 'sf_field_escort_rates_'+ index}).append(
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
                        }),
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
                )
            ).appendTo('#esf-rates-master-container');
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

<!-- escort tours field -->

{assign var='escort_tours' value=$smarty.post.f.escort_tours}

<div id="esf-tours-master-container">
    <div class="esf-tours-field-container">
        {foreach from=$escort_tours item='tour' key='index' name='escortTours'}
            <div class="submit-cell">
                <div class="name">
                    {$lang[$field.pName]} {$smarty.foreach.escortTours.iteration}
                    {if $field.Required}<span class="red">&nbsp;*</span>{/if}
                    {if !empty($lang[$field.pDescription])}<img class="qtip" alt="" title="{$lang[$field.pDescription]}" id="fd_{$field.Key}" src="{$rlTplBase}img/blank.gif" />{/if}
                </div>

                <div id="sf_field_{$field.Key}_{$index}" class="field two-inline">{strip}
                    <div>
                        <input type="text"
                            placeholder="{$lang.date_from}"
                            value="{$tour.from}"
                            name="f[escort_tours][{$index}][from]"
                            class="esf-input-from date w-auto"
                            autocomplete="off"
                            size="10" />

                        <input type="text"
                            placeholder="{$lang.date_to}"
                            value="{$tour.to}"
                            name="f[escort_tours][{$index}][to]"
                            class="esf-input-to date w-auto"
                            autocomplete="off"
                            size="10" />

                        <img class="remove" id="remove-tour-{$index}" src="{$rlTplBase}img/blank.gif" />
                    </div>
                    <div>
                        <input type="text" value="{$tour.location}" name="f[escort_tours][{$index}][location]" class="esf-input-location" />
                        <input type="hidden" value="{$tour.latitude}" name="f[escort_tours][{$index}][latitude]"/>
                        <input type="hidden" value="{$tour.longitude}" name="f[escort_tours][{$index}][longitude]"/>
                        <input type="hidden" value="{$tour.place_id}" name="f[escort_tours][{$index}][place_id]"/>
                    </div>
                {/strip}</div>
            </div>
        {/foreach}
    </div>

    <div class="esf-tours-add-field-container">
        <div class="submit-cell buttons">
            <div class="name"></div>
            <div id="sf_field_add_{$field.Key}" class="field">
                <a href="javascript:escortTours.create(); escortTours.onChange(); escortTours.geoAutocomplete();" rel="nofollow">{$lang.add_new_escort_tour}</a>
            </div>
        </div>
    </div>
</div>

{geoAutocompleteAPI}

<script class="fl-js-dynamic">
var escort_tours_count = parseInt('{if $escort_tours}{$escort_tours|@count}{else}0{/if}');
var escort_tours_submit = true;

{literal}
    var escortToursClass = function() {
        /* initialization */
        this.init = function() {
            $('img[id^="remove-tour-"]').click(function() {
                escortTours.onRemove(parseInt($(this).attr('id').split('-')[2]));
            });

            if (escort_tours_count > 0) {
                $('.esf-tours-field-container .date').datepicker({
                    showOn     : 'focus',
                    dateFormat : 'yy-mm-dd',
                    changeMonth: true,
                    changeYear : true,
                    yearRange  : '-100:+30'
                }).datepicker($.datepicker.regional['{/literal}{$smarty.const.RL_LANG_CODE}{literal}']);
            }

            $('input.esf-input-location').focus(function(){
                escort_tours_submit = false;
            }).blur(function(){
                escort_tours_submit = true;
            });

            $('input.esf-input-location:first').closest('form').on('submit', function(){
                if (!escort_tours_submit) {
                    return false;
                }
            });

            escortTours.geoAutocomplete();
        }
        /* change tour names */
        this.onChange = function(){
            var tour_number = 0;

            $('.esf-tours-field-container .name').each(function(){
                tour_number++;
                $(this).text('{/literal}{$lang[$field.pName]}{literal} ' + tour_number).append(
                    $('<span/>', {
                        'class' : 'red'
                    }).text('{/literal}{if $field.Required} *{else}{/if}{literal}'),
                    $('<img/>', {
                        'class' : 'qtip {/literal}{if empty($lang[$field.pDescription])}hide{/if}{literal}',
                        'title' : '{/literal}{$lang[$field.pDescription]}{literal}',
                        'id' : 'fd_{/literal}{$field.Key}{literal}',
                        'src' : rlConfig['tpl_base'] + 'img/blank.gif'
                    }).qtip({
                        content: '{/literal}{$lang[$field.pDescription]}{literal}',
                        show: 'mouseover',
                        hide: 'mouseout',
                        position: {
                            corner: {
                                target: 'topMiddle',
                                tooltip: 'bottomMiddle'
                            }
                        },
                        style: tmp_style
                    })
                )
            });
        }

        /* remove tour */
        this.onRemove = function(index) {
            $('div#sf_field_escort_tours_'+ index)
            .closest('div.submit-cell')
            .fadeOut('fast', function() {
                $(this).remove();
                escortTours.onChange();
            });
        }
        /* creatу a new tour */
        this.create = function() {
            var index = escort_tours_count++;

            $('<div/>', {'class':'submit-cell'}).append(
                $('<div/>', {'class': 'name'}).text('{/literal}{$lang[$field.pName]}{literal}').append(
                    $('<span/>', {
                        'class' : 'red'
                    }).text('{/literal}{if $field.Required} *{else}{/if}{literal}'),
                    $('<img/>', {
                        'class' : 'qtip {/literal}{if empty($lang[$field.pDescription])}hide{/if}{literal}',
                        'title' : '{/literal}{$lang[$field.pDescription]}{literal}',
                        'id' : 'fd_{/literal}{$field.Key}{literal}',
                        'src' : rlConfig['tpl_base'] + 'img/blank.gif'
                    }).qtip({
                        content: '{/literal}{$lang[$field.pDescription]}{literal}',
                        show: 'mouseover',
                        hide: 'mouseout',
                        position: {
                            corner: {
                                target: 'topMiddle',
                                tooltip: 'bottomMiddle'
                            }
                        },
                        style: tmp_style
                    })
                ),
                $('<div/>', {'class':'two-inline field', 'id':'sf_field_escort_tours_'+ index}).append(
                    $('<div/>').append(
                        $('<input/>', {
                            'type' : 'text',
                            'name' : 'f[escort_tours][' + index + '][from]',
                            'class' : 'esf-input-from date w-auto',
                            'placeholder' : '{/literal}{$lang.date_from}{literal}',
                            'autocomplete': 'off'
                        }).attr('size', '10').datepicker({
                            showOn     : 'focus',
                            dateFormat : 'yy-mm-dd',
                            changeMonth: true,
                            changeYear : true,
                            yearRange  : '-100:+30'
                        }).datepicker($.datepicker.regional['{/literal}{$smarty.const.RL_LANG_CODE}{literal}']),
                        $('<input/>', {
                            'type' : 'text',
                            'name' : 'f[escort_tours][' + index + '][to]',
                            'class' : 'esf-input-to date w-auto',
                            'placeholder' : '{/literal}{$lang.date_to}{literal}',
                            'autocomplete': 'off'
                        }).attr('size', '10').datepicker({
                            showOn     : 'focus',
                            dateFormat : 'yy-mm-dd',
                            changeMonth: true,
                            changeYear : true,
                            yearRange  : '-100:+30'
                        }).datepicker($.datepicker.regional['{/literal}{$smarty.const.RL_LANG_CODE}{literal}']),
                        $('<img/>', {
                            'class': 'remove',
                            'src'  : rlConfig['tpl_base'] + 'img/blank.gif',
                            'id'   : 'remove-tour-'+ index,
                            on: {
                                click: function() {
                                    escortTours.onRemove(index);
                                    escortTours.onChange();
                                }
                            }
                        })
                    ),
                    $('<div/>').append(
                        $('<input/>', {
                            'type' : 'text',
                            'name' : 'f[escort_tours][' + index + '][location]',
                            'class' : 'esf-input-location'
                        }),
                        $('<input/>', {
                            'type' : 'hidden',
                            'name' : 'f[escort_tours][' + index + '][latitude]'
                        }),
                        $('<input/>', {
                            'type' : 'hidden',
                            'name' : 'f[escort_tours][' + index + '][longitude]'
                        }),
                        $('<input/>', {
                            'type' : 'hidden',
                            'name' : 'f[escort_tours][' + index + '][place_id]'
                        })
                    )
                )
            ).appendTo('div.esf-tours-field-container');
        }
        /* geolocation autocomplete */
        this.geoAutocomplete = function(){
            $('.esf-input-location').each(function(){
                var $input = $(this);
                $input.geoAutocomplete({
                    onSelect: function(name, lat, lng){
                        $input.next().val(lat);
                        $input.next().next().val(lng);
                        $input.next().next().next().val(name);
                    }
                });
            });
        }
    }

    var tmp_style = jQuery.extend({}, qtip_style);
    tmp_style.tip = 'bottomMiddle';

    var escortTours = new escortToursClass();

    $(document).ready(function(){
        escortTours.init();
    });
{/literal}
</script>

<!-- escort_tours.tpl end -->

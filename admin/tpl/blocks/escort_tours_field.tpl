<!-- escort tour field -->

<style>{literal}
.esf-input-from,.esf-input-to {width: 140px!important;margin-left: 10px;}
{/literal}</style>

<table id="esf-tours-master-container" class="form hide">
    {assign var="field" value=$form.escort_tours.Fields.escort_tours}
    {assign var='escort_tours' value=$smarty.post.f.escort_tours}

    {foreach from=$escort_tours item='tour' key='index' name='escortTours'}
        <tr class="esf-tours-field-container">
            <td class="name">
                {if $field.Required}
                    <span class="red">*</span>
                {/if}
                {$lang[$field.pName]} {$smarty.foreach.escortTours.iteration}

                {if $lang[$field.pDescription]}
                    <img class="qtip" alt="" src="{$rlTplBase}img/blank.gif" title="{$lang[$field.pDescription]}" />
                {/if}
            </td>
            <td class="field">
                <div id="sf_field_{$field.Key}_{$index}" class="field">{strip}
                    <input type="hidden" value="{$tour.latitude}" name="f[escort_tours][{$index}][latitude]"/>
                    <input type="hidden" value="{$tour.longitude}" name="f[escort_tours][{$index}][longitude]"/>
                    <input type="hidden" value="{$tour.place_id}" name="f[escort_tours][{$index}][place_id]"/>
                    <input type="text" value="{$tour.location}" name="f[escort_tours][{$index}][location]" class="esf-input-location" />
                    <input type="text"
                           placeholder="{$lang.date_from}"
                           value="{$tour.from}"
                           name="f[escort_tours][{$index}][from]"
                           class="esf-input-from date"
                           autocomplete="off"
                    />
                    <input type="text"
                           placeholder="{$lang.date_to}"
                           value="{$tour.to}"
                           name="f[escort_tours][{$index}][to]"
                           class="esf-input-to date"
                           autocomplete="off"
                    />
                    <img class="remove" id="remove-tour-{$index}" src="{$rlTplBase}img/blank.gif" />
                {/strip}</div>
            </td>
        </tr>
    {/foreach}
<table>

<table id="esf-tours-add-field-container" class="form hide">
    <tr>
        <td class="name" style="background: none"></td>
        <td class="field">
            <a href="javascript:escortTours.create(); escortTours.onChange(); escortTours.geoAutocomplete();" rel="nofollow">{$lang.add_new_escort_tour}</a>
        </td>
    </tr>
</table>

{geoAutocompleteAPI}

<script type="text/javascript">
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
                $('.esf-tours-field-container .date').datepicker({showOn: 'focus', dateFormat: 'yy-mm-dd'}).datepicker($.datepicker.regional['{/literal}{$smarty.const.RL_LANG_CODE}{literal}']);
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
                    }).text('{/literal}{if $field.Required} *{else}{/if}{literal}')
                )
            });
        }

        /* remove tour */
        this.onRemove = function(index) {
            $('div#sf_field_escort_tours_'+ index)
            .closest('tr.esf-tours-field-container')
            .fadeOut('fast', function() {
                $(this).remove();
                escortTours.onChange();
            });
        }
        /* creatу a new tour */
        this.create = function() {
            var index = escort_tours_count++;

            $('<tr/>', {'class':'esf-tours-field-container'}).append(
                $('<td/>', {'class': 'name'}).text('{/literal}{$lang[$field.pName]}{literal}').append(
                    $('<span/>', {
                        'class' : 'red'
                    }).text('{/literal}{if $field.Required} *{else}{/if}{literal}')
                ),
                $('<td/>', {'class':'field'}).append(
                    $('<div/>', {'id': 'sf_field_escort_tours_'+ index, 'class': 'field'}).append(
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
                        }),
                        $('<input/>', {
                            'type' : 'text',
                            'name' : 'f[escort_tours][' + index + '][location]',
                            'class' : 'esf-input-location'
                        }),
                        $('<input/>', {
                            'type' : 'text',
                            'name' : 'f[escort_tours][' + index + '][from]',
                            'class' : 'esf-input-from date',
                            'placeholder' : '{/literal}{$lang.date_from}{literal}',
                            'autocomplete': 'off'
                        }).datepicker({showOn: 'focus', dateFormat: 'yy-mm-dd'}).datepicker($.datepicker.regional['{/literal}{$smarty.const.RL_LANG_CODE}{literal}']),
                        $('<input/>', {
                            'type' : 'text',
                            'name' : 'f[escort_tours][' + index + '][to]',
                            'class' : 'esf-input-to date',
                            'placeholder' : '{/literal}{$lang.date_to}{literal}',
                            'autocomplete': 'off'
                        }).datepicker({showOn: 'focus', dateFormat: 'yy-mm-dd'}).datepicker($.datepicker.regional['{/literal}{$smarty.const.RL_LANG_CODE}{literal}']),
                        $('<img/>', {
                            'class' : 'remove',
                            'src' : rlConfig['tpl_base'] + 'img/blank.gif',
                            'id' : 'remove-tour-'+ index,
                            on: {
                                click: function() {
                                    escortTours.onRemove(index);
                                    escortTours.onChange();
                                }
                            }
                        })
                    )
                )
            ).appendTo('#esf-tours-master-container');
        }
        /* geolocation autocomplete */
        this.geoAutocomplete = function(){
            $('.esf-input-location').each(function(){
                var $input = $(this);
                $input.geoAutocomplete({
                    onSelect: function(name, lat, lng){
                        $input.prev().prev().prev().val(lat);
                        $input.prev().prev().val(lng);
                        $input.prev().val(name);
                    }
                });
            });
        }
    }

    var escortTours = new escortToursClass();

    $(document).ready(function(){
        escortTours.init();
    });
{/literal}
</script>

<!-- escort tour field end -->

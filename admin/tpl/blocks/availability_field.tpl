<!-- availability_field.tpl -->

<table id="availability_field" class="form hide">
    {foreach from=$availability.days item='wd_item'}
        <tr>
            <td class="name">{$wd_item.title}:</td>
            <td class="field">
                {assign var='sp_day' value='availability_'|cat:$wd_item.day}
                {assign var='spAvailability' value=$smarty.post.f.$sp_day}

                <span class="availability">
                    <select class="w120" name="f[availability_{$wd_item.day}][from]">
                        <option value="-1">{$lang.not_available}</option>
                        {foreach from=$availability.time_range item='at_item' key='at_key'}
                            <option {if $spAvailability.from == $at_key}selected{/if} value="{$at_key}">{$at_item}</option>
                        {/foreach}
                    </select>
                    -
                    <select class="w120" name="f[availability_{$wd_item.day}][to]">
                        <option value="-1">{$lang.not_available}</option>
                        {foreach from=$availability.time_range item='at_item' key='at_key'}
                            <option {if $spAvailability.to == $at_key}selected{/if} value="{$at_key}">{$at_item}</option>
                        {/foreach}
                    </select>
                </span>
            </td>
        </tr>
    {/foreach}
</table>

<!-- availability_field.tpl end -->
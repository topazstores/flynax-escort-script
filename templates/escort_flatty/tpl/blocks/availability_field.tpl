<!-- availability_field.tpl -->

<div class="availability-field-container">
    {foreach from=$availability.days item='wd_item'}
        <div class="submit-cell">
            <div class="name">{$wd_item.title}</div>
            <div id="sf_field_{$field.Key}" class="field two-fields">
                {assign var='sp_day' value='availability_'|cat:$wd_item.day}
                {assign var='spAvailability' value=$smarty.post.f.$sp_day}

                <select name="f[availability_{$wd_item.day}][from]">
                    <option value="-1">{$lang.not_available}</option>
                    {foreach from=$availability.time_range item='at_item' key='at_key'}
                        <option {if $spAvailability.from == $at_key}selected{/if} value="{$at_key}">{$lang.from} {$at_item}</option>
                    {/foreach}
                </select><select name="f[availability_{$wd_item.day}][to]">
                    <option value="-1">{$lang.not_available}</option>
                    {foreach from=$availability.time_range item='at_item' key='at_key'}
                        <option {if $spAvailability.to == $at_key}selected{/if} value="{$at_key}">{$lang.to} {$at_item}</option>
                    {/foreach}
                </select>
            </div>
        </div>
    {/foreach}
</div>

<!-- availability_field.tpl end -->
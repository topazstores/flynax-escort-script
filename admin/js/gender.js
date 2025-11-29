
/******************************************************************************
 *  
 *  PROJECT: Flynax Classifieds Software
 *  VERSION: 4.10.0
 *  LICENSE: FL7Z3904Q34B - https://www.flynax.com/flynax-software-eula.html
 *  PRODUCT: Escort Classifieds
 *  DOMAIN: momentossecretos.com
 *  FILE: GENDER.JS
 *  
 *  The software is a commercial product delivered under single, non-exclusive,
 *  non-transferable license for one domain or IP address. Therefore distribution,
 *  sale or transfer of the file in whole or in part without permission of Flynax
 *  respective owners is considered to be illegal and breach of Flynax License End
 *  User Agreement.
 *  
 *  You are not allowed to remove this information from the file without permission
 *  of Flynax respective owners.
 *  
 *  Flynax Classifieds Software 2025 | All copyrights reserved.
 *  
 *  https://www.flynax.com
 ******************************************************************************/

/**
 * Escort gender management class
 *
 * @since 4.8.1
 */
var escortGenderClass = function(){
    var self = this;

    /**
     * Show/hide gender field
     * 
     * @param int id - ID of account type
     */
    this.fieldHandler = function(id) {
        var $selector = $('select[name="profile[escort_gender]"]'),
            $container = $('#gender_field');

        // One listing type mode
        if (!$selector.length) {
            return;
        } else if (!id) {
            $container.slideUp();
        }

        if (account_types[id] && account_types[id].atype == 'personal') {
            var abilities = account_types[id].abilities,
                abilitiesLength = abilities.length;

            if (abilitiesLength) {
                var validAbilitiesCounter = 0;
                var options                 = '';

                for (var i = 0; i < abilitiesLength; i++) {
                    var ltype = abilities[i],
                        ltypeInfo = single_ltypes[ltype] || [];

                    if (ltypeInfo.id) {
                        options += '<option value="' + ltypeInfo.id + '">' + ltypeInfo.name + '</option>';
                        validAbilitiesCounter++;
                    }
                }

                $selector.html(options);
                validAbilitiesCounter > 1 ? $container.slideDown() : $container.slideUp();
            } else {
                $container.slideUp();
            }
        } else {
            $container.slideUp();
        }
    };
};

var escortGender = new escortGenderClass();

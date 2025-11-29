<?php

/******************************************************************************
 *  
 *  PROJECT: Flynax Classifieds Software
 *  VERSION: 4.10.0
 *  LICENSE: FL7Z3904Q34B - https://www.flynax.com/flynax-software-eula.html
 *  PRODUCT: Escort Classifieds
 *  DOMAIN: momentossecretos.com
 *  FILE: RLESCORT.CLASS.PHP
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

use Flynax\Utils\Util;

/**
 * Escort Core class object
 */
class rlEscort
{
    /**
     * @var int
     */
    protected $availabilityFieldId = 239;

    /**
     * @var int
     */
    protected $escortRatesFieldId = 240;

    /**
     * @var int
     */
    protected $toursFieldId = 243;

    /**
     * @var array
     */
    private $_apAvailabilityFieldValue = array();

    /**
     * @var array
     */
    private $_apEscortRatesFieldValue = array();

    /**
     * @var array
     */
    private $_apToursFieldValue = array();

    /**
     * @var array
     */
    private $_availabilityFormFieldValues = array();

    /**
     * @var string Profile type Personal
     */
    const PERSONAL = 'personal';

    /**
     * @var string Profile type Single
     */
    const SINGLE = 'single';

    /**
     * Class constructor
     */
    public function __construct()
    {
        define('IS_ESCORT', true);
        define('USE_GENDER_FIELD', true);
        define('ESCORT_PERSONAL', self::PERSONAL);
    }

    /**
     * @hook boot
     */
    public function hookBoot()
    {
        global $account_info, $pages, $page_info, $lang, $bread_crumbs, $config, $rlSmarty;

        // add link to "Terms of Use" page in verification message
        if ($config['welcome_page']
            && !isset($_COOKIE['content_accepted'])
            && $link = $GLOBALS['reefless']->getPageUrl('terms_of_use')
        ) {
            $link = "javascript:void(window.open('{$link}','name','scrollbars=yes,height=800,width=800'))";

            $lang['welcome_page_message'] = preg_replace(
                '/\[(.*)\]/',
                "<a href=\"{$link}\">$1</a>",
                $lang['welcome_page_message']
            );
        }

        if (((!$config['welcome_page'] || IS_BOT) && !isset($_COOKIE['content_accepted']))
            || $page_info['Key'] == 'terms_of_use'
        ) {
            $_COOKIE['content_accepted'] = 1;
        }

        if (!defined('IS_LOGIN') || $account_info['Escort_Type'] != self::PERSONAL) {
            return;
        }

        $main_menu = $rlSmarty->get_template_vars('main_menu');
        $account_menu = $rlSmarty->get_template_vars('account_menu');

        $removePages = array();
        $ltypes = $GLOBALS['rlListingTypes']->types;
        $multiTypeExists = false;

        // collect my_pages to prevent using
        foreach ($ltypes as $ltype) {
            if ($ltype['Escort_Type'] == self::SINGLE || !in_array($ltype['Key'], $account_info['Abilities'])) {
                $removePages[] = $ltype['My_key'];
            } else {
                $multiTypeExists = true;
            }
        }

        // Remove add listing page
        $profile_id = (int) $account_info['Escort_Profile'];
        if ($profile_id && !$multiTypeExists) {
            $removePages[] = 'add_listing';
        }

        // alias
        $add_listing_alias_name = $profile_id ? $lang['add_listing'] : $lang['pages+name+add_listing'];
        $profile_page_key = $account_info['Escort_profile_page_key'];

        // modify main menu
        foreach ($main_menu as $key => $page) {
            if ($page['Controller'] == 'add_listing') {
                if (in_array('add_listing', $removePages)) {
                    unset($main_menu[$key]);
                } else {
                    $main_menu[$key]['name'] = $main_menu[$key]['title'] = $add_listing_alias_name;
                }
            }
        }

        // modify account menu
        foreach ($account_menu as $key => $page) {
            if ($page['Key'] != $profile_page_key && in_array($page['Key'], $removePages)) {
                unset($account_menu[$key]);
            } elseif ($page['Key'] == $profile_page_key) {
                $account_menu[$key]['name'] = $account_menu[$key]['title'] = $lang['escort_my_profile'];
            } elseif ($page['Key'] == 'add_listing') {
                $account_menu[$key]['name'] = $account_menu[$key]['title'] = $add_listing_alias_name;
            }
        }

        // modify page name/title
        if ($page_info['Key'] == 'add_listing') {
            $page_info['name'] = $page_info['title'] = $add_listing_alias_name;
        } elseif ($page_info['Key'] == $profile_page_key) {
            $page_info['name'] = $page_info['title'] = $lang['escort_my_profile'];
        }

        // modify bread crumbs
        foreach ($bread_crumbs as &$bread_crumb) {
            if ($profile_page_key && $bread_crumb['path'] == $pages[$profile_page_key]) {
                $bread_crumb['name'] = $lang['escort_my_profile'];
            } elseif ($bread_crumb['path'] == $pages['add_listing']) {
                $bread_crumb['name'] = $add_listing_alias_name;
            }
        }

        // assign updated menus
        $rlSmarty->assign('main_menu', $main_menu);
        $rlSmarty->assign('account_menu', $account_menu);
    }

    /**
     * @hook registrationBegin
     * @see _registrationBegin
     */
    public function hookRegistrationBegin()
    {
        $this->_registrationBegin();
    }

    /**
     * @hook apPhpRegistrationBegin
     * @since v4.4
     * @see _registrationBegin
     */
    public function hookApPhpRegistrationBegin()
    {
        $this->_registrationBegin();
    }

    /**
     * @hook apPhpAccountsValidate
     * @since v4.4
     */
    public function hookApPhpAccountsValidate()
    {
        global $account_types, $profile_data, $errors, $error_fields;

        $atype_id = (int) $profile_data['type'];
        $gender_id = (int) $profile_data['escort_gender'];

        if ($atype_id && $account_types[$atype_id]['Escort_Type'] == self::PERSONAL && !$gender_id) {
            $replace = array('{field}', '<b>"' . $GLOBALS['lang']['escort_gender'] . '"</b>');
            $errors[] = str_replace($replace[0], $replace[1], $GLOBALS['lang']['notice_select_empty']);
            $error_fields[] = 'profile[escort_gender]';
        }
    }

    /**
     * @hook apPhpAccountsPost
     * @since 4.4
     */
    public function hookApPhpAccountsPost()
    {
        $_POST['profile']['escort_gender'] = (int) $GLOBALS['account_info']['Escort_Gender'];
    }

    /**
     * @hook phpEditProfileBeforeUpdate
     * @param type &$data - account profile form data
     * @since 4.4
     */
    public function hookPhpEditProfileBeforeUpdate(&$data)
    {
        if ($_POST['profile']['escort_gender']) {
            $data['fields']['Escort_Gender'] = (int) $_POST['profile']['escort_gender'];
        }
    }

    /**
     * @since v4.4
     */
    private function _registrationBegin()
    {
        global $rlLang, $rlSmarty, $account_types, $rlDb;

        if (!USE_GENDER_FIELD) {
            return false;
        }

        $sql = "SELECT `ID`, `Key` FROM `" . RL_DBPREFIX . "listing_types`";
        $sql .= "WHERE `Escort_Type` = '" . self::SINGLE . "' AND `Status` = 'active'";
        $single_ltypes = $rlDb->getAll($sql, 'Key');

        if (!empty($single_ltypes)) {
            $single_ltypes = $rlLang->replaceLangKeys($single_ltypes, 'listing_types', 'name');

            if (!empty($account_types)) {
                $abilities = [];
                foreach ($account_types as $a_type) {
                    if (!empty($a_type['Abilities']) && is_string($a_type['Abilities'])) {
                        $abilities[$a_type['Key']] = explode(',', $a_type['Abilities']);
                    }
                }

                $rlSmarty->assign('escortAccountAbilities', $abilities);
            }
        }

        $rlSmarty->assign('single_ltypes', $single_ltypes);
    }

    /**
     * @hook phpRegistrationBeforeInsert
     * @param  array $data
     */
    public function hookPhpRegistrationBeforeInsert(&$data)
    {
        if (!USE_GENDER_FIELD) {
            return false;
        }
        $data['Escort_Gender'] = $_POST['profile']['escort_gender']
        ? (int) $_POST['profile']['escort_gender']
        : (int) $_SESSION['registration']['profile']['escort_gender'];
    }

    /**
     * @hook registrationDone
     */
    public function hookRegistrationDone()
    {
        global $account_types, $reg_steps, $rlAccount;

        $atype_id = (int) $_SESSION['registr_account_type'];

        if (!$atype_id) {
            return;
        }

        $atype = $account_types[$atype_id];
        $afields = $rlAccount->getFields($atype['Key']);

        if ($atype['Escort_Type'] == self::SINGLE || empty($afields)) {
            unset($reg_steps['account']);
        }
    }

    /**
     * @hook loginSql
     * @param  string $sql
     */
    public function hookLoginSql(&$sql)
    {
        $sql = str_replace("SELECT", "SELECT `T2`.`Escort_Type`, ", $sql);
    }

    /**
     * @hook phpLoginSaveSessionData
     */
    public function hookPhpLoginSaveSessionData()
    {
        global $rlDb, $reefless, $page_info;

        $profileID  = (int) $_SESSION['account']['Escort_Profile'];
        $accountID = (int) $_SESSION['account']['ID'];

        if (!$profileID || !$accountID) {
            return;
        }

        $sql = "SELECT `T1`.`Account_ID`, `T2`.`Type` FROM `{db_prefix}listings` AS `T1` ";
        $sql .= "LEFT JOIN `{db_prefix}categories` AS `T2` ON `T1`.`Category_ID` = `T2`.`ID` ";
        $sql .= "WHERE `T1`.`ID` = {$profileID} AND `T1`.`Status` <> 'trash' ";
        $sql .= "AND `T2`.`Status` <> 'trash' LIMIT 1";
        $info = $rlDb->getRow($sql);

        // Simulated login through Facebook Connect plugin
        if (!is_object($GLOBALS['rlListingTypes'])) {
            $reefless->loadClass('ListingTypes', null, false, true);
        }

        if (!empty($info['Type']) && (int) $info['Account_ID'] === $accountID) {
            $ltype = $GLOBALS['rlListingTypes']->types[$info['Type']];
            $_SESSION['account']['Escort_profile_page_key'] = $ltype['My_key'];

            /**
             * Account with single profile tries to create new second listing and login via quick registration.
             * Redirect him to page with already added listing and show message about one existed profile
             */
            if ($page_info['Controller'] === 'add_listing') {
                $this->redirectUserToHisProfile($ltype['My_key']);
            }
        }
        // Reset Escort_Profile to prevent some possible troubles
        else {
            $_SESSION['account']['Escort_Profile'] = 0;
            $rlDb->query("UPDATE `{db_prefix}accounts` SET `Escort_Profile` = 0 WHERE `ID` = {$accountID}");
        }
    }

    /**
     * @hook rlAccountGetAccountTypesFields
     * @param  array $fields - fields for select
     */
    public function hookRlAccountGetAccountTypesFields(&$fields)
    {
        $fields[] = 'Escort_Type';
    }

    /**
     * @hook addListingPostSimulation
     */
    public function hookAddListingPostSimulation(&$instance)
    {
        $this->availabilityPostSimulation($instance->listingData);
        $this->escortRatesPostSimulation($instance->listingID);
        $this->toursPostSimulation($instance->listingID);
    }

    /**
     * @hook addListingFormDataChecking
     * @since 4.8.1 - Added $instance parameter
     */
    public function hookAddListingFormDataChecking($instance)
    {
        $this->fieldsDinamicCheckForm($instance->formFields);
    }

    /**
     * @hook addListingBottom
     */
    public function hookAddListingBottom(&$instance)
    {
        global $account_info, $rlSmarty, $lang;

        $allowed_types     = &$rlSmarty->_tpl_vars['allowed_types'];
        $profile_listing_id = (int) $account_info['Escort_Profile'];

        // Redirect personal type user to my profile if he already created the
        // profile and there aren't other not personal listing types
        if (!$instance->listingID && $profile_listing_id && !$allowed_types) {
            $url = $GLOBALS['reefless']->getPageUrl($account_info['Escort_profile_page_key']);
            Flynax\Utils\Util::redirect($url);
        }

        // Get availability field data
        if ($instance->step == 'form' || ($instance->singleStep && $instance->step == 'category')) {
            $availability = $this->availabilityFormData();
            $rlSmarty->assign('availability', $availability);
        }

        $addMoreListing = $GLOBALS['page_info']['Key'];

        if ($instance->step == 'done' && $account_info['Escort_Type'] == self::PERSONAL) {
            $lang['add_one_more_listing'] = $lang['view_my_profile'];
            $addMoreListing = $account_info['Escort_profile_page_key'];
        }

        $GLOBALS['rlSmarty']->assign('addMoreListing', $addMoreListing);
    }

    /**
     * Remove all listings types from the `allowed_types` in PERSONAL account mode except current account gender
     *
     * @hook phpAddListingInitBeforeTypes
     * @since 4.8.1
     */
    public function hookPhpAddListingInitBeforeTypes(&$instance, &$allowedTypeKeys, &$pageInfo, &$accountInfo)
    {
        if (!defined('IS_LOGIN') || $accountInfo['Escort_Type'] != self::PERSONAL) {
            return;
        }

        if ($accountInfo['Escort_Profile']) {
            if ('category' === $instance->step && false === $instance->category) {
                $this->redirectUserToHisProfile($accountInfo['Escort_profile_page_key']);
            }

            $this->unsetGenderListingTypes($allowedTypeKeys, $accountInfo);
        } else {
            $this->unsetListingTypesExceptGender($allowedTypeKeys, $accountInfo);
        }
    }

    /**
     * Remove all listings types from the `allowed_types` in PERSONAL account mode except current account gender
     *
     * @hook phpEditListingInitBeforeTypes
     * @since 4.8.1
     */
    public function hookPhpEditListingInitBeforeTypes(&$instance, &$allowedTypeKeys, &$pageInfo, &$accountInfo)
    {
        if (!defined('IS_LOGIN') || $accountInfo['Escort_Type'] != self::PERSONAL) {
            return;
        }

        // Disable "category edit" module in "Edit Profile" mode
        if ($accountInfo['Escort_Profile'] == $instance->listingID) {
            $GLOBALS['rlSmarty']->assign('single_category_mode', true);
        }

        $this->unsetGenderListingTypes($allowedTypeKeys, $accountInfo);
    }

    /**
     * Unset all listing types except gender selected during the personal account registration
     *
     * @since 4.8.1
     *
     * @param array &$allowedTypeKeys - Allowed listing types keys to post a listing in
     * @param array &$accountInfo     - Account data
     */
    private function unsetListingTypesExceptGender(&$allowedTypeKeys, &$accountInfo)
    {
        $gender_type_id = USE_GENDER_FIELD ? (int) $accountInfo['Escort_Gender'] : 0;

        // Remove unmatched gender types
        if ($gender_type_id && $accountInfo['Escort_Type'] == self::PERSONAL) {
            foreach ($GLOBALS['rlListingTypes']->types as $type) {
                if ($type['ID'] != $gender_type_id) {
                    $index = array_search($type['Key'], $allowedTypeKeys);

                    if (false !== $index && isset($allowedTypeKeys[$index])) {
                        unset($allowedTypeKeys[$index]);
                    }
                }
            }
        }
    }

    /**
     * Unset all gender/personal listing type keys
     *
     * @since 4.8.1
     *
     * @param array &$allowedTypeKeys - Allowed listing types keys to post a listing in
     * @param array &$accountInfo     - Account data
     */
    private function unsetGenderListingTypes(&$allowedTypeKeys, &$accountInfo)
    {
        foreach ($GLOBALS['rlListingTypes']->types as $type) {
            if ($type['Escort_Type'] == self::SINGLE && $type['ID'] !== $accountInfo['Escort_Gender']) {
                $index = array_search($type['Key'], $allowedTypeKeys);

                if (false !== $index && isset($allowedTypeKeys[$index])) {
                    unset($allowedTypeKeys[$index]);
                }
            }
        }
    }

    /**
     * @hook editListingBottom
     * @since 4.6.0
     */
    public function hookEditListingBottom()
    {
        $availability = $this->availabilityFormData();
        $GLOBALS['rlSmarty']->assign('availability', $availability);
    }

    /**
     * @hook ajaxManageListingActionTop
     *
     * @param object &$instance     - manageListing class instance
     * @param string $action        - ajax action name
     * @param array  &$account_info - account data
     * @param array  &$data         - post data
     */
    public function hookAjaxManageListingActionTop(&$instance, $action, &$account_info, &$data)
    {
        if ($action != 'select_category') {
            return;
        }

        $availability = $this->availabilityFormData();
        $GLOBALS['rlSmarty']->assign('availability', $availability);
    }

    /**
     * @hook editListingPostSimulation
     */
    public function hookEditListingPostSimulation(&$instance)
    {
        $this->availabilityPostSimulation($instance->listingData);
        $this->escortRatesPostSimulation($instance->listingID);
        $this->toursPostSimulation($instance->listingID);
    }

    /**
     * @hook editListingDataChecking
     * @since 4.8.1 - Added $instance parameter
     */
    public function hookEditListingDataChecking($instance)
    {
        $this->fieldsDinamicCheckForm($instance->formFields);
    }

    /**
     * @hook listingCreateBeforeInsert
     *
     * @see rlListings::create
     */
    public function hookListingCreateBeforeInsert(&$listing)
    {
        $this->listingBeforeInsert($listing);
    }

    /**
     * @hook  listingBeforeEdit
     *
     * @since 4.7.2
     *
     * @param $listing - New listing information
     * @see   rlListings::edit
     */
    public function hookListingBeforeEdit(&$listing)
    {
        $this->listingBeforeInsert($listing);
    }

    /**
     * @hook phpAddListingQuickRegistrationValidate
     * @deprecated 4.5.2
     */
    public function hookPhpAddListingQuickRegistrationValidate()
    {}

    /**
     * @hook phpQuickRegistrationBeforeInsert
     * @param  array $account - new details
     */
    public function hookPhpQuickRegistrationBeforeInsert(&$account, &$listing_type_key)
    {
        $type = $GLOBALS['rlAccountTypes']->types[$account['Type']];

        if ($type['Escort_Type'] == self::PERSONAL) {
            $account['Escort_Gender'] = (int) $GLOBALS['rlListingTypes']->types[$listing_type_key]['ID'];
        }
    }

    /**
     * @hook afterListingCreate
     * @see _afterListingCreate
     */
    public function hookAfterListingCreate(&$instance)
    {
        $this->_afterListingCreate($instance);
    }

    /**
     * @hook afterListingUpdate
     * @see _afterListingCreate
     * @since 4.8.0
     */
    public function hookAfterListingUpdate(&$instance)
    {
        $this->_afterListingCreate($instance);
    }

    /**
     * @hook afterListingEdit
     * @see _afterListingCreate
     * @since 4.6.0
     */
    public function hookAfterListingEdit(&$instance)
    {
        $this->_afterListingCreate($instance);
    }

    /**
     * @hook apPhpListingsAfterAdd
     * @see _afterListingCreate
     * @since 4.4
     */
    public function hookApPhpListingsAfterAdd()
    {
        $this->updateEscortProfileField($GLOBALS['listing_id'], $GLOBALS['listing_type']);
        $this->updateEscortRatesTable($GLOBALS['listing_id'], $_POST['f']['escort_rates']);
        $this->updateToursTable($GLOBALS['listing_id'], $_POST['f']['escort_tours']);
    }

    /**
     * Special escort data handler
     * @since 4.4
     *
     * @param object $instance - class instance
     */
    public function _afterListingCreate(&$instance)
    {
        if ($instance->listingID) {
            $this->updateEscortProfileField($instance->listingID, $instance->listingType);
            $this->updateEscortRatesTable($instance->listingID, $_POST['f']['escort_rates']);
            $this->updateToursTable($instance->listingID, $_POST['f']['escort_tours']);
        }
    }

    /**
     * @hook apExtListingsUpdate
     */
    public function hookApExtListingsUpdate()
    {
        global $field, $id;

        if ($id && in_array($field, array('Status', 'Pay_date', 'Plan_ID'))) {
            $this->updateEscortProfileField($id);
        }
    }

    /**
     * Update Escort Profile
     *
     * @param type $listing_id
     */
    public function updateEscortProfileField($listing_id, $listing_type = null)
    {
        global $account_info, $rlDb;

        // AP fall back, to be reworked
        if (!$listing_type) {
            global $listing_type;
        }

        // prepare valid info
        if (defined('REALM') && REALM == 'admin') {
            // possible if called from grid (change status)
            if (!$listing_type) {
                $listing_type['Escort_Type'] = self::SINGLE;
            }
            // TODO: solution for mass actions [activate]
        }

        $listing_id = (int) $listing_id;
        $account_id = (int) $account_info['ID'];

        if (!$account_id || !$listing_id) {
            return false;
        }

        // update profile
        if ($account_info['Escort_Type'] == self::PERSONAL && $listing_type['Escort_Type'] == self::SINGLE) {
            $sql = "UPDATE `" . RL_DBPREFIX . "accounts` SET `Escort_Profile` = {$listing_id} ";
            $sql .= "WHERE `ID` = {$account_id} LIMIT 1";
            $rlDb->query($sql);

            // update session variables
            if (!defined('REALM')) {
                $_SESSION['account']['Escort_profile_page_key'] = $listing_type['My_key'];
                $account_info['Escort_profile_page_key'] = $listing_type['My_key'];
                $_SESSION['account']['Escort_Profile'] = $account_info['Escort_Profile'] = $listing_id;
            }
        }
    }

    /**
     * @hook phpGetProfileModifyField
     * @param  string $sql
     */
    public function hookPhpGetProfileModifyField(&$sql)
    {
        $sql .= ", `T2`.`Escort_Type` ";
    }

    /**
     * @hook listingDetailsTop
     */
    public function hookListingDetailsTop()
    {
        $this->formFieldsMergeWithListingData();
    }

    /**
     * @hook listingDetailsBottom
     */
    public function hookListingDetailsBottom()
    {
        global $seller_info, $listing_type, $tabs, $lang, $bread_crumbs, $listing_data;

        if ($seller_info['Escort_Type'] == self::PERSONAL && $listing_type['Escort_Type'] == self::SINGLE) {
            $tabs['listing']['name'] = $lang['profile_information'];
            unset($tabs['seller']);
        }

        if (false !== $this->isSingleCategoryMode($listing_data['Cat_parent_ID'], $listing_type['Key'])) {
            foreach ($bread_crumbs as $key => $entry) {
                if ($entry['category']) {
                    unset($bread_crumbs[$key]);
                    break;
                }
            }
        }
    }

    /**
     * @hook  phpListingsAjaxDeleteListing
     * @param array $info - Data of listing
     */
    public function hookPhpListingsAjaxDeleteListing($info)
    {
        $this->_deleteListingData($info);
    }

    /**
     * @hook  phpDeleteListingData
     * @param int $id - ID of listing
     * @since 4.5.2
     */
    public function hookPhpDeleteListingData($id)
    {
        $this->_deleteListingData($GLOBALS['rlListings']->getListing($id));
    }

    /**
     * Deleting rates/tours & updating data of single profile
     * @param  array $info - Data of listing
     * @since  4.5.2
     * @return boolean
     */
    public function _deleteListingData($info)
    {
        global $rlListingTypes, $account_info, $config, $rlAccount, $reefless, $rlDb;

        if (!$info) {
            return false;
        }

        $listing_id = (int) $info['ID'];
        $account_id = (int) $info['Account_ID'];
        $lkey       = $info['Listing_type'];
        $ltype      = $rlListingTypes->types[$lkey];

        $reefless->loadClass('Account');

        if (!$account_info && $rlAccount->isAdmin() && $account_id) {
            $account_info = $rlAccount->getProfile($account_id);
        }

        if ($rlAccount->isAdmin()) {
            $clear_data = $_GET['controller'] == 'listings' && $config['trash'] ? false : true;
        } else {
            $clear_data = $config['trash'] ? false : true;
        }

        // update personal profile
        if ($ltype['Escort_Type'] == self::SINGLE && $account_info['Escort_Type'] == self::PERSONAL && $clear_data) {
            unset(
                $account_info['Escort_Profile'],
                $account_info['Escort_profile_page_key'],
                $_SESSION['account']['Escort_profile_page_key'],
                $_SESSION['account']['Escort_Profile'],
                $_SESSION['add_listing'],
                $_SESSION['done']
            );

            $sql = "UPDATE `" . RL_DBPREFIX . "accounts` SET `Escort_Profile` = 0 ";
            $sql .= "WHERE `ID` = {$account_info['ID']} LIMIT 1";
            $rlDb->query($sql);
        }

        // clear rates and tours of listing
        if (!empty($listing_id) && $clear_data) {
            $rlDb->query("DELETE FROM `" . RL_DBPREFIX . "escort_rates` WHERE `Listing_ID` = {$listing_id}");
            $rlDb->query("DELETE FROM `" . RL_DBPREFIX . "escort_tours` WHERE `Listing_ID` = {$listing_id}");
        }

        return true;
    }

    /**
     * @hook myListingsSql
     * @param  string $sql
     * @param  string $type_key - listing type key
     */
    public function hookMyListingsSql(&$sql, &$type_key)
    {
        global $account_info, $rlListingTypes;

        $ltype = $rlListingTypes->types[$type_key];

        if ($ltype['Escort_Type'] == self::SINGLE && $account_info['Escort_Type'] == self::PERSONAL) {
            $sql = preg_replace('/LIMIT\s?\d+,\s?\d+/i', 'LIMIT 1', $sql);
        }
    }

    /**
     * @hook adaptValueBottom
     *
     * @since 4.7.1 - Added $lTypeKey parameter
     *
     * @param  string $value
     * @param  array  $field
     * @param  string $out
     * @param  string $lTypeKey - Key of listing type
     */
    public function hookAdaptValueBottom(&$value, &$field, &$out, $lTypeKey = '')
    {
        global $lang, $page_info;

        if ($field['Type'] == 'select' && $field['Key'] == 'age') {
            if (is_array($value)) {
                $out['from'] = date('Y') - $value['to'];
                $out['to'] = date('Y') - $value['from'];
            } else {
                $out = date('Y') - $value;
                $out = $out ?: 0;
            }
        } elseif ($field['Type'] == 'text' && $field['Key'] == 'availability') {
            $week_days = $this->availabilityGetDaysWeek();
            $time_range = $this->availabilityGetTimeRange();

            // saved search?
            if ($page_info['Key'] == 'saved_search') {
                $this->adaptAvailabilityForSavedSearch($value, $out, $week_days, $time_range);
            }
            // default state
            else {
                $out = array();
                foreach ($value as $entry) {
                    $from = isset($time_range[$entry['from']]) ? $time_range[$entry['from']] : $lang['not_available'];
                    $to = isset($time_range[$entry['to']]) ? $time_range[$entry['to']] : $lang['not_available'];

                    $out[] = array(
                        'day' => $entry['day'],
                        'title' => $week_days[$this->weekDaysMap[$entry['day']]]['title'],
                        'from' => $from,
                        'to' => $to,
                    );
                }

                if (defined('REALM') && REALM == 'admin') {
                    $this->_apAvailabilityFieldValue = $out;
                    $out = $lang['loading'];
                }
            }
        } elseif ($field['Type'] == 'text' && $field['Key'] == 'escort_tours') {
            $out = array();
            foreach ($value as $entry) {
                $out[] = array(
                    'location' => $entry['location'],
                    'latitude' => $entry['latitude'],
                    'longitude' => $entry['longitude'],
                    'place_id' => $entry['place_id'],
                    'from' => $entry['from'],
                    'to' => $entry['to'],
                );
            }

            if (defined('REALM') && REALM == 'admin') {
                $this->_apToursFieldValue = $out;
                $out = $lang['loading'];
            }
        } elseif ($field['Type'] == 'mixed' && $field['Key'] == 'escort_rates') {
            $out = array();

            foreach ($value as $entry) {
                if ((int) $entry['custom']) {
                    $title = $entry['key'];
                } else {
                    if ($field['Condition']) {
                        $title = $lang['data_formats+name+' . $entry['key']];
                    } else {
                        $title = $lang['listing_fields+name+' . $entry['key']];
                    }
                }

                $price = $GLOBALS['rlValid']->str2money(
                    $entry['price'],
                    $lTypeKey ? (bool) $GLOBALS['rlListingTypes']->types[$lTypeKey]['Show_cents'] : null
                );
                $currency = $lang['data_formats+name+' . $entry['currency']];

                $subtitle = $GLOBALS['config']['system_currency_position'] == 'before'
                ? $currency . ' ' . $price
                : $price . ' ' . $currency;

                $out[] = array(
                    'title' => $title,
                    'subtitle' => $subtitle,
                );
            }

            if (defined('REALM') && REALM == 'admin') {
                $this->_apEscortRatesFieldValue = $out;
                $out = $lang['loading'];
            }
        }
    }

    /**
     * adaptAvailabilityForSavedSearch
     *
     * @param type $value
     * @param type &$out
     * @param type $week_days
     * @param type $time_range
     */
    public function adaptAvailabilityForSavedSearch($value, &$out, $week_days, $time_range)
    {
        extract($value);
        $out = '';

        if ($day > 0 || $time > 0) {
            if ($day > 0) {
                $out = $week_days[$this->weekDaysMap[$day]]['title'];
            }

            if ($time > 0) {
                $out .= ($out ? ' - ' : '') . $time_range[$time];
            }
        } else {
            $out = $GLOBALS['lang']['any'];
        }
    }

    /**
     * @hook phpHomeSearchForms
     */
    public function hookPhpHomeSearchForms()
    {
        $this->sendAvailabilityFieldToSearchForm();
    }

    /**
     * @hook phpSearchBuildSearchTop
     *
     * @param array $fields - search form fields
     */
    public function hookPhpSearchBuildSearchTop()
    {
        $this->sendAvailabilityFieldToSearchForm();
    }

    /**
     * @hook listingsModifyWhereSearch
     *
     * @param string $sql - search query
     */
    public function hookListingsModifyWhereSearch(&$sql)
    {
        if (isset($_POST['availability'])) {
            $day = (int) $_POST['availability']['day'];
            $prev_day = $day - 1;
            $time = (int) $_POST['availability']['time'];

            if ($day > 0 && $time > 0) {
                $field = "`T1`.`availability_{$day}`";
                $prev_field = "`T1`.`availability_{$prev_day}`";

                $sql .= "AND (
                    ({$time} BETWEEN SUBSTRING({$field}, 1, 2) AND SUBSTRING({$field}, -2)) OR
                    ((SUBSTRING({$prev_field}, -2) <= SUBSTRING({$prev_field}, -2))
                        AND SUBSTRING({$prev_field}, -2) > {$time})
                )";
            } elseif ($day > 0) {
                $sql .= "AND `T1`.`availability_{$day}` <> 0 ";
            } elseif ($time > 0) {
                $sql .= "AND (";

                for ($day = 0; $day < 7; $day++) {
                    $field = "`T1`.`availability_{$day}`";
                    $sql .= "({$time} BETWEEN SUBSTRING({$field}, 1, 2) AND SUBSTRING({$field}, -2)) ";
                    $sql .= $day != 6 ? "OR " : ")";
                }
            }
        }

        // Modify sorting fields
        if (!isset($_SERVER['SHELL']) && is_object($GLOBALS['rlSmarty'])) {
            $sorting = $GLOBALS['rlSmarty']->get_template_vars('sorting');
            unset($sorting['availability']);
            $GLOBALS['rlSmarty']->assign('sorting', $sorting);
        }
    }

    /**
     * sendAvailabilityFieldToSearchForm
     */
    public function sendAvailabilityFieldToSearchForm()
    {
        if (is_object($GLOBALS['rlSmarty'])) {
            $this->_availabilityFormFieldValues = $this->availabilityFormData();
            $GLOBALS['rlSmarty']->assign('availability_search', $this->_availabilityFormFieldValues);
        }
    }

    /**
     * isSingleCategoryMode
     * @param  int  $category_id
     * @param  string  $ltype_key
     * @param  bool  $return_category
     * @return mixed
     */
    private function isSingleCategoryMode($category_id = 0, $ltype_key = false, $return_category = false)
    {
        if (!$ltype_key) {
            return false;
        }
        $categories = $GLOBALS['rlCategories']->getCategories($category_id, $ltype_key);

        if (count($categories) === 1) {
            if ($return_category === false) {
                return true;
            }
            reset($categories);

            $keys = array('title', 'des', 'meta_description', 'meta_keywords');
            $categories = $GLOBALS['rlLang']->replaceLangKeys($categories, 'categories', $keys);

            return current($categories);
        }
        // clear memory
        unset($categories);

        return false;
    }

    /**
     * @hook phpCommonFieldValuesAdaptationBottom
     *
     * @param array $fields - type values
     * @param string $table - table name
     * @param string $listing_type - listing type
     */
    public function hookPhpCommonFieldValuesAdaptationBottom(&$fields, &$table, &$listing_type)
    {
        if (isset($fields['age'])) {
            $fields['age']['Values'] = $this->getAgesList();
        } else {
            foreach ($fields as &$field) {
                if ($field['Key'] == 'age') {
                    $field['Values'] = $this->getAgesList();
                }
            }
        }
    }

    /**
     * @deprecated 4.9.0
     */
    public function hookMessagesBottom()
    {}

    /**
     * Get age's list
     */
    public function getAgesList()
    {
        $min_age = 18;
        $max_age = 60;
        $current = date('Y');
        $start = $current - $min_age;
        $end = $start - ($max_age - $min_age);
        $values = array();

        for ($date = $start; $date >= $end; $date--) {
            $values[] = array(
                'name' => $current - $date,
                'Key' => $date,
            );
        }
        return $values;
    }

    /**
     * Get Listing ID
     * @since 4.4.1
     */
    private function getListingID() // REMOVE TODO
    {
        return (defined('REALM') && REALM === 'admin')
            ? (int) $_GET['id']
            : (int) ($GLOBALS['listing']['ID'] ?: $_SESSION['add_listing']['listing_id']);
    }

    /**
     * Redirect personal user to page with his listing-profile
     *
     * @since 4.9.1
     *
     * @param  string $pageKey
     * @return void
     */
    private function redirectUserToHisProfile(string $pageKey): void
    {
        $GLOBALS['reefless']->loadClass('Notice');
        $GLOBALS['rlNotice']->saveNotice($GLOBALS['lang']['escort_profile_existst'], 'error');
        Util::redirect($GLOBALS['reefless']->getPageUrl($pageKey));
    }

    ///////////////// AP ////////////////

    /**
     * @hook apPhpListingTypesPost
     */
    public function hookApPhpListingTypesPost()
    {
        $_POST['escort_ltype'] = $GLOBALS['type_info']['Escort_Type'];
    }

    /**
     * @hook apTplListingTypesForm
     */
    public function hookApTplListingTypesForm()
    {
        global $lang;

        if ($_POST['escort_ltype'] == 'default') {
            $escort_ltype_default = 'checked="checked"';
        } elseif ($_POST['escort_ltype'] == self::SINGLE) {
            $escort_ltype_single = 'checked="checked"';
        } else {
            $escort_ltype_default = 'checked="checked"';
        }
        $single_value = self::SINGLE;

        echo <<<HTML
        <tr>
            <td class="name">{$lang['escort_ltype']}</td>
            <td class="field">
                <div style="float:left;">
                    <label>
                        <input {$escort_ltype_default} class="lang_add" type="radio"
                            name="escort_ltype" value="default" /> {$lang['escort_ltype_default']}</label>
                    <label>
                        <input {$escort_ltype_single} class="lang_add" type="radio"
                            name="escort_ltype" value="{$single_value}" /> {$lang['escort_ltype_single']}</label>
                </div>
                <div style="overflow:hidden;">
                    <div style="float:left;" class="field_description">&nbsp;</div>
                    <div style="overflow:hidden;">{$lang['escort_ltype_field_description']}</div>
                </div>
            </td>
        </tr>
HTML;
    }

    /**
     * @hook apPhpListingTypesBeforeAdd
     */
    public function hookApPhpListingTypesBeforeAdd()
    {
        $GLOBALS['data']['Escort_Type'] = $_POST['escort_ltype'];
    }

    /**
     * @hook apPhpListingTypesBeforeEdit
     */
    public function hookApPhpListingTypesBeforeEdit()
    {
        $GLOBALS['update_date']['fields']['Escort_Type'] = $_POST['escort_ltype'];
    }

    /**
     * @hook pPhpAccountTypesPost
     */
    public function hookApPhpAccountTypesPost()
    {
        $_POST['escort_atype'] = $GLOBALS['item_info']['Escort_Type'];
    }

    /**
     * @hook apTplAccountTypesForm
     */
    public function hookApTplAccountTypesForm()
    {
        global $lang, $rlListingTypes;

        if ($_POST['escort_atype'] == 'default') {
            $escort_atype_default = 'checked="checked"';
        } elseif ($_POST['escort_atype'] == self::PERSONAL) {
            $escort_atype_personal = 'checked="checked"';
        } else {
            $escort_atype_default = 'checked="checked"';
        }
        $personal_type = self::PERSONAL;

        echo <<<HTML
        <tr>
            <td class="name">{$lang['escort_atype']}</td>
            <td class="field">
                <label>
                    <input {$escort_atype_default} class="lang_add" type="radio"
                        name="escort_atype" value="default" /> {$lang['escort_atype_default']}</label>
                <label>
                    <input {$escort_atype_personal} class="lang_add" type="radio"
                        name="escort_atype" value="{$personal_type}" /> {$lang['escort_atype_personal']}</label>
                <span class="field_description">{$lang['escort_atype_field_description']}</span>
            </td>
        </tr>
HTML;

        // define all available listing type keys
        foreach ($rlListingTypes->types as $l_key => $l_type) {
            if ($l_type['Escort_Type']) {
                $l_types_keys = $l_types_keys ? $l_types_keys . ',' . $l_key : $l_key;
            }
        }

        echo <<<JS
        <script>
        var l_types_keys = '{$l_types_keys}';
        l_types_keys = l_types_keys.split(',');

        $(document).ready(function(){
            $('input[name="abilities[]"]').change(function(){
                profileTypeHandler();
            });

            profileTypeHandler();
        });

        /* show/hide Profile type field */
        var profileTypeHandler = function(){
            var selected_abilities = new Array();
            var profile_type_field = false;

            // collect selected abilities
            $('input[name="abilities[]"]').each(function(){
                if ($(this).prop('checked') === true) {
                    selected_abilities.push($(this).val());
                }
            });

            // find selected the add listing ability of any listing type
            for (var i = selected_abilities.length - 1; i >= 0; i--) {
                if (l_types_keys.indexOf(selected_abilities[i]) != -1) {
                    profile_type_field = true;
                    break;
                }
            }

            if (profile_type_field) {
                $('input[name="escort_atype"]').closest('tr').fadeIn();
            } else {
                $('input[name="escort_atype"]').closest('tr').fadeOut('fast');
            }
        }
        </script>
JS;
    }

    /**
     * @hook apTplAccountTypesGrid
     */
    public function hookApTplAccountTypesGrid()
    {
        $personal_type = self::PERSONAL;

        echo <<<JS
        var actionsColumn = accountTypesGrid.getInstance().columns[5];
        if (actionsColumn != undefined && actionsColumn.header == lang['ext_actions']) {
            actionsColumn.renderer = function(data, ext, row) {
                var out = "<center>";

                if (rights[cKey].indexOf('edit') >= 0) {
                    if (row.data.Key != 'visitor' && row.json.Escort_Type != '{$personal_type}') {
                        out += '<img onclick="flynax.extModal(this, \''+ data +'\');"';
                        out += 'class="build" ext:qtip="'+ lang['ext_build'] +'"';
                        out += 'src="'+rlUrlHome+'img/blank.gif" />';
                    }
                    out += "<a href='"+ rlUrlHome +"index.php?controller="+ controller +"&action=edit";
                    out += "&type="+ data +"'><img class='edit' ext:qtip='"+ lang['ext_edit'] +"' ";
                    out += "src='"+ rlUrlHome +"img/blank.gif' /></a>";
                }

                if (rights[cKey].indexOf('delete') >= 0 && row.data.Key != 'visitor') {
                    out += "<img class='remove' ext:qtip='"+ lang['ext_delete'] +"' ";
                    out += "src='"+ rlUrlHome +"img/blank.gif' ";
                    out += "onclick='xajax_preAccountTypeDelete(\""+ row.data.Key +"\")' />";
                }
                out += "</center>";

                return out;
            }
        }
JS;
    }

    /**
     * @hook apPhpAccountTypesBeforeAdd
     */
    public function hookApPhpAccountTypesBeforeAdd()
    {
        $GLOBALS['data']['Escort_Type'] = $_POST['escort_atype'];
    }

    /**
     * @hook apPhpAccountTypesBeforeEdit
     */
    public function hookApPhpAccountTypesBeforeEdit()
    {
        $GLOBALS['update_date']['fields']['Escort_Type'] = $_POST['escort_atype'];
    }

    /**
     * @hook apPhpAccountTypesBuildSwitch
     */
    public function hookApPhpAccountTypesBuildSwitch()
    {
        global $type_key, $errors, $sError, $lang, $rlDb;

        $escort_type = $rlDb->getOne('Escort_Type', "`Key` = '{$type_key}'", 'account_types');

        if ($escort_type == self::PERSONAL) {
            $errors[] = $lang['escort_atype_deny_build_personal_error'];
            $sError = true;
        }
    }

    /**
     * @hook apPhpAccountTypesBeforeRedirect
     */
    public function hookApPhpAccountTypesBeforeRedirect()
    {
        global $data, $aUrl;

        if (isset($_POST['submit']) && $_GET['action'] == 'add' && $data['Escort_Type'] == self::PERSONAL) {
            unset($aUrl['request'], $aUrl['key']);
        }
    }

    /**
     * @hook apTplContentBottom
     */
    public function hookApTplContentBottom()
    {
        global $config, $lang, $controller, $seller_info;

        switch ($controller) {
            case 'search_forms':
            case 'categories':
                if ($_GET['action'] === 'build') {
                    echo <<<HTML
                    <script type="text/javascript">
                        var field_selectors;
                        field_selectors  = 'div#field_{$this->availabilityFieldId} span.b_field_type,';
                        field_selectors += 'div#field_{$this->escortRatesFieldId} span.b_field_type,';
                        field_selectors += 'div#field_{$this->toursFieldId} span.b_field_type';
                        $(field_selectors).html("{$lang['field_type']}: ({$lang['system']})");
                    </script>
HTML;
                }
                break;

            case 'listing_fields':
                if ($_GET['action'] == 'edit') {
                    if ($_GET['field'] == 'availability') {
                        echo <<<HTML
                        <script type="text/javascript">
                            $('form > table:first tr:eq(2)').addClass('field_remove');
                            $('form > table:first tr:eq(4)').addClass('field_remove');
                            $('form > table:first tr:eq(10)').addClass('field_remove');
                            $('div#additional_options').remove();
                            $('.field_remove').remove();

                            // predefine vars
                            var cs_12 = ({$config['clock_system']} == '12');
                            var cs_24 = ({$config['clock_system']} == '24');
                            var fd_0  = ({$config['first_day']} == '0');
                            var fd_1  = ({$config['first_day']} == '1');

                            // modify form
                            $('form').append($('<input/>', {'type':'hidden', 'name':'type', 'value':'text'}));

                            var cell_clock_system = $('<tr/>').append(
                                $('<td/>', {'class':'name', 'text':'{$lang['clock_system']}'}),
                                $('<td/>').append(
                                    $('<label/>', {'text':' {$lang['clock_system_12h']}'}).prepend(
                                        $('<input/>', {'type':'radio', 'name':'clock_system', 'value':'12', 'checked':cs_12})
                                    ),
                                    $('<label/>', {'text':' {$lang['clock_system_24h']}'}).prepend(
                                        $('<input/>', {'type':'radio', 'name':'clock_system', 'value':'24', 'checked':cs_24})
                                    )
                                )
                            );

                            var cell_day_week = $('<tr/>').append(
                                $('<td/>', {'class':'name', 'text':'{$lang['first_day']}'}),
                                $('<td/>').append(
                                    $('<label/>', {'text':' {$lang['day_week_0']}'}).prepend(
                                        $('<input/>', {'type':'radio', 'name':'first_day', 'value':'0', 'checked':fd_0})
                                    ),
                                    $('<label/>', {'text':' {$lang['day_week_1']}'}).prepend(
                                        $('<input/>', {'type':'radio', 'name':'first_day', 'value':'1', 'checked':fd_1})
                                    )
                                )
                            );

                            $('form > table:first tr:eq(1)').after(cell_clock_system);
                            $('form > table:first tr:eq(1)').after(cell_day_week);
                        </script>
HTML;
                    } elseif ($_GET['field'] == 'escort_rates') {
                        echo <<<HTML
                        <script type="text/javascript">
                            $('form > table:first tr:eq(4)').addClass('field_remove');
                            $('form > table:first tr:eq(10)').addClass('field_remove');
                            $('div#additional_options > #field_mixed table:first tr:eq(1)').addClass('field_remove');
                            $('div#additional_options > #field_mixed table:first tr:eq(2)').addClass('field_remove');
                            $('.field_remove').remove();
                            // modify form
                            $('form').append($('<input/>', {'type':'hidden', 'name':'type', 'value':'mixed'}));
                        </script>
HTML;
                    } elseif ($_GET['field'] == 'escort_tours') {
                        echo <<<HTML
                        <script type="text/javascript">
                            $('form > table:first tr:eq(4)').addClass('field_remove');
                            $('form > table:first tr:eq(10)').addClass('field_remove');
                            $('#additional_options').addClass('field_remove');
                            $('.field_remove').remove();
                            // modify form
                            $('form').append($('<input/>', {'type':'hidden', 'name':'type', 'value':'text'}));
                        </script>
HTML;
                    }
                }
                break;

            case 'listings':
            case 'accounts':
                switch ($_GET['action']) {
                    case 'add':
                    case 'edit':
                        if ($controller === 'listings') {
                            global $rlSmarty;

                            $availability = $this->availabilityFormData();
                            $rlSmarty->assign('availability', $availability);

                            $listing_id = $this->getListingID();

                            $this->escortRatesPostSimulation($listing_id);
                            $this->toursPostSimulation($listing_id);

                            // display availability & rates & tours field
                            $tpl_path = RL_ADMIN . 'tpl' . RL_DS . 'blocks' . RL_DS;
                            $availability_tpl = $tpl_path . 'availability_field.tpl';
                            $escort_rates_tpl = $tpl_path . 'escort_rates_field.tpl';
                            $escort_tours_tpl = $tpl_path . "escort_tours_field.tpl";

                            $rlSmarty->display($availability_tpl);
                            $rlSmarty->display($escort_rates_tpl);
                            $rlSmarty->display($escort_tours_tpl);

                            echo <<<HTML
                            <script type="text/javascript">
                                if ($('#group_availability').length > 0) {
                                    $('#group_availability').html('');
                                    $('#availability_field').appendTo($('#group_availability'));
                                    $('#availability_field').show();
                                }
                                if ($('#group_escort_rates').length > 0) {
                                    $('#group_escort_rates').html('');
                                    $('#esf-rates-master-container').appendTo($('#group_escort_rates'));
                                    $('#esf-rates-add-field-container').appendTo($('#group_escort_rates'));
                                    $('#esf-rates-master-container,#esf-rates-add-field-container').show();
                                }
                                if ($('#group_escort_tours').length > 0) {
                                    $('#group_escort_tours').html('');
                                    $('#esf-tours-master-container').appendTo($('#group_escort_tours'));
                                    $('#esf-tours-add-field-container').appendTo($('#group_escort_tours'));
                                    $('#esf-tours-master-container,#esf-tours-add-field-container').show();
                                }
                            </script>
HTML;
                        }
                        break;

                    case 'view':
                        if ($controller === 'listings'
                            || ($controller === 'accounts' && $seller_info['Type'] == self::PERSONAL)
                        ) {
                            /* availability field */
                            $html = '<table class="list hide" id="availability_field">';
                            foreach ($this->_apAvailabilityFieldValue as $availability) {
                                $html .= '
                                    <tr id="df_field_availability_' . $availability['day'] . '">
                                        <td class="name">' . $availability['title'] . ':</td>
                                        <td class="value">' . $availability['from'] . ' - ' . $availability['to'] . '</td>
                                    </tr>
                                ';
                            }
                            echo $html .= '</table>';

                            echo <<<HTML
                            <script type="text/javascript">
                                $('tr#df_field_availability').html($('<td/>', {'colspan':'2'}));
                                $('table#availability_field').appendTo($('tr#df_field_availability td')).removeClass('hide');
                            </script>
HTML;
                            /* availability field end */

                            /* escort rates field */
                            $html = '<table class="list hide" id="escort_rates_field">';
                            foreach ($this->_apEscortRatesFieldValue as $rate) {
                                $html .= '
                                    <tr>
                                        <td class="name">' . $rate['title'] . ':</td>
                                        <td class="value">' . $rate['subtitle'] . '</td>
                                    </tr>
                                ';
                            }
                            echo $html .= '</table>';

                            echo <<<HTML
                            <script type="text/javascript">
                                $('tr#df_field_escort_rates').html($('<td/>', {'colspan':'2'}));
                                $('table#escort_rates_field').appendTo($('tr#df_field_escort_rates td')).removeClass('hide');
                            </script>
HTML;
                            /* escort rates field end */

                            /* tours field */
                            $html = '<table class="list hide" id="tours_field">';
                            foreach ($this->_apToursFieldValue as $index => $tour) {
                                $html .= '
                                    <tr>
                                        <td class="name">' . $lang['listing_fields+name+escort_tours'] . ' ' . ($index + 1) . ':</td>
                                        <td class="value">'
                                . date(str_replace('b', 'M', str_replace('%', '', RL_DATE_FORMAT)), strtotime($tour['from']))
                                . ' - '
                                . date(str_replace('b', 'M', str_replace('%', '', RL_DATE_FORMAT)), strtotime($tour['to']))
                                    . '<span style="font-weight: 600; display: block;">' . $tour['location'] . '</span>'
                                    . '</td>
                                    </tr>
                                ';
                            }
                            echo $html .= '</table>';

                            echo <<<HTML
                            <script type="text/javascript">
                                $('tr#df_field_escort_tours').html($('<td/>', {'colspan':'2'}));
                                $('table#tours_field').appendTo($('tr#df_field_escort_tours td')).removeClass('hide');
                            </script>
HTML;
                            /* tours field end */
                        }
                        break;
                }

                if ($controller === 'accounts' && in_array($_GET['action'], ['add', 'edit'])) {
                    echo '<script type="text/javascript" src="'
                        . RL_URL_HOME
                        . ADMIN
                        . "/js/gender.js?rev={$config['static_files_revision']}\"></script>";
                }
                break;
        }
    }

    /**
     * @hook apExtListingFieldsData
     */
    public function hookApExtListingFieldsData()
    {
        foreach ($GLOBALS['data'] as $key => $value) {
            if (in_array($value['Key'], array('availability', 'escort_rates', 'escort_tours'))) {
                $GLOBALS['data'][$key]['Type'] = $GLOBALS['lang']['system'];
            }
        }
    }

    /**
     * @hook apPhpListingsPost
     */
    public function hookApPhpListingsPost()
    {
        $this->availabilityPostSimulation($GLOBALS['listing']);
    }

    /**
     * @hook apPhpListingsValidate
     */
    public function hookApPhpListingsValidate()
    {
        $this->fieldsDinamicCheckForm();
    }

    /**
     * @hook apListingCreateBeforeInsert
     *
     * @param array $listing - listing data
     */
    public function hookApListingCreateBeforeInsert(&$listing)
    {
        $this->listingBeforeInsert($listing);
    }

    /**
     * @hook apListingEditBeforeInsert
     *
     * @param array $listing - listing data
     */
    public function hookApListingEditBeforeInsert(&$listing)
    {
        $this->listingBeforeInsert($listing);
    }

    /**
     * @hook apListingDetailsTop
     */
    public function hookApListingDetailsTop()
    {
        $this->formFieldsMergeWithListingData();
    }

    /**
     * @hook apPhpListingFieldsBeforeEdit
     */
    public function hookApPhpListingFieldsBeforeEdit()
    {
        global $f_type, $e_key, $controller, $lang, $rlCache, $rlNotice, $rlConfig, $reefless, $rlDb;

        if ($f_type == 'text' && $e_key == 'availability') {
            // edit field information
            $info = array(
                'where' => array('Key' => 'availability'),
                'fields' => array(
                    'Map' => (int) $_POST['map'],
                    'Status' => $_POST['status'],
                    'Required' => (int) $_POST['required'],
                    'Add_page' => empty($_POST['add_page']) ? 0 : 1,
                    'Details_page' => empty($_POST['details_page']) ? 0 : 1,
                ),
            );
            $field_updated = $rlDb->updateOne($info, 'listing_fields');

            if ($field_updated) {
                // update custom configs
                $rlConfig->setConfig('clock_system', (int) $_POST['clock_system']);
                $rlConfig->setConfig('first_day', (int) $_POST['first_day']);

                // prepare names update/insert
                $update_phrases = $insert_phrases = array();

                foreach ($GLOBALS['allLangs'] as $lang_item) {
                    if ($rlDb->getOne(
                        'ID',
                        "`Key` = 'listing_fields+name+{$e_key}' AND `Code` = '{$lang_item['Code']}'",
                        'lang_keys')
                    ) {
                        // edit names
                        $update_phrases[] = array(
                            'fields' => array(
                                'Value' => $_POST['name'][$lang_item['Code']]
                            ),
                            'where' => array(
                                'Code' => $lang_item['Code'],
                                'Key' => 'listing_fields+name+' . $e_key
                            )
                        );
                    } else {
                        // insert names
                        $insert_phrases[] = array(
                            'Code' => $lang_item['Code'],
                            'Module' => 'common',
                            'Key' => 'listing_fields+name+' . $e_key,
                            'Value' => $_POST['name'][$lang_item['Code']]
                        );
                    }
                }

                // insert new names
                if ($insert_phrases) {
                    $rlDb->insert($insert_phrases, 'lang_keys');
                }

                // update exist names
                if ($update_phrases) {
                    $rlDb->update($update_phrases, 'lang_keys');
                }

                // update cache
                $rlCache->updateForms();
            } else {
                $GLOBALS['rlDebug']->logger("Can't update availability field (MYSQL QUERY FAIL)");
            }

            $reefless->loadClass('Notice');
            $rlNotice->saveNotice($lang['field_edited']);
            $reefless->redirect(array('controller' => $controller));
        }
    }

    /**
     * @hook apPhpSearchFormsBuild
     */
    public function hookApPhpSearchFormsBuild()
    {
        $this->hideEscortRatesFieldInBuilders();
    }

    /**
     * @hook apPhpCategoriesBottom
     */
    public function hookApPhpCategoriesBottom()
    {
        $this->hideEscortRatesFieldInBuilders();
    }

    /**
     * Hide escort rates field in builders
     */
    private function hideEscortRatesFieldInBuilders()
    {
        global $fields, $controller;

        if ($controller == 'categories' && $_GET['form'] == 'submit_form') {
            return;
        }

        foreach ($fields as $index => $field) {
            if (in_array($field['ID'], array($this->escortRatesFieldId, $this->toursFieldId))) {
                unset($fields[$index]);
            }
        }
    }

    /**
     * Get availability form data
     */
    public function availabilityFormData()
    {
        $availability = array(
            'days' => $this->availabilityGetDaysWeek(),
            'time_range' => $this->availabilityGetTimeRange(),
        );
        return $availability;
    }

    /**
     * availabilityPostSimulation
     */
    public function availabilityPostSimulation($listing_data)
    {
        for ($day = 0; $day < 7; $day++) {
            $week_day = $listing_data['availability_' . $day];

            if (!empty($week_day)) {
                $_POST['f']['availability_' . $day]['from'] = substr($week_day, 0, 2);
                $_POST['f']['availability_' . $day]['to'] = substr($week_day, 2, 2);
            }
        }
    }

    /**
     * escortRatesPostSimulation
     * @since 4.4
     */
    public function escortRatesPostSimulation($listing_id)
    {
        if (!$listing_id) {
            return;
        }

        $escort_rates = $this->getRates($listing_id);

        if (!empty($escort_rates)) {
            foreach ($escort_rates as $index => $entry) {
                list($price, $currency) = explode('|', $entry['Price'], 2);
                $custom = (int) $entry['Custom'];

                $_POST['f']['escort_rates'][$index] = array(
                    'rate' => $custom ? '*cust0m*' : $entry['Rate'],
                    'custom_rate' => $custom ? $entry['Rate'] : '',
                    'currency' => $currency,
                    'price' => $price,
                );
            }
        }
    }

    /**
     * toursPostSimulation
     * @since 4.4.1
     */
    public function toursPostSimulation($listing_id)
    {
        if (!$listing_id) {
            return;
        }

        $_POST['f']['escort_tours'] = [];
        $tours = $this->getTours($listing_id);

        if (!empty($tours)) {
            foreach ($tours as $index => $tour) {
                $_POST['f']['escort_tours'][$index] = array(
                    'location' => $tour['Location'],
                    'latitude' => $tour['Latitude'],
                    'longitude' => $tour['Longitude'],
                    'place_id' => $tour['Place_ID'],
                    'from' => $tour['From'],
                    'to' => $tour['To'],
                );
            }
        }
    }

    /**
     * Handler for checking escort system fields (rates, tours, availability)
     *
     * @since 4.8.1 - Added $form parameter
     * @since 4.4
     */
    public function fieldsDinamicCheckForm($form = [])
    {
        global $errors, $error_fields, $lang;

        $form_data = $_POST['f'];
        $form      = $form ?: $GLOBALS['form'];

        if ($form['availability'] || $form['escort_rates'] || $form['escort_tours']) {
            $availabilityField    = $form['availability'] && $form['availability']['Fields'] ? reset($form['availability']['Fields']) : [];
            $availabilityRequired = (int) $availabilityField['Required'];

            $rateField     = $form['escort_rates'] && $form['escort_rates']['Fields'] ? reset($form['escort_rates']['Fields']) : [];
            $ratesRequired = (int) $rateField['Required'];

            $toursField    = $form['escort_tours'] && $form['escort_tours']['Fields'] ? reset($form['escort_tours']['Fields']) : [];
            $toursRequired = (int) $toursField['Required'];
        } else {
            foreach ($form as $field) {
                switch ($field['Key']) {
                    case 'availability':
                        $availabilityField    = $field;
                        $availabilityRequired = (int) $availabilityField['Required'];
                        break;

                    case 'escort_rates':
                        $rateField     = $field;
                        $ratesRequired = (int) $rateField['Required'];
                        break;

                    case 'escort_tours':
                        $toursField    = $field;
                        $toursRequired = (int) $toursField['Required'];
                        break;
                }
            }
        }

        $availabilityMissing = str_replace(
            '{field}',
            '<span class="field_error">"' . $lang['listing_fields+name+availability'] . '"</span>',
            $lang['notice_field_empty']
        );

        $ratesMissing = str_replace(
            '{field}',
            '<span class="field_error">"' . $lang['listing_fields+name+escort_rates'] . '"</span>',
            $lang['notice_field_empty']
        );

        $toursMissing = str_replace(
            '{field}',
            '<span class="field_error">"' . $lang['listing_fields+name+escort_tours'] . '"</span>',
            $lang['notice_field_empty']
        );

        // Erase system errors
        if ($ratesRequired || $availabilityRequired || $toursRequired) {
            foreach ($errors as $errorKey => $error) {
                if (in_array($error, [$availabilityMissing, $ratesMissing, $toursMissing])) {
                    unset($errors[$errorKey]);

                    if (is_array($error_fields)) {
                        foreach ($error_fields as $errorFieldKey => $errorField) {
                            if (in_array(
                                $errorField,
                                ['f[escort_rates][value]', 'f[escort_rates]', 'f[escort_tours]']
                            )) {
                                unset($error_fields[$errorFieldKey]);
                            }
                        }
                    } else {
                        $error_fields = strtr(
                            $error_fields,
                            [
                                'f[escort_rates][value],' => '',
                                'f[escort_rates],'        => '',
                                'f[escort_tours],'        => '',
                            ]
                        );
                    }
                }
            }
        }

        // Check "availability" field
        $av_error_trigger   = false;
        $countNotFilledDays = 0;
        for ($day = 0; $day < 7; $day++) {
            $av_from = (int) $_POST['f']['availability_' . $day]['from'];
            $av_to = (int) $_POST['f']['availability_' . $day]['to'];

            if ($av_from > 0 && $av_to < 0
                || $av_from < 0 && $av_to > 0
            ) {
                $av_error_trigger = true;
                $error_fields .= $av_from > 0 && $av_to < 0
                ? "f[availability_{$day}][to],"
                : "f[availability_{$day}][from],";
            } elseif ($av_from < 0 && $av_to < 0) {
                $countNotFilledDays++;
            }
        }

        if ($av_error_trigger || ($availabilityRequired && $countNotFilledDays === 7)) {
            $errors['escort_availability'] = $availabilityMissing;
        }

        // Check "escort rates" field
        if (!empty($form_data['escort_rates'])) {
            $errors_trigger = false;

            foreach ($form_data['escort_rates'] as $index => $entry) {
                if ($entry['rate'] == "-1") {
                    $error_fields .= "f[escort_rates][{$index}][rate],";
                    $errors_trigger = true;
                }

                if (empty($entry['price'])) {
                    $error_fields .= "f[escort_rates][{$index}][price],";
                    $errors_trigger = true;
                }
                if ($entry['rate'] == '*cust0m*' && empty($entry['custom_rate'])) {
                    $error_fields .= "f[escort_rates][{$index}][custom_rate],";
                    $errors_trigger = true;
                }
            }

            if ($errors_trigger) {
                $errors['escort_rates'] = $ratesMissing;
            }
        } elseif (empty($form_data['escort_rates']) && $ratesRequired) {
            $errors['escort_rates'] = $ratesMissing;
        }

        // Check "tours" field
        if (!empty($form_data['escort_tours'])) {
            $errors_trigger = false;

            foreach ($form_data['escort_tours'] as $index => $tour) {
                // location is empty
                if (empty($tour['location'])) {
                    $error_fields .= "f[escort_tours][{$index}][location],";
                    $errors_trigger = true;
                }

                // date "from" is empty
                if (empty($tour['from'])) {
                    $error_fields .= "f[escort_tours][{$index}][from],";
                    $errors_trigger = true;
                }

                // date "from" is empty
                if (empty($tour['to'])) {
                    $error_fields .= "f[escort_tours][{$index}][to],";
                    $errors_trigger = true;
                }
            }

            if ($errors_trigger) {
                $errors['escort_tours'] = $toursMissing;
            }
        } elseif (empty($form_data['escort_tours']) && $toursRequired) {
            $errors['escort_tours'] = $toursMissing;
        }
    }

    /**
     * formFieldsBeforeInsert
     * @param array $listing - listing info
     * @since 4.4
     */
    public function listingBeforeInsert(&$listing)
    {
        $is_update = array_key_exists('fields', $listing);

        // availability field
        for ($day = 0; $day < 7; $day++) {
            $av_from = (int) $_POST['f']['availability_' . $day]['from'];
            $av_to = (int) $_POST['f']['availability_' . $day]['to'];

            if ($av_from && $av_to) {
                $availability = (int) ($av_from > 0 ? ($av_from . $av_to) : 0);

                // update process
                if ($is_update) {
                    $listing['fields']['availability_' . $day] = $availability;
                }
                // a new listing process
                else {
                    $listing['availability_' . $day] = $availability;
                }
            }
        }

        // escort rates and tours fields
        if ($is_update) {
            $this->updateEscortRatesTable($listing['where']['ID'], $_POST['f']['escort_rates']);
            $this->updateToursTable($listing['where']['ID'], $_POST['f']['escort_tours']);

            // clean tour field in listing
            $listing['fields']['escort_tours'] = '';
        } else {
            // clean tour field in listing
            $listing['escort_tours'] = '';
        }
    }

    /**
     * updateEscortRatesTable
     * @since 4.4
     */
    private function updateEscortRatesTable($listing_id = false, $rates = array())
    {
        global $rlDb;

        if (!(int) $listing_id) {
            return false;
        }

        // clear all oldest rates
        $sql = "DELETE FROM `" . RL_DBPREFIX . "escort_rates` ";
        $sql .= "WHERE `Listing_ID` = " . $listing_id;
        $rlDb->query($sql);

        if (!empty($rates)) {
            $escort_rates = [];
            foreach ($rates as $entry) {
                $custom_rate = ($entry['rate'] == '*cust0m*');
                $rate_value = $custom_rate
                ? $entry['custom_rate']
                : $entry['rate'];

                $escort_rates[] = array(
                    'Listing_ID' => $listing_id,
                    'Rate' => $rate_value,
                    'Price' => $entry['price'] . '|' . $entry['currency'],
                    'Custom' => $custom_rate ? 1 : 0,
                );
            }

            $rlDb->insert($escort_rates, 'escort_rates');
        }
    }

    /**
     * updateToursTable
     * @since 4.4.1
     */
    private function updateToursTable($listing_id = 0, $tours = array())
    {
        global $rlDb;

        $listing_id = (int) $listing_id;

        if ($listing_id === 0) {
            return;
        }

        // clear all oldest tours
        $sql = "DELETE FROM `" . RL_DBPREFIX . "escort_tours` ";
        $sql .= "WHERE `Listing_ID` = " . $listing_id;
        $rlDb->query($sql);

        if (!empty($tours)) {
            $insert = [];
            foreach ($tours as $tour) {
                $insert[] = array(
                    'Listing_ID' => $listing_id,
                    'Location' => $tour['location'],
                    'Latitude' => $tour['latitude'],
                    'Longitude' => $tour['longitude'],
                    'Place_ID' => $tour['place_id'],
                    'From' => $tour['from'],
                    'To' => $tour['to'],
                );
            }

            $rlDb->insert($insert, 'escort_tours');
        }

        $rlDb->query("UPDATE `" . RL_DBPREFIX . "listings` SET `escort_tours` = '' WHERE `ID` = " . $listing_id);
    }

    /**
     * formFieldsMergeWithListingData
     * @since 4.4
     */
    public function formFieldsMergeWithListingData()
    {
        global $listing_data;

        // prepare availability field
        $listing_data['availability'] = array();
        $week_days = $this->availabilityGetDaysWeek();

        foreach ($week_days as $entry) {
            $day = (int) $entry['day'];
            $week_day = $listing_data['availability_' . $day];

            if (!empty($week_day)) {
                $listing_data['availability'][$day] = array(
                    'day' => $day,
                    'from' => (int) substr($week_day, 0, 2),
                    'to' => (int) substr($week_day, 2, 2),
                );
            }
        }

        $listing_id = (int) $listing_data['ID'];

        // prepare escort rates field
        $listing_data['escort_rates'] = array();
        $escort_rates = $this->getRates($listing_id);

        if (!empty($escort_rates)) {
            foreach ($escort_rates as $index => $entry) {
                list($price, $currency) = explode('|', $entry['Price'], 2);

                $listing_data['escort_rates'][$index] = array(
                    'key' => $entry['Rate'],
                    'price' => $price,
                    'currency' => $currency,
                    'custom' => (int) $entry['Custom'],
                );
            }
        }

        // prepare tours field
        $listing_data['escort_tours'] = array();
        $tours = $this->getTours($listing_id);

        if (!empty($tours)) {
            foreach ($tours as $index => $tour) {
                $listing_data['escort_tours'][$index] = array(
                    'location' => $tour['Location'],
                    'latitude' => $tour['Latitude'],
                    'longitude' => $tour['Longitude'],
                    'place_id' => $tour['Place_ID'],
                    'from' => $tour['From'],
                    'to' => $tour['To'],
                );
            }
        }
    }

    /**
     * availabilityGetTimeRange
     */
    public function availabilityGetDaysWeek()
    {
        global $lang, $config;

        $days_week = array();
        $first_day = (int) $config['first_day'];

        for ($day = 0; $day < 7; $day++) {
            if (($first_day === 0 && $day == 0) || ($first_day === 1 && $day == 6)) {
                $days_week[] = array(
                    'day' => 0,
                    'title' => $lang['day_week_0'],
                );
                $this->weekDaysMap[0] = $day;
            } else {
                $eu_day = ($first_day === 1) ? $day + 1 : $day;
                $days_week[] = array(
                    'day' => $eu_day,
                    'title' => $lang['day_week_' . $eu_day],
                );
                $this->weekDaysMap[$eu_day] = $day;
            }
        }
        return $days_week;
    }

    /**
     * availabilityGetTimeRange
     */
    public function availabilityGetTimeRange()
    {
        global $config, $lang;

        $clock_system = (int) $config['clock_system'];
        $clock_system = $clock_system ?: 12; // set by default 12h

        $hour = ($clock_system == 12) ? 12 : 0;
        $time_range = array();

        for ($index = 10; $index <= 57; $index++) {
            $hour_st = $hour < 10 ? "0{$hour}" : $hour;
            $minute = ($index % 2 == 0) ? '00' : '30';
            $time_value = "{$hour_st}:{$minute}";

            if ($clock_system == 12) {
                $time_value .= " ";
                $time_value .= ($index < 34) ? $lang['time_f12_am'] : $lang['time_f12_pm'];
            }

            if ($index == 10) {
                $time_value = $lang['time_midnight'];
            } elseif ($index == 34) {
                $time_value = $lang['time_noon'];
            }

            $time_range[$index] = $time_value;

            if (($index == 11 || $index == 35) && $clock_system == 12) {
                $hour = 1;
            } elseif ($index == 34) {
                $hour = 12;
            } elseif ($index % 2 != 0) {
                $hour++;
            }
        }
        return $time_range;
    }

    /**
     * @hook apPhpAccountsAfterView
     * @since v4.5.0
     */
    public function hookApPhpAccountsAfterView()
    {
        global $lang, $tabs, $seller_info, $listing_data, $rlSmarty, $rlListings, $l_youtube_thumbnail_hq, $reefless, $rlDb;

        // update content for Personal accounts only
        if ($seller_info['Type'] == self::PERSONAL) {
            unset($tabs['listings']);

            $additional_tabs = array(
                'listing' => array(
                    'key' => 'listing',
                    'name' => $lang['profile_information'],
                ),
                'map' => array(
                    'key' => 'map',
                    'name' => $lang['map'],
                )
            );

            $tabs = array_merge($tabs, $additional_tabs);

            if ($listing_id = (int) $seller_info['Escort_Profile']) {
                $reefless->loadClass('Listings');

                // get listing info
                $sql = "SELECT `T1`.*, `T2`.`Path`, `T2`.`Type` AS `Listing_type`, `T2`.`Key` AS `Category_key`, ";
                $sql .= "`T3`.`Image`, `T3`.`Image_unlim`, `T3`.`Video`, `T3`.`Video_unlim` ";
                $sql .= "FROM `" . RL_DBPREFIX . "listings` AS `T1` ";
                $sql .= "LEFT JOIN `" . RL_DBPREFIX . "categories` AS `T2` ON `T1`.`Category_ID` = `T2`.`ID` ";
                $sql .= "LEFT JOIN `" . RL_DBPREFIX . "listing_plans` AS `T3` ON `T1`.`Plan_ID` = `T3`.`ID` ";
                $sql .= "LEFT JOIN `" . RL_DBPREFIX . "accounts` AS `T5` ON `T1`.`Account_ID` = `T5`.`ID` ";
                $sql .= "WHERE `T1`.`ID` = {$listing_id} AND `T5`.`Status` = 'active' ";
                $sql .= "LIMIT 1";
                $listing_data = $rlDb->getRow($sql);

                $listing_data['category_name'] = $lang['categories+name+' . $listing_data['Category_key']];
                $rlSmarty->assign_by_ref('listing_data', $listing_data);

                // define listing type
                $listing_type = $GLOBALS['rlListingTypes']->types[$listing_data['Listing_type']];
                $rlSmarty->assign_by_ref('listing_type', $listing_type);

                $GLOBALS['rlHook']->load('apListingDetailsTop');

                // build listing structure
                $category_id = $listing_data['Category_ID'];
                $listing = $rlListings->getListingDetails($category_id, $listing_data, $listing_type);
                $rlSmarty->assign('listing', $listing);

                // build location fields
                $fields_list = $rlListings->fieldsList;

                $location = false;
                foreach ($fields_list as $key => $value) {
                    if ($fields_list[$key]['Map'] && !empty($listing_data[$fields_list[$key]['Key']])) {
                        $location['search'] = $location['search']
                        ? $location['search'] . ', ' . $value['value']
                        : $value['value'];

                        $location['show'] = $location['show']
                        ? $location['show'] . '<br />' . $lang[$value['pName']] . ': <b>' . $value['value'] . '<\/b>'
                        : $lang[$value['pName']] . ': <b>' . $value['value'] . '<\/b>';
                    }
                }

                if ($listing_data['Loc_latitude'] && $listing_data['Loc_longitude']) {
                    $location['direct'] = $listing_data['Loc_latitude'] . ',' . $listing_data['Loc_longitude'];
                }
                $rlSmarty->assign_by_ref('location', $location);

                // get listing title
                $listing_title = $rlListings->getListingTitle($category_id, $listing_data, $listing_type['Key']);
                $rlSmarty->assign('cpTitle', $listing_title);

                // Get listing photos
                $photos = $rlDb->fetch('*',
                    array(
                        'Listing_ID' => $listing_id,
                        'Status' => 'active'
                    ),
                    "ORDER BY `Position`",
                    null,
                    'listing_photos'
                );
                foreach ($photos as &$media) {
                    if ($media['Type'] == 'video') {
                        $media['Video_type'] = $media['Original'] == 'youtube' ? 'youtube' : 'local';
                        $media['Thumbnail'] = $media['Original'] == 'youtube'
                        ? str_replace('{key}', $media['Photo'], $l_youtube_thumbnail_hq)
                        : RL_FILES_URL . $media['Original'];
                    } else {
                        $media['Thumbnail'] = RL_FILES_URL . $media['Thumbnail'];
                        $media['Photo'] = RL_FILES_URL . $media['Photo'];
                        if ($media['Thumbnail_x2']) {
                            $media['Thumbnail_x2'] = RL_FILES_URL . $media['Thumbnail_x2'];
                        }
                    }
                }
                $rlSmarty->assign_by_ref('photos', $photos);

                // Get amenities
                if ($GLOBALS['config']['map_amenities']) {
                    $rlDb->setTable('map_amenities');
                    $amenities = $rlDb->fetch(
                        array('Key', 'Default'),
                        array('Status' => 'active'),
                        "ORDER BY `Position`"
                    );
                    $amenities = $GLOBALS['rlLang']->replaceLangKeys($amenities, 'map_amenities', array('name'));
                    $rlSmarty->assign_by_ref('amenities', $amenities);
                }
            }

            if (!$GLOBALS['config']['map_module'] || !$location) {
                unset($tabs['map']);
            }
        }
    }

    /**
     * @deprecated 4.4
     * @deprecated No longer used by internal code and not recommended.
     */
    public function availabilityDinamicCheckForm()
    {
        $this->fieldsDinamicCheckForm();
    }

    /**
     * @deprecated 4.4
     * @deprecated No longer used by internal code and not recommended.
     * @param array $listing - listing info
     */
    public function availabilityFieldBeforeInsert(&$listing)
    {
        $this->listingBeforeInsert($listing);
    }

    /**
     * @deprecated 4.4
     * @deprecated No longer used by internal code and not recommended.
     */
    public function availabilityFieldMergeWithListingData()
    {
        $this->formFieldsMergeWithListingData();
    }

    /**
     * @deprecated 4.4
     * @deprecated No longer used by internal code and not recommended.
     */
    public function hookAfterListingDone()
    {}

    /**
     * @deprecated 4.6.0
     * @deprecated No longer used by internal code and not recommended.
     */
    public function hookAddListingTop()
    {}

    /**
     * @hook phpListingTypeBrowseQuickSearchMode
     * @deprecated 4.4
     */
    public function hookPhpListingTypeBrowseQuickSearchMode()
    {}

    /**
     * @hook browseBCArea
     * @deprecated 4.4
     */
    public function hookBrowseBCArea()
    {}

    /**
     * @deprecated 4.6.0
     * @deprecated No longer used by internal code and not recommended.
     */
    private function redirectToCategory()
    {}

    /**
     * @hook staticDataRegister
     * @since 4.6.0
     */
    public function hookStaticDataRegister()
    {
        global $rlStatic;

        if ($GLOBALS['config']['welcome_page']
            && !$_COOKIE['content_accepted']
            && (defined('IS_BOT') && IS_BOT !== true)
            && $GLOBALS['page_info']['Key'] != 'terms_of_use'
        ) {
            // remove system CSS styles
            $rlStatic->removeCSS(RL_TPL_BASE . 'css/jquery.ui.css');

            if (!$GLOBALS['tpl_settings']['dark_mode']) {
                $rlStatic->removeCSS(RL_TPL_BASE . 'css/style.css');
                if (RL_LANG_DIR == 'rtl') {
                    $rlStatic->removeCSS(RL_TPL_BASE . 'css/rtl.css');
                }
            }

            // add custom CSS styles for welcome page
            $rlStatic->addHeaderCSS(RL_TPL_BASE . 'css/welcome.css');
        }
    }

    /**
     * @hook apTplMembershipPlansForm
     * @since v4.5.0
     */
    public function hookApTplMembershipPlansForm()
    {
        global $account_types, $available_account_types, $services, $lang;

        $ms_add_listing = false;

        foreach ($services as $service) {
            if ($service['Key'] == 'add_listing'
                && $_POST['services']
                && in_array($service['ID'], $_POST['services'])
            ) {
                $ms_add_listing = true;
            }
        }
        foreach ($account_types as $atKey => $atItem) {
            if (!isset($available_account_types[$atItem['ID']])) {
                $account_types[$atKey]['Escort_Type'] = 'client';
            }
        }

        $ac_groups = array(
            'default' => array('name' => $lang['escort_atype_default'], 'key' => 'default'),
            'personal' => array('name' => $lang['escort_atype_personal'], 'key' => 'personal'),
            'client' => array('name' => $lang['escort_atype_client'], 'key' => 'client'),
        );

        foreach ($ac_groups as $agKey => $agVal) {
            foreach ($account_types as $ac_type) {
                if ($ac_type['Escort_Type'] == $agKey) {
                    $ac_groups[$agKey]['types'][] = $ac_type;
                }
            }
        }

        $out = '<div id="account_types_groups" class="table">
                    <div class="row">';
        foreach ($ac_groups as $group) {
            if ($group['types']) {
                $out .= '<div class="column' . ($ms_add_listing && $group['key'] == 'client' ? ' hide' : '')
                                . '" id="ac_types_' . $group['key'] . '" style="width: 200px;">
                            <div class="column-header">' . $group['name'] . '</div>';

                foreach ($group['types'] as $type) {
                    $out .= '<div class="column-item">
                                <input ' . ($_POST['account_type'] && in_array($type['Key'], $_POST['account_type']) ? 'checked="checked"' : '')
                                . ' style="margin-bottom: 0px;" type="checkbox" id="account_type_' . $type['ID']
                                . '" accesskey="' . $group['key'] . '" value="' . $type['Key']
                                . '" name="account_type[]" /> <label for="account_type_' . $type['ID']
                                . '">' . $type['name'] . '</label>
                            </div>';
                }
                $out .= '</div>';

            }
        }
        $out .= '    </div>
                </div>';

        echo <<<HTML
{$out}
<script type="text/javascript">
    $(document).ready(function(){
        $('#accounts_tab_area').html($('#account_types_groups'));
        $('#accounts_tab_area').find('input[type="checkbox"]').click(function() {
            if ($(this).is(':checked')) {
                handleEscortTypes($(this).attr('accesskey'));
            }
        });
        $('#accounts_tab_area').find('input[type="checkbox"]').each(function() {
            if ($(this).is(':checked')) {
                handleEscortTypes($(this).attr('accesskey'));
            }
        });
    });

    var handleEscortTypes = function(type) {
        if (type == 'client') {
            $('#ms_add_listing').parent().parent().addClass('hide');
            $('#ms_featured').parent().parent().addClass('hide');
            $('#ms_add_listing').prop('checked', false);
            $('#ms_featured').prop('checked', false);
        } else {
            $('#ms_add_listing').parent().parent().removeClass('hide');
            $('#ms_featured').parent().parent().removeClass('hide');
        }
        if (type == 'personal') {
            $('#listing_number_area').addClass('hide');
            $('input[name="listing_number"]').val(1);
            $('#listing_number_area').after('<span>{$lang['single_profile_listing_number']}</span>');
        } else {
            $('#listing_number_area').removeClass('hide');
            if ($('#listing_number_area').next('span').length) {
                $('#listing_number_area').next('span').remove();
            }
        }
        $('#accounts_tab_area').find('input[type="checkbox"]').each(function() {
            if ($(this).attr('accesskey') != type) {
                $(this).prop('checked', false);
            }
        });
    }
</script>
HTML;
    }

    /**
     * @hook smartyCustomFieldHandler
     * @since 4.6.1
     *
     * @param array $field      - field data
     * @param bool  $use_custom - did we replace the default field template with custom or not
     */
    public function hookSmartyCustomFieldHandler(&$field, &$use_custom)
    {
        if (in_array($field['Key'], array('availability', 'escort_rates', 'escort_tours'))) {
            $GLOBALS['rlSmarty']->display('blocks' . RL_DS . $field['Key'] . '_field.tpl');
            $use_custom = true;
        }
    }

    /**
     * @hook loginIfRememberSql
     * @since 4.8.0
     *
     * @param  string $sql
     */
    public function hookLoginIfRememberSql(&$sql)
    {
        $sql = str_replace("SELECT", "SELECT `T2`.`Escort_Type`, ", $sql);
    }

    /**
     * Disable "Add Listing" option if the single profile type user already added the profile
     *
     * @hook phpListingTypeTop
     * @since 4.8.1
     */
    public function hookPhpListingTypeTop()
    {
        global $account_info, $listing_type;

        $profile_listing_id = (int) $account_info['Escort_Profile'];

        if (defined('IS_LOGIN') && (
                ($profile_listing_id && $listing_type['Escort_Type'] == 'single')
                || !in_array($listing_type['Key'], $account_info['Abilities'])
            )
        ) {
            $listing_type['Admin_only'] = 1;
        }
    }

    /**
     * Get rates of the listing
     *
     * @since 4.9.0
     *
     * @param int $listingID
     *
     * @return array
     */
    public function getRates(int $listingID): array
    {
        return (array) $GLOBALS['rlDb']->getAll(
            "SELECT `Rate`, `Custom`, `Price` FROM `{db_prefix}escort_rates`
             WHERE `Listing_ID` = {$listingID} ORDER BY `ID`"
        );
    }

    /**
     * Get tours of the listing
     *
     * @since 4.9.0
     *
     * @param int $listingID
     *
     * @return array
     */
    public function getTours(int $listingID): array
    {
        return (array) $GLOBALS['rlDb']->getAll(
            "SELECT * FROM `{db_prefix}escort_tours`
             WHERE `Listing_ID` = {$listingID} ORDER BY `ID`"
        );
    }

    /**
     * Change Call Owner and Contact Owner buttons phrases
     *
     * @hook getPhrase
     * @since 4.9.0
     */
    public function hookGetPhrase(&$params, &$phrase)
    {
        global $listing_data, $seller_info, $lang, $fields_list;

        if (defined('REALM')
            || $GLOBALS['page_info']['Controller'] != 'listing_details'
            || !in_array($params['key'], ['call_owner', 'contact_owner'])
        ) {
            return;
        }

        $name = $listing_data['full_name'];
        foreach ($fields_list as $field) {
            if ($field['Key'] == 'full_name' and $field['Multilingual']) {
                $name = $GLOBALS['reefless']->parseMultilingual($name, RL_LANG_CODE);
                break;
            }
        }

        if ($params['key'] == 'call_owner') {
            if ($seller_info['Type'] == 'personal' && $listing_data['full_name']) {
                $phrase = str_replace('{name}', $name, $lang['call_owner_personal']);
            }
        } else if ($params['key'] == 'contact_owner') {
            if ($seller_info['Type'] == 'personal' && $listing_data['full_name']) {
                $phrase = str_replace('{name}', $name, $lang['contact_profile_owner']);
            } else {
                $phrase = $seller_info['Type'] == 'personal' ? $lang['contact_person'] : $lang['contact_owner'];
            }
        }
    }

    /**
     * Move search box top for rainbow and nova templates
     *
     * @hook apPhpConfigAfterUpdate
     * @since 4.9.2
     */
    public function hookApPhpConfigAfterUpdate()
    {
        global $config, $dConfig;

        if ($config['template'] != $dConfig['template']['value']) {
            $side = in_array($dConfig['template']['value'], ['escort_nova', 'escort_rainbow']) ? 'top' : 'left';
            $GLOBALS['rlDb']->update(array(
                'fields' => array('Side' => $side),
                'where' => array('Key' => 'home_search')
            ), 'blocks');
        }
    }

    /**
     * Skip escort groups on the listing details, these groups data will be displayed in sidebar boxes
     *
     * @hook tplListingDetailsFieldsForeachTop
     * @since 4.10.0
     */
    public function hookTplListingDetailsFieldsForeachTop()
    {
        $group = $GLOBALS['rlSmarty']->_tpl_vars['group'];

        if (in_array($group['Key'], ['escort_rates', 'escort_tours', 'availability'])) {
            $GLOBALS['rlSmarty']->assign('skipGroup', true);
        }
    }

    /*** DEPRECATED METHODS ***/

    /**
     * @hook phpSubmitProfileValidate
     *
     * @deprecated 4.7.1
     *
     * @param  int $atype_id
     * @param  string $errors
     * @param  string $error_fields
     */
    public function hookPhpSubmitProfileValidate($atype_id, &$errors, &$error_fields)
    {}
}

<?php

/******************************************************************************
 *  
 *  PROJECT: Flynax Classifieds Software
 *  VERSION: 4.10.0
 *  LICENSE: FL7Z3904Q34B - https://www.flynax.com/flynax-software-eula.html
 *  PRODUCT: Escort Classifieds
 *  DOMAIN: momentossecretos.com
 *  FILE: SETTINGS.TPL.PHP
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

/* template settings */
$tpl_settings = array(
	'type' => 'responsive_42', // DO NOT CHANGE THIS SETTING
	'version' => 2.0,
	'name' => 'escort_flatty',
	'inventory_menu' => false,
	'right_block' => false,
	'reduced_steps_width' => true,
	'long_top_block' => false,
	'featured_price_tag' => true,
	'ffb_list' => false, //field bound boxes plugins list
	'fbb_custom_tpl' => true,
	'header_banner' => true,
    'header_banner_size_hint' => '728x90',
    'home_page_gallery' => false,
    'search_on_map_page' => false,
	'browse_add_listing_icon' => true,
    'listing_details_nav_mode' => 'h1_mixed',
    'listing_details_simple_gallary' => true,
	'listing_grid_except_fields' => array('title', 'time_frame', 'phone'),
    'sidebar_sticky_pages' => array('listing_details'),
    'sidebar_restricted_pages' => array(),
    'svg_icon_fill' => true,
    'default_listing_grid_mode' => 'grid',
    'listing_grid_mode_only' => true,
    'bootstrap_grid_no_xl' => true,
    'qtip' => array(
        'background' => 'b962c3',
        'b_color'    => 'b962c3',
        'b_radius'   => 5,
    ),
    'font_family' => [
        'local' => true,
        'name' => 'Roboto Slab',
        'format' => 'woff2',
        'weights' => [
            '300' => 'RobotoSlab-Light',
            '400' => 'RobotoSlab-Regular',
        ]
    ]
);

if ( is_object($rlSmarty) ) {
	$rlSmarty -> assign_by_ref('tpl_settings', $tpl_settings);
}

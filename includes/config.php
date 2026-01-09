<?php
/**
 * Theme config file.
 *
 * @package AMORTEZ
 * @author  ThemeKalia
 * @version 1.0
 * changed
 */

if ( ! defined( 'ABSPATH' ) ) {
	die( 'Restricted' );
}

$config = array();

$config['default']['amortez_main_header'][] 	= array( 'amortez_preloader', 98 );
$config['default']['amortez_main_header'][] 	= array( 'amortez_main_header_area', 99 );

$config['default']['amortez_main_footer'][] 	= array( 'amortez_preloader', 98 );
$config['default']['amortez_main_footer'][] 	= array( 'amortez_main_footer_area', 99 );

$config['default']['amortez_sidebar'][] 	    = array( 'amortez_sidebar', 99 );

$config['default']['amortez_banner'][] 	    = array( 'amortez_banner', 99 );


return $config;

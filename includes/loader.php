<?php

define( 'AMORTEZ_ROOT', get_template_directory() . '/' );

require_once get_template_directory() . '/includes/functions/functions.php';
include_once get_template_directory() . '/includes/classes/base.php';
include_once get_template_directory() . '/includes/classes/dotnotation.php';
include_once get_template_directory() . '/includes/classes/header-enqueue.php';
include_once get_template_directory() . '/includes/classes/options.php';
include_once get_template_directory() . '/includes/classes/ajax.php';
include_once get_template_directory() . '/includes/classes/common.php';
include_once get_template_directory() . '/includes/classes/bootstrap_walker.php';
include_once get_template_directory() . '/includes/library/class-tgm-plugin-activation.php';
require_once get_template_directory() . '/includes/library/hook.php';

// Merlin demo import.
require_once get_template_directory() . '/demo-import/class-merlin.php';
require_once get_template_directory() . '/demo-import/merlin-config.php';
require_once get_template_directory() . '/demo-import/merlin-filters.php';

add_action( 'after_setup_theme', 'amortez_wp_load', 5 );

function amortez_wp_load() {

	defined( 'AMORTEZ_URL' ) or define( 'AMORTEZ_URL', get_template_directory_uri() . '/' );
	define(  'AMORTEZ_KEY','!@#amortez');
	define(  'AMORTEZ_URI', get_template_directory_uri() . '/');

	if ( ! defined( 'AMORTEZ_NONCE' ) ) {
		define( 'AMORTEZ_NONCE', 'amortez_wp_theme' );
	}

	( new \AMORTEZ\Includes\Classes\Base )->loadDefaults();
	( new \AMORTEZ\Includes\Classes\Ajax )->actions();

}
add_action( 'init', 'amortez_bunch_theme_init');
function amortez_bunch_theme_init()
{
	$bunch_exlude_hooks = include_once get_template_directory(). '/includes/resource/remove_action.php';
	

}

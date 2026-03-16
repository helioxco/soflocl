<?php
/**
 * Plugin Name: Easy Elements Pro
 * Plugin URI:  https://wpeasyelements.com/
 * Description: Add-on plugin for Easy Elements – includes advanced and premium widgets.
 * Version:     1.1.5
 * Author:      Themewant
 * Author URI:  https://wpeasyelements.com/
 * Text Domain: easy-elements-pro
 * Domain Path: /languages
 */

defined( 'ABSPATH' ) || exit;


/**
 * ---------------------------------------------------
 * Basic Constants
 * ---------------------------------------------------
 */
define( 'EASYELEMENTS_PRO_FILE', __FILE__ );
define( 'EASYELEMENTS_PRO_BASENAME', plugin_basename( __FILE__ ) );
define( 'EASYELEMENTS_PRO_PATH', plugin_dir_path( __FILE__ ) );
define( 'EASYELEMENTS_PRO_URL', plugin_dir_url( __FILE__ ) );

/**
 * ---------------------------------------------------
 * Environment
 * ---------------------------------------------------
 */
if ( ! defined( 'EASY_ELEMENTS_PRO_DEV' ) ) {
	define( 'EASY_ELEMENTS_PRO_DEV', false );
}

/**
 * ---------------------------------------------------
 * Version
 * ---------------------------------------------------
 */
if ( ! defined( 'EASYELEMENTS_PRO_VER' ) ) {
	define(
		'EASYELEMENTS_PRO_VER',
		EASY_ELEMENTS_PRO_DEV
			? '1.1.5-' . time()
			: '1.1.5'
	);
}

/**
 * ---------------------------------------------------
 * Flags (Free plugin dependency)
 * ---------------------------------------------------
 */
if ( ! defined( 'EASY_ELEMENTS_PRO_ACTIVE' ) ) {
	define( 'EASY_ELEMENTS_PRO_ACTIVE', true );
}

/**
 * ---------------------------------------------------
 * UI Constants
 * ---------------------------------------------------
 */
if ( ! defined( 'EASY_EXTENSION_BADGE' ) ) {
	define(
		'EASY_EXTENSION_BADGE',
		'<span class="easy-extension-badge"></span>'
	);
}

/**
 * ---------------------------------------------------
 * Autoload
 * ---------------------------------------------------
 */
if ( file_exists( EASYELEMENTS_PRO_PATH . 'vendor/autoload.php' ) ) {
	require_once EASYELEMENTS_PRO_PATH . 'vendor/autoload.php';
}

/**
 * ---------------------------------------------------
 * Plugin Core
 * ---------------------------------------------------
 */
require_once EASYELEMENTS_PRO_PATH . 'plugin.php';

/**
 * ---------------------------------------------------
 * Licensing 
 * ---------------------------------------------------
 */
if ( is_admin() && ! class_exists( 'EDD_SL_Plugin_Updater' ) ) {
	$edd_updater = EASYELEMENTS_PRO_PATH . 'includes/Licenses/EDD_SL_Plugin_Updater.php';
	if ( file_exists( $edd_updater ) ) {
		require_once $edd_updater;
	}
}


class Easy_Elements_Pro {
    public function __construct() {
        // Add pro-specific hooks or filters here if needed
        
    }
}
// Instantiate it globally if needed
new Easy_Elements_Pro();
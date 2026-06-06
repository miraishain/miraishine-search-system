<?php
/**
 * Plugin Name: Miraishine Search System
 * Description: WordPress admin managed search data with a frontend shortcode search form.
 * Version: 1.0.8
 * Author: Miraishine
 * Text Domain: miraishine-search-system
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MSS_VERSION', '1.0.8' );
define( 'MSS_PLUGIN_FILE', __FILE__ );
define( 'MSS_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'MSS_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

require_once MSS_PLUGIN_DIR . 'includes/class-mss-db.php';
require_once MSS_PLUGIN_DIR . 'includes/class-mss-activator.php';
require_once MSS_PLUGIN_DIR . 'includes/class-mss-deactivator.php';
require_once MSS_PLUGIN_DIR . 'includes/class-mss-repository.php';
require_once MSS_PLUGIN_DIR . 'includes/class-mss-admin.php';
require_once MSS_PLUGIN_DIR . 'includes/class-mss-public.php';
require_once MSS_PLUGIN_DIR . 'includes/class-mss-shortcode.php';
require_once MSS_PLUGIN_DIR . 'includes/class-mss-csv.php';

register_activation_hook( __FILE__, array( 'MSS_Activator', 'activate' ) );
register_deactivation_hook( __FILE__, array( 'MSS_Deactivator', 'deactivate' ) );

function mss_bootstrap() {
	$db         = new MSS_DB();
	$repository = new MSS_Repository( $db );

	new MSS_Admin( $repository );
	new MSS_Public();
	new MSS_Shortcode( $repository );
}

add_action( 'plugins_loaded', 'mss_bootstrap' );

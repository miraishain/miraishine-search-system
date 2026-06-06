<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class MSS_Public {
	public function __construct() {
		add_action( 'wp_enqueue_scripts', array( $this, 'register_assets' ) );
	}

	public function register_assets() {
		wp_register_style( 'mss-public', MSS_PLUGIN_URL . 'assets/css/public.css', array(), MSS_VERSION );
		wp_register_script( 'mss-public', MSS_PLUGIN_URL . 'assets/js/public.js', array(), MSS_VERSION, true );
	}
}

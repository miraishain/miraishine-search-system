<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class MSS_DB {
	public function table_name() {
		global $wpdb;

		return $wpdb->prefix . 'mss_search_items';
	}

	public function charset_collate() {
		global $wpdb;

		return $wpdb->get_charset_collate();
	}
}

<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class MSS_Activator {
	public static function activate() {
		global $wpdb;

		$db            = new MSS_DB();
		$table_name    = $db->table_name();
		$charset_collate = $db->charset_collate();

		$sql = "CREATE TABLE {$table_name} (
			id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
			title VARCHAR(255) NOT NULL,
			summary TEXT NULL,
			description LONGTEXT NULL,
			category VARCHAR(100) NULL,
			industry VARCHAR(100) NULL,
			area VARCHAR(100) NULL,
			target_business VARCHAR(255) NULL,
			keywords TEXT NULL,
			related_url VARCHAR(500) NULL,
			display_order INT NOT NULL DEFAULT 0,
			status VARCHAR(20) NOT NULL DEFAULT 'public',
			created_at DATETIME NOT NULL,
			updated_at DATETIME NOT NULL,
			PRIMARY KEY  (id),
			KEY idx_status (status),
			KEY idx_category (category),
			KEY idx_industry (industry),
			KEY idx_area (area)
		) {$charset_collate};";

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		dbDelta( $sql );

		add_option( 'mss_version', MSS_VERSION );
	}
}

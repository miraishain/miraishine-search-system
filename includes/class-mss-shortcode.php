<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class MSS_Shortcode {
	private $repository;

	public function __construct( MSS_Repository $repository ) {
		$this->repository = $repository;

		add_shortcode( 'mss_search', array( $this, 'render' ) );
	}

	public function render() {
		wp_enqueue_style( 'mss-public' );
		wp_enqueue_script( 'mss-public' );

		$filters = array(
			'keyword'  => sanitize_text_field( wp_unslash( $_GET['mss_keyword'] ?? '' ) ),
			'category' => sanitize_text_field( wp_unslash( $_GET['mss_category'] ?? '' ) ),
			'industry' => sanitize_text_field( wp_unslash( $_GET['mss_industry'] ?? '' ) ),
			'area'     => sanitize_text_field( wp_unslash( $_GET['mss_area'] ?? '' ) ),
		);

		$item_id   = absint( $_GET['mss_item_id'] ?? 0 );
		$detail    = $item_id ? $this->repository->get_public( $item_id ) : null;
		$options   = $this->repository->get_filter_options( true );
		$results   = $this->repository->search_public( $filters );
		$base_url  = get_permalink();
		$clear_url = remove_query_arg(
			array( 'mss_keyword', 'mss_category', 'mss_industry', 'mss_area', 'mss_item_id' ),
			$base_url
		);

		ob_start();
		include MSS_PLUGIN_DIR . 'templates/public-search-form.php';

		if ( $detail ) {
			include MSS_PLUGIN_DIR . 'templates/public-detail.php';
		} else {
			include MSS_PLUGIN_DIR . 'templates/public-search-results.php';
		}

		return ob_get_clean();
	}
}

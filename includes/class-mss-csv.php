<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class MSS_CSV {
	public function columns() {
		return array(
			'title',
			'summary',
			'description',
			'category',
			'industry',
			'area',
			'target_business',
			'keywords',
			'related_url',
			'display_order',
			'status',
		);
	}
}

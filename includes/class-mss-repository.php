<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class MSS_Repository {
	private $db;

	private $fields = array(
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

	private $master_option_name = 'mss_master_options';

	public function __construct( MSS_DB $db ) {
		$this->db = $db;
	}

	public function empty_item() {
		return (object) array(
			'id'              => 0,
			'title'           => '',
			'summary'         => '',
			'description'     => '',
			'category'        => '',
			'industry'        => '',
			'area'            => '',
			'target_business' => '',
			'keywords'        => '',
			'related_url'     => '',
			'display_order'   => 0,
			'status'          => 'public',
			'created_at'      => '',
			'updated_at'      => '',
		);
	}

	public function sanitize_item( $input ) {
		$input = is_array( $input ) ? $input : array();

		$item = array(
			'title'           => sanitize_text_field( wp_unslash( $input['title'] ?? '' ) ),
			'summary'         => sanitize_textarea_field( wp_unslash( $input['summary'] ?? '' ) ),
			'description'     => sanitize_textarea_field( wp_unslash( $input['description'] ?? '' ) ),
			'category'        => sanitize_text_field( wp_unslash( $input['category'] ?? '' ) ),
			'industry'        => sanitize_text_field( wp_unslash( $input['industry'] ?? '' ) ),
			'area'            => sanitize_text_field( wp_unslash( $input['area'] ?? '' ) ),
			'target_business' => sanitize_text_field( wp_unslash( $input['target_business'] ?? '' ) ),
			'keywords'        => sanitize_textarea_field( wp_unslash( $input['keywords'] ?? '' ) ),
			'related_url'     => esc_url_raw( wp_unslash( $input['related_url'] ?? '' ) ),
			'display_order'   => intval( $input['display_order'] ?? 0 ),
			'status'          => $this->normalize_status( $input['status'] ?? 'public' ),
		);

		return $item;
	}

	public function save( $input, $id = 0 ) {
		global $wpdb;

		$id   = absint( $id );
		$item = $this->sanitize_item( $input );
		$now  = current_time( 'mysql' );

		$formats = array( '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%d', '%s' );

		if ( $id > 0 ) {
			$item['updated_at'] = $now;
			$wpdb->update(
				$this->db->table_name(),
				$item,
				array( 'id' => $id ),
				array_merge( $formats, array( '%s' ) ),
				array( '%d' )
			);

			return $id;
		}

		$item['created_at'] = $now;
		$item['updated_at'] = $now;
		$wpdb->insert(
			$this->db->table_name(),
			$item,
			array_merge( $formats, array( '%s', '%s' ) )
		);

		return absint( $wpdb->insert_id );
	}

	public function get( $id ) {
		global $wpdb;

		$id = absint( $id );
		if ( ! $id ) {
			return null;
		}

		$query = $wpdb->prepare(
			'SELECT * FROM ' . $this->db->table_name() . ' WHERE id = %d',
			$id
		);

		return $wpdb->get_row( $query );
	}

	public function get_public( $id ) {
		global $wpdb;

		$id = absint( $id );
		if ( ! $id ) {
			return null;
		}

		$query = $wpdb->prepare(
			'SELECT * FROM ' . $this->db->table_name() . ' WHERE id = %d AND status = %s',
			$id,
			'public'
		);

		return $wpdb->get_row( $query );
	}

	public function delete( $id ) {
		global $wpdb;

		return $wpdb->delete(
			$this->db->table_name(),
			array( 'id' => absint( $id ) ),
			array( '%d' )
		);
	}

	public function update_status( $id, $status ) {
		global $wpdb;

		return $wpdb->update(
			$this->db->table_name(),
			array(
				'status'     => $this->normalize_status( $status ),
				'updated_at' => current_time( 'mysql' ),
			),
			array( 'id' => absint( $id ) ),
			array( '%s', '%s' ),
			array( '%d' )
		);
	}

	public function search_admin( $filters, $limit = 20, $offset = 0 ) {
		global $wpdb;

		$where = array( '1 = 1' );
		$args  = array();
		$this->append_admin_filters( $where, $args, $filters );

		$args[] = absint( $limit );
		$args[] = absint( $offset );

		$query = 'SELECT * FROM ' . $this->db->table_name() . ' WHERE ' . implode( ' AND ', $where ) . ' ORDER BY display_order ASC, updated_at DESC, id DESC LIMIT %d OFFSET %d';

		return $wpdb->get_results( $wpdb->prepare( $query, $args ) );
	}

	public function count_admin( $filters ) {
		global $wpdb;

		$where = array( '1 = 1' );
		$args  = array();
		$this->append_admin_filters( $where, $args, $filters );

		$query = 'SELECT COUNT(*) FROM ' . $this->db->table_name() . ' WHERE ' . implode( ' AND ', $where );

		if ( empty( $args ) ) {
			return absint( $wpdb->get_var( $query ) );
		}

		return absint( $wpdb->get_var( $wpdb->prepare( $query, $args ) ) );
	}

	public function search_public( $filters, $limit = 200 ) {
		global $wpdb;

		$where = array( 'status = %s' );
		$args  = array( 'public' );

		$keyword = sanitize_text_field( wp_unslash( $filters['keyword'] ?? '' ) );
		if ( '' !== $keyword ) {
			$like    = '%' . $wpdb->esc_like( $keyword ) . '%';
			$where[] = '(title LIKE %s OR summary LIKE %s OR description LIKE %s OR keywords LIKE %s)';
			array_push( $args, $like, $like, $like, $like );
		}

		foreach ( array( 'category', 'industry', 'area' ) as $field ) {
			$value = sanitize_text_field( wp_unslash( $filters[ $field ] ?? '' ) );
			if ( '' !== $value ) {
				$where[] = "{$field} = %s";
				$args[]  = $value;
			}
		}

		$args[] = absint( $limit );

		$query = 'SELECT * FROM ' . $this->db->table_name() . ' WHERE ' . implode( ' AND ', $where ) . ' ORDER BY display_order ASC, updated_at DESC, id DESC LIMIT %d';

		return $wpdb->get_results( $wpdb->prepare( $query, $args ) );
	}

	public function get_filter_options( $public_only = true ) {
		return array(
			'categories'        => $this->get_distinct_values( 'category', $public_only ),
			'industries'        => $this->get_distinct_values( 'industry', $public_only ),
			'areas'             => $this->get_distinct_values( 'area', $public_only ),
			'target_businesses' => $this->get_distinct_values( 'target_business', $public_only ),
		);
	}

	public function get_master_options() {
		$options = get_option( $this->master_option_name, null );

		if ( ! is_array( $options ) ) {
			$options = $this->get_filter_options( false );
			update_option( $this->master_option_name, $options );
		}

		return array(
			'categories'        => $this->normalize_master_values( $options['categories'] ?? array() ),
			'industries'        => $this->normalize_master_values( $options['industries'] ?? array() ),
			'areas'             => $this->normalize_master_values( $options['areas'] ?? array() ),
			'target_businesses' => $this->normalize_master_values( $options['target_businesses'] ?? array() ),
		);
	}

	public function save_master_options( $input ) {
		$input = is_array( $input ) ? $input : array();

		$options = array(
			'categories'        => $this->sanitize_master_textarea( $input['categories'] ?? '' ),
			'industries'        => $this->sanitize_master_textarea( $input['industries'] ?? '' ),
			'areas'             => $this->sanitize_master_textarea( $input['areas'] ?? '' ),
			'target_businesses' => $this->sanitize_master_textarea( $input['target_businesses'] ?? '' ),
		);

		update_option( $this->master_option_name, $options );

		return $options;
	}

	private function get_distinct_values( $field, $public_only ) {
		global $wpdb;

		if ( ! in_array( $field, array( 'category', 'industry', 'area', 'target_business' ), true ) ) {
			return array();
		}

		$where = "{$field} IS NOT NULL AND {$field} != ''";
		$args  = array();

		if ( $public_only ) {
			$where .= ' AND status = %s';
			$args[] = 'public';
		}

		$query = "SELECT DISTINCT {$field} FROM " . $this->db->table_name() . " WHERE {$where} ORDER BY {$field} ASC";

		if ( ! empty( $args ) ) {
			$query = $wpdb->prepare( $query, $args );
		}

		return array_map( 'strval', $wpdb->get_col( $query ) );
	}

	private function sanitize_master_textarea( $value ) {
		$value = sanitize_textarea_field( wp_unslash( $value ) );
		$lines = preg_split( '/\r\n|\r|\n/', $value );

		return $this->normalize_master_values( $lines );
	}

	private function normalize_master_values( $values ) {
		$normalized = array();

		foreach ( (array) $values as $value ) {
			$value = trim( (string) $value );

			if ( '' !== $value && ! in_array( $value, $normalized, true ) ) {
				$normalized[] = $value;
			}
		}

		return $normalized;
	}

	private function append_admin_filters( &$where, &$args, $filters ) {
		global $wpdb;

		$keyword = sanitize_text_field( wp_unslash( $filters['s'] ?? '' ) );
		if ( '' !== $keyword ) {
			$like    = '%' . $wpdb->esc_like( $keyword ) . '%';
			$where[] = '(title LIKE %s OR summary LIKE %s OR description LIKE %s OR keywords LIKE %s)';
			array_push( $args, $like, $like, $like, $like );
		}

		$category = sanitize_text_field( wp_unslash( $filters['category'] ?? '' ) );
		if ( '' !== $category ) {
			$where[] = 'category = %s';
			$args[]  = $category;
		}

		$status = sanitize_text_field( wp_unslash( $filters['status'] ?? '' ) );
		if ( '' !== $status && in_array( $status, array( 'public', 'private' ), true ) ) {
			$where[] = 'status = %s';
			$args[]  = $status;
		}
	}

	private function normalize_status( $status ) {
		$status = sanitize_text_field( wp_unslash( $status ) );

		return in_array( $status, array( 'public', 'private' ), true ) ? $status : 'public';
	}
}

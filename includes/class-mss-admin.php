<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class MSS_Admin {
	private $repository;

	public function __construct( MSS_Repository $repository ) {
		$this->repository = $repository;

		add_action( 'admin_menu', array( $this, 'add_menu' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );
		add_action( 'admin_init', array( $this, 'handle_actions' ) );
	}

	public function add_menu() {
		add_menu_page(
			'検索データ管理',
			'検索データ管理',
			'manage_options',
			'mss-search-items',
			array( $this, 'render_list' ),
			'dashicons-search',
			26
		);

		add_submenu_page(
			'mss-search-items',
			'検索データ一覧',
			'検索データ一覧',
			'manage_options',
			'mss-search-items',
			array( $this, 'render_list' )
		);

		add_submenu_page(
			'mss-search-items',
			'新規登録',
			'新規登録',
			'manage_options',
			'mss-search-item-new',
			array( $this, 'render_form' )
		);

		add_submenu_page(
			'mss-search-items',
			'選択肢設定',
			'選択肢設定',
			'manage_options',
			'mss-search-options',
			array( $this, 'render_options' )
		);
	}

	public function enqueue_assets( $hook ) {
		if ( false === strpos( $hook, 'mss-search' ) ) {
			return;
		}

		wp_enqueue_style( 'mss-admin', MSS_PLUGIN_URL . 'assets/css/admin.css', array(), MSS_VERSION );
		wp_enqueue_script( 'mss-admin', MSS_PLUGIN_URL . 'assets/js/admin.js', array(), MSS_VERSION, true );
	}

	public function handle_actions() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		if ( isset( $_POST['mss_save_item'] ) ) {
			check_admin_referer( 'mss_save_item' );

			$id = absint( $_POST['mss_item_id'] ?? 0 );
			$this->repository->save( $_POST['mss_item'] ?? array(), $id );

			wp_safe_redirect( admin_url( 'admin.php?page=mss-search-items&mss_message=saved' ) );
			exit;
		}

		if ( isset( $_POST['mss_save_options'] ) ) {
			check_admin_referer( 'mss_save_options' );

			$this->repository->save_master_options( $_POST['mss_options'] ?? array() );

			wp_safe_redirect( admin_url( 'admin.php?page=mss-search-options&mss_message=saved' ) );
			exit;
		}

		$action = sanitize_text_field( wp_unslash( $_GET['mss_action'] ?? '' ) );
		$id     = absint( $_GET['id'] ?? 0 );

		if ( ! $action || ! $id ) {
			return;
		}

		if ( 'delete' === $action ) {
			check_admin_referer( 'mss_delete_item_' . $id );
			$this->repository->delete( $id );

			wp_safe_redirect( admin_url( 'admin.php?page=mss-search-items&mss_message=deleted' ) );
			exit;
		}

		if ( 'toggle' === $action ) {
			check_admin_referer( 'mss_toggle_item_' . $id );
			$status = sanitize_text_field( wp_unslash( $_GET['status'] ?? 'public' ) );
			$this->repository->update_status( $id, $status );

			wp_safe_redirect( admin_url( 'admin.php?page=mss-search-items&mss_message=updated' ) );
			exit;
		}
	}

	public function render_list() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to access this page.', 'miraishine-search-system' ) );
		}

		$per_page = 20;
		$paged    = max( 1, absint( $_GET['paged'] ?? 1 ) );
		$offset   = ( $paged - 1 ) * $per_page;
		$filters  = array(
			's'        => sanitize_text_field( wp_unslash( $_GET['s'] ?? '' ) ),
			'category' => sanitize_text_field( wp_unslash( $_GET['category'] ?? '' ) ),
			'status'   => sanitize_text_field( wp_unslash( $_GET['status'] ?? '' ) ),
		);

		$items       = $this->repository->search_admin( $filters, $per_page, $offset );
		$total_items = $this->repository->count_admin( $filters );
		$options     = $this->repository->get_filter_options( false );
		$total_pages = max( 1, (int) ceil( $total_items / $per_page ) );
		$message     = sanitize_text_field( wp_unslash( $_GET['mss_message'] ?? '' ) );

		$pagination = paginate_links(
			array(
				'base'      => add_query_arg( 'paged', '%#%' ),
				'format'    => '',
				'prev_text' => '&laquo;',
				'next_text' => '&raquo;',
				'total'     => $total_pages,
				'current'   => $paged,
			)
		);

		include MSS_PLUGIN_DIR . 'templates/admin-list.php';
	}

	public function render_form() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to access this page.', 'miraishine-search-system' ) );
		}

		$id      = absint( $_GET['id'] ?? 0 );
		$item    = $id ? $this->repository->get( $id ) : $this->repository->empty_item();
		$is_edit = $id && $item;
		$options = $this->repository->get_master_options();

		if ( $id && ! $item ) {
			wp_die( esc_html__( 'Item not found.', 'miraishine-search-system' ) );
		}

		include MSS_PLUGIN_DIR . 'templates/admin-edit.php';
	}

	public function render_options() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to access this page.', 'miraishine-search-system' ) );
		}

		$options = $this->repository->get_master_options();
		$message = sanitize_text_field( wp_unslash( $_GET['mss_message'] ?? '' ) );

		include MSS_PLUGIN_DIR . 'templates/admin-options.php';
	}
}

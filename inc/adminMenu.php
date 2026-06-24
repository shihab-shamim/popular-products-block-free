<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

class WPPB {
	private $post_type = 'wppb';

	public function __construct() {
		add_action( 'admin_menu', [ $this, 'adminMenu' ] );
		add_action( 'admin_menu', [ $this, 'fixDashboardSubmenu' ], 999 ); // after menus built
		add_action( 'admin_enqueue_scripts', [ $this, 'adminEnqueueScripts' ] );
		add_action( 'wp_ajax_wppbSaveUninstallOption', [ $this, 'wppbSaveUninstallOption' ] );

		// Shortcode + CPT
		add_action( 'init', [ $this, 'onInit' ] );
		add_shortcode( 'wppb', [ $this, 'onAddShortcode' ] );

		// Admin columns
		add_filter( 'manage_wppb_posts_columns', [ $this, 'managePostsColumns' ], 10 );
		add_action( 'manage_wppb_posts_custom_column', [ $this, 'managePostsCustomColumns' ], 10, 2 );

		// Force block editor
		add_filter( 'use_block_editor_for_post', [ $this, 'useBlockEditorForPost' ], 999, 2 );
	}

	/**
	 * Admin Menu
	 * - Dashboard submenu explicitly added
	 * - CPT submenus will be auto-added by WP because show_in_menu points to this parent slug
	 */
	public function adminMenu() {
		$cap  = 'manage_options';
		$slug = 'popular-products-dashboard';

		// Top-level menu (Dashboard page callback)
		add_menu_page(
			__( 'Popular Products- bPlugins', 'popular-products' ),
			__( 'Popular Products', 'popular-products' ),
			$cap,
			$slug,
			[ $this, 'renderDashboardPage' ],
			'dashicons-screenoptions',
			26
		);

		// Explicit Dashboard submenu (so you see "Dashboard" text)
		add_submenu_page(
			$slug,
			__( 'Help And Demo', 'popular-products' ),
			__( 'Help And Demo', 'popular-products' ),
			$cap,
			$slug,
			[ $this, 'renderDashboardPage' ]
		);

		/**
		 * IMPORTANT:
		 * Do NOT manually add CPT list/add-new submenus here.
		 * WordPress auto-adds them because CPT has show_in_menu => 'recent-products-dashboard'
		 * Otherwise you will see duplicates.
		 */
	}

	/**
	 * Remove the auto duplicate submenu item safely.
	 * WP automatically adds a submenu item that duplicates the parent slug.
	 * We keep our "Dashboard" and remove extras.
	 */
	public function fixDashboardSubmenu() {
		$parent = 'popular-products-dashboard';

		global $submenu;

		if ( empty( $submenu[ $parent ] ) || ! is_array( $submenu[ $parent ] ) ) {
			return;
		}

		$found = 0;
		foreach ( $submenu[ $parent ] as $index => $item ) {
			// $item[2] is menu_slug
			if ( isset( $item[2] ) && $item[2] === $parent ) {
				$found++;
				// Keep the first one, remove the rest
				if ( $found > 1 ) {
					unset( $submenu[ $parent ][ $index ] );
				}
			}
		}

		// Reindex for cleanliness
		$submenu[ $parent ] = array_values( $submenu[ $parent ] );
	}

	public function renderDashboardPage() { ?>
		<div
			id='popular-products-dashboard'
			data-info='<?php echo esc_attr( wp_json_encode( [
				'version'   => defined( 'WPP_PLUGIN_VERSION' ) ? WPP_PLUGIN_VERSION : '1.0.0',
		
				'nonce' => wp_create_nonce( 'wppbCreatePage' ),
				'adminUrl' => admin_url(),
				'deleteDataOnUninstall' => (bool) get_option( 'wppbDeleteDataOnUninstall', false ),
				'uninstallNonce' => wp_create_nonce( 'wppb_save_uninstall_option' ),
			] ) ); ?>'
		></div>
	<?php }

	// Persist the dashboard "delete data on uninstall" toggle.
	// Contract matches bpl-tools/Admin/Settings: reads $_POST['nonce'] and $_POST['enabled'].
	public function wppbSaveUninstallOption() {
		$nonce = sanitize_text_field( wp_unslash( $_POST['nonce'] ?? '' ) );

		if ( ! wp_verify_nonce( $nonce, 'wppb_save_uninstall_option' ) ) {
			wp_send_json_error( [ 'message' => __( 'Invalid security token.', 'popular-products' ) ], 403 );
		}

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( [ 'message' => __( 'You do not have permission to perform this action.', 'popular-products' ) ], 403 );
		}

		$raw_enabled = isset( $_POST['enabled'] ) ? sanitize_text_field( wp_unslash( $_POST['enabled'] ) ) : '';
		$enabled     = ( 'true' === $raw_enabled || '1' === $raw_enabled );

		update_option( 'wppbDeleteDataOnUninstall', $enabled );

		wp_send_json_success( [
			'enabled' => $enabled,
			'message' => $enabled
				? __( 'Data deletion enabled.', 'popular-products' )
				: __( 'Data will be preserved on uninstall.', 'popular-products' ),
		] );
	}

	public function onInit() {
		register_post_type( $this->post_type, [
			'labels' => [
				'name'          => __( 'ShortCodes', 'popular-products' ),
				'singular_name' => __( 'ShortCode', 'popular-products' ),
				'add_new'       => __( 'Add New', 'popular-products' ),
				'add_new_item'  => __( 'Add New ShortCode', 'popular-products' ),
				'edit_item'     => __( 'Edit ShortCode', 'popular-products' ),
				'new_item'      => __( 'New ShortCode', 'popular-products' ),
				'view_item'     => __( 'View ShortCode', 'popular-products' ),
				'search_items'  => __( 'Search ShortCodes', 'popular-products' ),
				'not_found'     => __( 'No ShortCodes found.', 'popular-products' ),
			],

			'public'              => false,
			'show_ui'             => true,
			'show_in_rest'        => true,
			'publicly_queryable'  => false,
			'exclude_from_search' => true,
			'has_archive'         => false,
			'hierarchical'        => false,

			// CPT goes under plugin menu (WP will auto add All + Add New submenus)
			'show_in_menu'        => 'popular-products-dashboard',
			'menu_position'       => 14,

			'capability_type'     => 'page',
			'supports'            => [ 'title', 'editor' ],
			'template'            => [ [ 'wpp/popular-products' ] ],
			'template_lock'       => 'all',
		] );
	}

	public function onAddShortcode( $atts ) {
		$atts = shortcode_atts( [ 'id' => 0 ], $atts, 'wppb' );

		$post_id = absint( $atts['id'] );
		if ( ! $post_id ) {
			return '';
		}

		$post = get_post( $post_id );
		if ( ! $post || $post->post_type !== $this->post_type ) {
			return '';
		}

		if ( post_password_required( $post ) ) {
			return get_the_password_form( $post );
		}

		$status = get_post_status( $post );

		if ( 'publish' === $status ) {
			return $this->displayContent( $post );
		}

		if ( 'private' === $status ) {
			return current_user_can( 'read_post', $post_id ) ? $this->displayContent( $post ) : '';
		}

		if ( in_array( $status, [ 'draft', 'pending', 'future' ], true ) ) {
			return current_user_can( 'edit_post', $post_id ) ? $this->displayContent( $post ) : '';
		}

		return '';
	}

	private function displayContent( $post ) {
		if ( empty( $post->post_content ) ) {
			return '';
		}

		$old_post        = $GLOBALS['post'] ?? null;
		$GLOBALS['post'] = $post;
		setup_postdata( $post );

		// Proper render: blocks + WP content pipeline
		$content = apply_filters( 'the_content', $post->post_content );

		wp_reset_postdata();
		$GLOBALS['post'] = $old_post;

		return $content;
	}

	public function managePostsColumns( $defaults ) {
		unset( $defaults['date'] );
		$defaults['shortcode'] = __( 'ShortCode', 'recent-products' );
		$defaults['date']      = __( 'Date', 'recent-products' );
		return $defaults;
	}

	public function managePostsCustomColumns( $column_name, $post_ID ) {
		if ( 'shortcode' === $column_name ) {
			$sc = sprintf( '[wppb id="%d"]', (int) $post_ID );

			echo '<div class="bPlAdminShortcode" id="bPlAdminShortcode-' . esc_attr( $post_ID ) . '">
				<input readonly value="' . esc_attr( $sc ) . '" onclick="copyBPlAdminShortcode(\'' . esc_attr( $post_ID ) . '\')">
				<span class="tooltip">' . esc_html__( 'Copy To Clipboard', 'recent-products' ) . '</span>
			</div>';
		}
	}

	public function useBlockEditorForPost( $use, $post ) {
		if ( is_object( $post ) && isset( $post->post_type ) && $this->post_type === $post->post_type ) {
			return true;
		}
		return $use;
	}

	public function adminEnqueueScripts( $hook ) {
		// Dashboard page assets
		if ( false !== strpos( $hook, 'popular-products-dashboard' ) ) {
			wp_enqueue_style( 'wpp-admin-dashboard', WPP_DIR_URL . 'build/admin-dashboard.css', [], WPP_PLUGIN_VERSION );
			wp_enqueue_script( 'wpp-admin-dashboard', WPP_DIR_URL . 'build/admin-dashboard.js', [ 'react', 'react-dom' ,"wp-util"], WPP_PLUGIN_VERSION, true );
			wp_set_script_translations( 'wpp-admin-dashboard', 'recent-products', WPP_DIR_PATH . 'languages' );
		}

		// Shortcode CPT list/editor screen assets (optional)
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		if ( ! $screen || $screen->post_type !== $this->post_type ) {
			return;
		}

		if ( in_array( $hook, [ 'edit.php', 'post.php', 'post-new.php' ], true ) ) {
			wp_enqueue_style( 'wppb-admin-post', WPP_DIR_URL . 'build/admin-post.css', [], WPP_PLUGIN_VERSION );
			wp_enqueue_script( 'wppb-admin-post', WPP_DIR_URL . 'build/admin-post.js', [], WPP_PLUGIN_VERSION, true );
			wp_set_script_translations( 'wppb-admin-post', 'recent-products', WPP_DIR_PATH . 'languages' );
		}
	}
}

new WPPB();

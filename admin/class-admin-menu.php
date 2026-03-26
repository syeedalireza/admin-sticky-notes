<?php
/**
 * Admin menu class.
 *
 * @package AdminStickyNotes
 */

/**
 * Admin menu class.
 */
class Admin_Sticky_Notes_Admin_Menu {

	/**
	 * Add admin menu.
	 */
	public function add_admin_menu() {
		add_menu_page(
			__( 'Sticky Notes', 'admin-sticky-notes' ),
			__( 'Sticky Notes', 'admin-sticky-notes' ),
			'edit_posts',
			'admin-sticky-notes',
			array( $this, 'display_admin_page' ),
			'dashicons-sticky',
			30
		);

		add_submenu_page(
			'admin-sticky-notes',
			__( 'All Notes', 'admin-sticky-notes' ),
			__( 'All Notes', 'admin-sticky-notes' ),
			'edit_posts',
			'admin-sticky-notes',
			array( $this, 'display_admin_page' )
		);

		add_submenu_page(
			'admin-sticky-notes',
			__( 'Kanban Board', 'admin-sticky-notes' ),
			__( 'Kanban Board', 'admin-sticky-notes' ),
			'edit_posts',
			'admin-sticky-notes-kanban',
			array( $this, 'display_kanban_page' )
		);

		add_submenu_page(
			'admin-sticky-notes',
			__( 'Settings', 'admin-sticky-notes' ),
			__( 'Settings', 'admin-sticky-notes' ),
			'manage_options',
			'admin-sticky-notes-settings',
			array( $this, 'display_settings_page' )
		);

		// Debug/Setup page (hidden from menu).
		add_submenu_page(
			null, // Hidden from menu
			__( 'Kanban Setup', 'admin-sticky-notes' ),
			__( 'Kanban Setup', 'admin-sticky-notes' ),
			'manage_options',
			'admin-sticky-notes-kanban-setup',
			array( $this, 'display_kanban_setup_page' )
		);
	}

	/**
	 * Display Kanban board page.
	 */
	public function display_kanban_page() {
		require_once ADMIN_STICKY_NOTES_PLUGIN_DIR . 'admin/partials/kanban-board.php';
	}

	/**
	 * Enqueue admin styles.
	 */
	public function enqueue_styles( $hook ) {
		if ( strpos( $hook, 'admin-sticky-notes' ) === false && 'index.php' !== $hook ) {
			return;
		}

		// Ensure Dashicons is loaded.
		wp_enqueue_style( 'dashicons' );

		wp_enqueue_style(
			'admin-sticky-notes',
			ADMIN_STICKY_NOTES_PLUGIN_URL . 'assets/css/admin.css',
			array( 'dashicons' ),
			ADMIN_STICKY_NOTES_VERSION
		);

		// Load RTL styles if needed.
		if ( is_rtl() ) {
			wp_enqueue_style(
				'admin-sticky-notes-rtl',
				ADMIN_STICKY_NOTES_PLUGIN_URL . 'assets/css/rtl.css',
				array( 'admin-sticky-notes' ),
				ADMIN_STICKY_NOTES_VERSION
			);
		}

		// Load Vazir font for Persian.
		if ( $this->is_persian_locale() ) {
			wp_enqueue_style(
				'vazir-font',
				ADMIN_STICKY_NOTES_PLUGIN_URL . 'assets/fonts/vazir/vazir.css',
				array(),
				ADMIN_STICKY_NOTES_VERSION
			);
		}

		// Load Kanban CSS if on Kanban page.
		if ( strpos( $hook, 'admin-sticky-notes-kanban' ) !== false ) {
			wp_enqueue_style(
				'admin-sticky-notes-kanban',
				ADMIN_STICKY_NOTES_PLUGIN_URL . 'assets/css/kanban.css',
				array( 'admin-sticky-notes' ),
				ADMIN_STICKY_NOTES_VERSION
			);
		}
	}

	/**
	 * Enqueue admin scripts.
	 */
	public function enqueue_scripts( $hook ) {
		if ( strpos( $hook, 'admin-sticky-notes' ) === false && 'index.php' !== $hook ) {
			return;
		}

		wp_enqueue_script(
			'admin-sticky-notes',
			ADMIN_STICKY_NOTES_PLUGIN_URL . 'assets/js/admin.js',
			array( 'jquery', 'jquery-ui-draggable', 'jquery-ui-resizable' ),
			ADMIN_STICKY_NOTES_VERSION,
			true
		);

		wp_localize_script(
			'admin-sticky-notes',
			'asnData',
			array(
				'ajaxUrl'    => admin_url( 'admin-ajax.php' ),
				'nonce'      => wp_create_nonce( 'asn_nonce' ),
				'isPersian'  => $this->is_persian_locale(),
				'isRTL'      => is_rtl(),
				'strings'    => array(
					'confirmDelete'   => __( 'Are you sure you want to delete this note?', 'admin-sticky-notes' ),
					'loading'         => __( 'Loading...', 'admin-sticky-notes' ),
					'error'           => __( 'An error occurred. Please try again.', 'admin-sticky-notes' ),
					'titleRequired'   => __( 'Title is required.', 'admin-sticky-notes' ),
					'saved'           => __( 'Saved!', 'admin-sticky-notes' ),
					'deleted'         => __( 'Deleted!', 'admin-sticky-notes' ),
					'newNote'         => __( 'New Note', 'admin-sticky-notes' ),
					'editNote'        => __( 'Edit Note', 'admin-sticky-notes' ),
					'confirmDeleteColumn' => __( 'Are you sure you want to delete this column? All cards will be moved to the first column.', 'admin-sticky-notes' ),
				),
			)
		);

		// Load Kanban JS if on Kanban page.
		if ( strpos( $hook, 'admin-sticky-notes-kanban' ) !== false ) {
			wp_enqueue_script(
				'admin-sticky-notes-kanban',
				ADMIN_STICKY_NOTES_PLUGIN_URL . 'assets/js/kanban.js',
				array( 'jquery', 'jquery-ui-sortable', 'admin-sticky-notes' ),
				ADMIN_STICKY_NOTES_VERSION,
				true
			);
		}
	}

	/**
	 * Check if current locale is Persian.
	 *
	 * @return bool
	 */
	private function is_persian_locale() {
		$locale = get_locale();
		return in_array( $locale, array( 'fa_IR', 'fa', 'per', 'fas' ), true );
	}

	/**
	 * Display admin page.
	 */
	public function display_admin_page() {
		require_once ADMIN_STICKY_NOTES_PLUGIN_DIR . 'admin/partials/admin-display.php';
	}

	/**
	 * Display settings page.
	 */
	public function display_settings_page() {
		require_once ADMIN_STICKY_NOTES_PLUGIN_DIR . 'admin/partials/settings-display.php';
	}

	/**
	 * Display Kanban setup/diagnostic page.
	 */
	public function display_kanban_setup_page() {
		require_once ADMIN_STICKY_NOTES_PLUGIN_DIR . 'admin/partials/kanban-setup.php';
	}
}


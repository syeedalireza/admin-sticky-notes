<?php
/**
 * Dashboard widget class.
 *
 * @package AdminStickyNotes
 */

/**
 * Dashboard widget class.
 */
class Admin_Sticky_Notes_Dashboard_Widget {

	/**
	 * Constructor.
	 */
	public function __construct() {
		// Ensure Dashicons is loaded on dashboard.
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_dashboard_styles' ) );
	}

	/**
	 * Enqueue dashboard styles.
	 */
	public function enqueue_dashboard_styles( $hook ) {
		// Only on dashboard page.
		if ( 'index.php' !== $hook ) {
			return;
		}

		// Ensure Dashicons is loaded.
		wp_enqueue_style( 'dashicons' );
	}

	/**
	 * Add dashboard widget.
	 */
	public function add_dashboard_widget() {
		wp_add_dashboard_widget(
			'admin_sticky_notes_widget',
			__( 'My Sticky Notes', 'admin-sticky-notes' ),
			array( $this, 'display_widget' )
		);
	}

	/**
	 * Display widget content.
	 */
	public function display_widget() {
		require_once ADMIN_STICKY_NOTES_PLUGIN_DIR . 'admin/partials/dashboard-widget.php';
	}
}


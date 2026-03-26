<?php
/**
 * The core plugin class.
 *
 * @package AdminStickyNotes
 */

/**
 * The core plugin class.
 */
class Admin_Sticky_Notes {

	/**
	 * The loader that's responsible for maintaining and registering all hooks.
	 *
	 * @var Admin_Sticky_Notes_Loader
	 */
	protected $loader;

	/**
	 * The unique identifier of this plugin.
	 *
	 * @var string
	 */
	protected $plugin_name;

	/**
	 * The current version of the plugin.
	 *
	 * @var string
	 */
	protected $version;

	/**
	 * Define the core functionality of the plugin.
	 */
	public function __construct() {
		$this->version     = ADMIN_STICKY_NOTES_VERSION;
		$this->plugin_name = 'admin-sticky-notes';

		$this->load_dependencies();
		$this->set_locale();
		$this->define_admin_hooks();
	}

	/**
	 * Load the required dependencies for this plugin.
	 */
	private function load_dependencies() {
		require_once ADMIN_STICKY_NOTES_PLUGIN_DIR . 'includes/class-i18n.php';
		require_once ADMIN_STICKY_NOTES_PLUGIN_DIR . 'includes/class-database.php';
		require_once ADMIN_STICKY_NOTES_PLUGIN_DIR . 'includes/class-columns-database.php';
		require_once ADMIN_STICKY_NOTES_PLUGIN_DIR . 'includes/class-kanban-setup.php';
		require_once ADMIN_STICKY_NOTES_PLUGIN_DIR . 'includes/class-ajax-handler.php';
		require_once ADMIN_STICKY_NOTES_PLUGIN_DIR . 'includes/class-kanban-ajax.php';
		require_once ADMIN_STICKY_NOTES_PLUGIN_DIR . 'admin/class-admin-menu.php';
		require_once ADMIN_STICKY_NOTES_PLUGIN_DIR . 'admin/class-dashboard-widget.php';
	}

	/**
	 * Define the locale for this plugin for internationalization.
	 */
	private function set_locale() {
		$plugin_i18n = new Admin_Sticky_Notes_i18n();
		add_action( 'plugins_loaded', array( $plugin_i18n, 'load_plugin_textdomain' ) );
	}

	/**
	 * Register all of the hooks related to the admin area functionality.
	 */
	private function define_admin_hooks() {
		// Ensure Dashicons is always loaded in admin.
		add_action( 'admin_enqueue_scripts', array( $this, 'ensure_dashicons' ), 1 );

		// Admin menu.
		$admin_menu = new Admin_Sticky_Notes_Admin_Menu();
		add_action( 'admin_menu', array( $admin_menu, 'add_admin_menu' ) );
		add_action( 'admin_enqueue_scripts', array( $admin_menu, 'enqueue_styles' ) );
		add_action( 'admin_enqueue_scripts', array( $admin_menu, 'enqueue_scripts' ) );

		// Dashboard widget.
		$dashboard_widget = new Admin_Sticky_Notes_Dashboard_Widget();
		add_action( 'wp_dashboard_setup', array( $dashboard_widget, 'add_dashboard_widget' ) );

		// AJAX handlers.
		$ajax_handler = new Admin_Sticky_Notes_AJAX_Handler();
		add_action( 'wp_ajax_asn_get_notes', array( $ajax_handler, 'get_notes' ) );
		add_action( 'wp_ajax_asn_save_note', array( $ajax_handler, 'save_note' ) );
		add_action( 'wp_ajax_asn_delete_note', array( $ajax_handler, 'delete_note' ) );
		add_action( 'wp_ajax_asn_toggle_complete', array( $ajax_handler, 'toggle_complete' ) );
		add_action( 'wp_ajax_asn_update_position', array( $ajax_handler, 'update_position' ) );

		// Kanban AJAX handlers.
		$kanban_ajax = new Admin_Sticky_Notes_Kanban_AJAX();
		add_action( 'wp_ajax_asn_get_kanban_data', array( $kanban_ajax, 'get_kanban_data' ) );
		add_action( 'wp_ajax_asn_move_note', array( $kanban_ajax, 'move_note' ) );
		add_action( 'wp_ajax_asn_create_column', array( $kanban_ajax, 'create_column' ) );
		add_action( 'wp_ajax_asn_update_column', array( $kanban_ajax, 'update_column' ) );
		add_action( 'wp_ajax_asn_delete_column', array( $kanban_ajax, 'delete_column' ) );
		add_action( 'wp_ajax_asn_reorder_columns', array( $kanban_ajax, 'reorder_columns' ) );
		add_action( 'wp_ajax_asn_update_card_positions', array( $kanban_ajax, 'update_card_positions' ) );
	}

	/**
	 * Ensure Dashicons is loaded.
	 */
	public function ensure_dashicons() {
		wp_enqueue_style( 'dashicons' );
	}

	/**
	 * Run the plugin.
	 */
	public function run() {
		// Plugin is loaded via hooks defined in constructor.
	}

	/**
	 * The name of the plugin.
	 *
	 * @return string
	 */
	public function get_plugin_name() {
		return $this->plugin_name;
	}

	/**
	 * Retrieve the version number of the plugin.
	 *
	 * @return string
	 */
	public function get_version() {
		return $this->version;
	}
}


<?php
/**
 * Plugin Name: Admin Sticky Notes
 * Plugin URI: https://wordpress.org/plugins/admin-sticky-notes/
 * Description: A powerful sticky notes and todo manager with Kanban Board for WordPress admin area. Create, organize, and manage your tasks efficiently like Trello! (English Version)
 * Version: 2.0.0
 * Author: Alireza Aminzadeh
 * Author URI: https://aryait.net
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: admin-sticky-notes
 * Domain Path: /languages
 * Requires at least: 5.0
 * Requires PHP: 7.2
 *
 * @package AdminStickyNotes
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

/**
 * Currently plugin version.
 */
define( 'ADMIN_STICKY_NOTES_VERSION', '2.0.0' );
define( 'ADMIN_STICKY_NOTES_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'ADMIN_STICKY_NOTES_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'ADMIN_STICKY_NOTES_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );

/**
 * The code that runs during plugin activation.
 */
function activate_admin_sticky_notes() {
	require_once ADMIN_STICKY_NOTES_PLUGIN_DIR . 'includes/class-activator.php';
	Admin_Sticky_Notes_Activator::activate();
}

/**
 * The code that runs during plugin deactivation.
 */
function deactivate_admin_sticky_notes() {
	require_once ADMIN_STICKY_NOTES_PLUGIN_DIR . 'includes/class-deactivator.php';
	Admin_Sticky_Notes_Deactivator::deactivate();
}

register_activation_hook( __FILE__, 'activate_admin_sticky_notes' );
register_deactivation_hook( __FILE__, 'deactivate_admin_sticky_notes' );

/**
 * The core plugin class.
 */
require ADMIN_STICKY_NOTES_PLUGIN_DIR . 'includes/class-admin-sticky-notes.php';

/**
 * Begins execution of the plugin.
 */
function run_admin_sticky_notes() {
	$plugin = new Admin_Sticky_Notes();
	$plugin->run();
}
run_admin_sticky_notes();


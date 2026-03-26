<?php
/**
 * Fired during plugin deactivation.
 *
 * @package AdminStickyNotes
 */

/**
 * Fired during plugin deactivation.
 */
class Admin_Sticky_Notes_Deactivator {

	/**
	 * Short Description.
	 *
	 * Long Description.
	 */
	public static function deactivate() {
		// Clear any scheduled cron jobs if we add them in the future.
		wp_clear_scheduled_hook( 'admin_sticky_notes_daily_reminder' );
	}
}


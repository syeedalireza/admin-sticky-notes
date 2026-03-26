<?php
/**
 * Define the internationalization functionality.
 *
 * @package AdminStickyNotes
 */

/**
 * Define the internationalization functionality.
 */
class Admin_Sticky_Notes_i18n {

	/**
	 * Load the plugin text domain for translation.
	 */
	public function load_plugin_textdomain() {
		load_plugin_textdomain(
			'admin-sticky-notes',
			false,
			dirname( ADMIN_STICKY_NOTES_PLUGIN_BASENAME ) . '/languages/'
		);
	}
}


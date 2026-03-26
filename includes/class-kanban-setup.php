<?php
/**
 * Kanban Setup Helper
 *
 * @package AdminStickyNotes
 */

/**
 * Kanban Setup Helper class.
 */
class Admin_Sticky_Notes_Kanban_Setup {

	/**
	 * Check if Kanban tables exist.
	 *
	 * @return bool
	 */
	public static function tables_exist() {
		global $wpdb;
		
		$columns_table = $wpdb->prefix . 'admin_sticky_notes_columns';
		$notes_table = $wpdb->prefix . 'admin_sticky_notes';

		// Check if columns table exists.
		$columns_exists = $wpdb->get_var( "SHOW TABLES LIKE '$columns_table'" ) === $columns_table;

		// Check if notes table has column_id field.
		$notes_has_column_id = $wpdb->get_var(
			$wpdb->prepare(
				"SELECT COUNT(*) FROM information_schema.COLUMNS 
				WHERE TABLE_SCHEMA = %s 
				AND TABLE_NAME = %s 
				AND COLUMN_NAME = 'column_id'",
				DB_NAME,
				$notes_table
			)
		) > 0;

		return $columns_exists && $notes_has_column_id;
	}

	/**
	 * Check if default columns exist.
	 *
	 * @return bool
	 */
	public static function default_columns_exist() {
		global $wpdb;
		$table_name = $wpdb->prefix . 'admin_sticky_notes_columns';

		$count = $wpdb->get_var( "SELECT COUNT(*) FROM $table_name WHERE is_default = 1" );

		return $count >= 4; // Should have 4 default columns.
	}

	/**
	 * Get setup status.
	 *
	 * @return array
	 */
	public static function get_status() {
		return array(
			'tables_exist'          => self::tables_exist(),
			'default_columns_exist' => self::default_columns_exist(),
			'ready'                 => self::tables_exist() && self::default_columns_exist(),
		);
	}

	/**
	 * Run setup if needed.
	 *
	 * @return bool
	 */
	public static function maybe_setup() {
		$status = self::get_status();

		if ( ! $status['ready'] ) {
			// Trigger activation.
			require_once ADMIN_STICKY_NOTES_PLUGIN_DIR . 'includes/class-activator.php';
			Admin_Sticky_Notes_Activator::activate();
			
			return true;
		}

		return false;
	}

	/**
	 * Get diagnostic info for debugging.
	 *
	 * @return array
	 */
	public static function get_diagnostic_info() {
		global $wpdb;

		$columns_table = $wpdb->prefix . 'admin_sticky_notes_columns';
		$notes_table = $wpdb->prefix . 'admin_sticky_notes';

		$status = self::get_status();

		// Count columns.
		$total_columns = 0;
		$default_columns = 0;
		if ( $status['tables_exist'] ) {
			$total_columns = $wpdb->get_var( "SELECT COUNT(*) FROM $columns_table" );
			$default_columns = $wpdb->get_var( "SELECT COUNT(*) FROM $columns_table WHERE is_default = 1" );
		}

		// Count notes.
		$total_notes = $wpdb->get_var( "SELECT COUNT(*) FROM $notes_table" );
		$notes_with_column = $wpdb->get_var( "SELECT COUNT(*) FROM $notes_table WHERE column_id IS NOT NULL" );

		return array(
			'status'              => $status,
			'total_columns'       => (int) $total_columns,
			'default_columns'     => (int) $default_columns,
			'total_notes'         => (int) $total_notes,
			'notes_with_column'   => (int) $notes_with_column,
			'notes_without_column' => (int) ( $total_notes - $notes_with_column ),
			'wordpress_version'   => get_bloginfo( 'version' ),
			'php_version'         => PHP_VERSION,
			'plugin_version'      => ADMIN_STICKY_NOTES_VERSION,
		);
	}
}


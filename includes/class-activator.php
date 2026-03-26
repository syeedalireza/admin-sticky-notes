<?php
/**
 * Fired during plugin activation.
 *
 * @package AdminStickyNotes
 */

/**
 * Fired during plugin activation.
 */
class Admin_Sticky_Notes_Activator {

	/**
	 * Short Description.
	 *
	 * Long Description.
	 */
	public static function activate() {
		global $wpdb;

		$charset_collate = $wpdb->get_charset_collate();

		// Create columns table.
		$columns_table = $wpdb->prefix . 'admin_sticky_notes_columns';
		$sql_columns = "CREATE TABLE $columns_table (
			id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
			user_id bigint(20) UNSIGNED NOT NULL,
			title varchar(255) NOT NULL,
			slug varchar(255) NOT NULL,
			color varchar(20) DEFAULT 'blue',
			position int(11) DEFAULT 0,
			is_default tinyint(1) DEFAULT 0,
			created_at datetime DEFAULT CURRENT_TIMESTAMP,
			updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
			PRIMARY KEY  (id),
			KEY user_id (user_id),
			KEY position (position)
		) $charset_collate;";

		// Create notes table.
		$notes_table = $wpdb->prefix . 'admin_sticky_notes';
		$sql_notes = "CREATE TABLE $notes_table (
			id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
			user_id bigint(20) UNSIGNED NOT NULL,
			column_id bigint(20) UNSIGNED DEFAULT NULL,
			title varchar(255) NOT NULL,
			content longtext NOT NULL,
			note_type varchar(50) DEFAULT 'note',
			priority varchar(20) DEFAULT 'medium',
			color varchar(20) DEFAULT 'yellow',
			category varchar(100) DEFAULT '',
			tags text DEFAULT '',
			is_public tinyint(1) DEFAULT 0,
			is_completed tinyint(1) DEFAULT 0,
			due_date datetime DEFAULT NULL,
			checklist longtext DEFAULT NULL,
			position_x int(11) DEFAULT 0,
			position_y int(11) DEFAULT 0,
			board_position int(11) DEFAULT 0,
			is_minimized tinyint(1) DEFAULT 0,
			assigned_to text DEFAULT NULL,
			created_at datetime DEFAULT CURRENT_TIMESTAMP,
			updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
			PRIMARY KEY  (id),
			KEY user_id (user_id),
			KEY column_id (column_id),
			KEY note_type (note_type),
			KEY priority (priority),
			KEY is_public (is_public),
			KEY is_completed (is_completed),
			KEY due_date (due_date),
			KEY board_position (board_position)
		) $charset_collate;";

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		dbDelta( $sql_columns );
		dbDelta( $sql_notes );

		// Save plugin version.
		add_option( 'admin_sticky_notes_version', ADMIN_STICKY_NOTES_VERSION );

		// Create default columns for all users (or you can create per user).
		self::create_default_columns();

		// Set default options.
		$default_settings = array(
			'default_color'           => 'yellow',
			'default_priority'        => 'medium',
			'enable_notifications'    => true,
			'enable_email_reminders'  => false,
			'dashboard_widget_limit'  => 5,
			'auto_save_interval'      => 30,
			'show_on_all_admin_pages' => false,
			'kanban_view_enabled'     => true,
		);

		add_option( 'admin_sticky_notes_settings', $default_settings );
	}

	/**
	 * Create default Kanban columns.
	 */
	private static function create_default_columns() {
		global $wpdb;
		$table_name = $wpdb->prefix . 'admin_sticky_notes_columns';

		// Check if default columns already exist.
		$existing = $wpdb->get_var( "SELECT COUNT(*) FROM $table_name WHERE is_default = 1" );
		
		if ( $existing > 0 ) {
			return; // Already created.
		}

		// Default columns (Trello-style).
		$default_columns = array(
			array(
				'title'      => __( 'To Do', 'admin-sticky-notes' ),
				'slug'       => 'todo',
				'color'      => 'blue',
				'position'   => 0,
				'is_default' => 1,
			),
			array(
				'title'      => __( 'In Progress', 'admin-sticky-notes' ),
				'slug'       => 'in-progress',
				'color'      => 'orange',
				'position'   => 1,
				'is_default' => 1,
			),
			array(
				'title'      => __( 'Review', 'admin-sticky-notes' ),
				'slug'       => 'review',
				'color'      => 'purple',
				'position'   => 2,
				'is_default' => 1,
			),
			array(
				'title'      => __( 'Done', 'admin-sticky-notes' ),
				'slug'       => 'done',
				'color'      => 'green',
				'position'   => 3,
				'is_default' => 1,
			),
		);

		foreach ( $default_columns as $column ) {
			$wpdb->insert(
				$table_name,
				array(
					'user_id'    => 0, // 0 = global/default columns.
					'title'      => $column['title'],
					'slug'       => $column['slug'],
					'color'      => $column['color'],
					'position'   => $column['position'],
					'is_default' => $column['is_default'],
				),
				array( '%d', '%s', '%s', '%s', '%d', '%d' )
			);
		}
	}
}


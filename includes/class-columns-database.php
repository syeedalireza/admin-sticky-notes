<?php
/**
 * Columns database operations class.
 *
 * @package AdminStickyNotes
 */

/**
 * Columns database operations class.
 */
class Admin_Sticky_Notes_Columns_Database {

	/**
	 * Get table name.
	 *
	 * @return string
	 */
	private static function get_table_name() {
		global $wpdb;
		return $wpdb->prefix . 'admin_sticky_notes_columns';
	}

	/**
	 * Get all columns.
	 *
	 * @param int $user_id User ID (0 for default columns).
	 * @return array
	 */
	public static function get_columns( $user_id = 0 ) {
		global $wpdb;
		$table_name = self::get_table_name();

		// Get default columns + user's custom columns.
		$columns = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT * FROM $table_name 
				WHERE user_id = 0 OR user_id = %d 
				ORDER BY position ASC",
				$user_id
			)
		);

		return $columns;
	}

	/**
	 * Get a single column by ID.
	 *
	 * @param int $column_id Column ID.
	 * @return object|null
	 */
	public static function get_column( $column_id ) {
		global $wpdb;
		$table_name = self::get_table_name();

		return $wpdb->get_row(
			$wpdb->prepare(
				"SELECT * FROM $table_name WHERE id = %d",
				$column_id
			)
		);
	}

	/**
	 * Insert a new column.
	 *
	 * @param array $data Column data.
	 * @return int|false
	 */
	public static function insert_column( $data ) {
		global $wpdb;
		$table_name = self::get_table_name();

		$defaults = array(
			'user_id'    => get_current_user_id(),
			'title'      => '',
			'slug'       => '',
			'color'      => 'blue',
			'position'   => 0,
			'is_default' => 0,
		);

		$data = wp_parse_args( $data, $defaults );

		// Auto-generate slug if not provided.
		if ( empty( $data['slug'] ) && ! empty( $data['title'] ) ) {
			$data['slug'] = sanitize_title( $data['title'] );
		}

		$inserted = $wpdb->insert(
			$table_name,
			$data,
			array(
				'%d', // user_id
				'%s', // title
				'%s', // slug
				'%s', // color
				'%d', // position
				'%d', // is_default
			)
		);

		return $inserted ? $wpdb->insert_id : false;
	}

	/**
	 * Update a column.
	 *
	 * @param int   $column_id Column ID.
	 * @param array $data Column data.
	 * @return bool
	 */
	public static function update_column( $column_id, $data ) {
		global $wpdb;
		$table_name = self::get_table_name();

		$updated = $wpdb->update(
			$table_name,
			$data,
			array( 'id' => $column_id ),
			null,
			array( '%d' )
		);

		return false !== $updated;
	}

	/**
	 * Delete a column.
	 *
	 * @param int $column_id Column ID.
	 * @return bool
	 */
	public static function delete_column( $column_id ) {
		global $wpdb;
		$table_name = self::get_table_name();

		// Don't delete default columns.
		$column = self::get_column( $column_id );
		if ( $column && $column->is_default ) {
			return false;
		}

		// Move notes in this column to first column.
		$notes_table = $wpdb->prefix . 'admin_sticky_notes';
		$first_column = self::get_first_column();
		if ( $first_column ) {
			$wpdb->update(
				$notes_table,
				array( 'column_id' => $first_column->id ),
				array( 'column_id' => $column_id ),
				array( '%d' ),
				array( '%d' )
			);
		}

		$deleted = $wpdb->delete(
			$table_name,
			array( 'id' => $column_id ),
			array( '%d' )
		);

		return false !== $deleted;
	}

	/**
	 * Get first column.
	 *
	 * @return object|null
	 */
	public static function get_first_column() {
		global $wpdb;
		$table_name = self::get_table_name();

		return $wpdb->get_row(
			"SELECT * FROM $table_name ORDER BY position ASC LIMIT 1"
		);
	}

	/**
	 * Update columns positions.
	 *
	 * @param array $positions Array of column_id => position.
	 * @return bool
	 */
	public static function update_positions( $positions ) {
		global $wpdb;
		$table_name = self::get_table_name();

		foreach ( $positions as $column_id => $position ) {
			$wpdb->update(
				$table_name,
				array( 'position' => $position ),
				array( 'id' => $column_id ),
				array( '%d' ),
				array( '%d' )
			);
		}

		return true;
	}
}


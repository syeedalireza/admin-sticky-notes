<?php
/**
 * Database operations class.
 *
 * @package AdminStickyNotes
 */

/**
 * Database operations class.
 */
class Admin_Sticky_Notes_Database {

	/**
	 * Get table name.
	 *
	 * @return string
	 */
	private static function get_table_name() {
		global $wpdb;
		return $wpdb->prefix . 'admin_sticky_notes';
	}

	/**
	 * Get all notes for current user or public notes.
	 *
	 * @param array $args Query arguments.
	 * @return array
	 */
	public static function get_notes( $args = array() ) {
		global $wpdb;
		$table_name = self::get_table_name();

		$defaults = array(
			'user_id'      => get_current_user_id(),
			'include_public' => true,
			'note_type'    => '',
			'priority'     => '',
			'category'     => '',
			'is_completed' => '',
			'search'       => '',
			'limit'        => 100,
			'offset'       => 0,
			'orderby'      => 'created_at',
			'order'        => 'DESC',
		);

		$args = wp_parse_args( $args, $defaults );

		$where = array();
		$where_values = array();

		// User filter - personal or public notes.
		if ( $args['include_public'] ) {
			$where[] = '(user_id = %d OR is_public = 1)';
			$where_values[] = $args['user_id'];
		} else {
			$where[] = 'user_id = %d';
			$where_values[] = $args['user_id'];
		}

		// Type filter.
		if ( ! empty( $args['note_type'] ) ) {
			$where[] = 'note_type = %s';
			$where_values[] = $args['note_type'];
		}

		// Priority filter.
		if ( ! empty( $args['priority'] ) ) {
			$where[] = 'priority = %s';
			$where_values[] = $args['priority'];
		}

		// Category filter.
		if ( ! empty( $args['category'] ) ) {
			$where[] = 'category = %s';
			$where_values[] = $args['category'];
		}

		// Completed filter.
		if ( $args['is_completed'] !== '' ) {
			$where[] = 'is_completed = %d';
			$where_values[] = $args['is_completed'];
		}

		// Search.
		if ( ! empty( $args['search'] ) ) {
			$where[] = '(title LIKE %s OR content LIKE %s)';
			$search_term = '%' . $wpdb->esc_like( $args['search'] ) . '%';
			$where_values[] = $search_term;
			$where_values[] = $search_term;
		}

		$where_clause = 'WHERE ' . implode( ' AND ', $where );

		$allowed_orderby = array( 'created_at', 'updated_at', 'title', 'priority', 'due_date' );
		$orderby = in_array( $args['orderby'], $allowed_orderby, true ) ? $args['orderby'] : 'created_at';
		
		$order = 'DESC' === strtoupper( $args['order'] ) ? 'DESC' : 'ASC';

		$limit = absint( $args['limit'] );
		$offset = absint( $args['offset'] );

		$query = "SELECT * FROM $table_name $where_clause ORDER BY $orderby $order LIMIT $limit OFFSET $offset";

		if ( ! empty( $where_values ) ) {
			$query = $wpdb->prepare( $query, $where_values ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
		}

		return $wpdb->get_results( $query ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
	}

	/**
	 * Get a single note by ID.
	 *
	 * @param int $note_id Note ID.
	 * @return object|null
	 */
	public static function get_note( $note_id ) {
		global $wpdb;
		$table_name = self::get_table_name();

		return $wpdb->get_row(
			$wpdb->prepare(
				"SELECT * FROM $table_name WHERE id = %d",
				$note_id
			)
		);
	}

	/**
	 * Insert a new note.
	 *
	 * @param array $data Note data.
	 * @return int|false
	 */
	public static function insert_note( $data ) {
		global $wpdb;
		$table_name = self::get_table_name();

		$defaults = array(
			'user_id'      => get_current_user_id(),
			'title'        => '',
			'content'      => '',
			'note_type'    => 'note',
			'priority'     => 'medium',
			'color'        => 'yellow',
			'category'     => '',
			'tags'         => '',
			'is_public'    => 0,
			'is_completed' => 0,
			'due_date'     => null,
			'checklist'    => null,
			'position_x'   => 0,
			'position_y'   => 0,
			'is_minimized' => 0,
			'assigned_to'  => null,
		);

		$data = wp_parse_args( $data, $defaults );

		$inserted = $wpdb->insert(
			$table_name,
			$data,
			array(
				'%d', // user_id
				'%s', // title
				'%s', // content
				'%s', // note_type
				'%s', // priority
				'%s', // color
				'%s', // category
				'%s', // tags
				'%d', // is_public
				'%d', // is_completed
				'%s', // due_date
				'%s', // checklist
				'%d', // position_x
				'%d', // position_y
				'%d', // is_minimized
				'%s', // assigned_to
			)
		);

		return $inserted ? $wpdb->insert_id : false;
	}

	/**
	 * Update a note.
	 *
	 * @param int   $note_id Note ID.
	 * @param array $data Note data.
	 * @return bool
	 */
	public static function update_note( $note_id, $data ) {
		global $wpdb;
		$table_name = self::get_table_name();

		$updated = $wpdb->update(
			$table_name,
			$data,
			array( 'id' => $note_id ),
			null,
			array( '%d' )
		);

		return false !== $updated;
	}

	/**
	 * Delete a note.
	 *
	 * @param int $note_id Note ID.
	 * @return bool
	 */
	public static function delete_note( $note_id ) {
		global $wpdb;
		$table_name = self::get_table_name();

		$deleted = $wpdb->delete(
			$table_name,
			array( 'id' => $note_id ),
			array( '%d' )
		);

		return false !== $deleted;
	}

	/**
	 * Get notes count.
	 *
	 * @param array $args Query arguments.
	 * @return int
	 */
	public static function get_notes_count( $args = array() ) {
		global $wpdb;
		$table_name = self::get_table_name();

		$defaults = array(
			'user_id'      => get_current_user_id(),
			'include_public' => true,
			'is_completed' => '',
		);

		$args = wp_parse_args( $args, $defaults );

		$where = array();
		$where_values = array();

		if ( $args['include_public'] ) {
			$where[] = '(user_id = %d OR is_public = 1)';
			$where_values[] = $args['user_id'];
		} else {
			$where[] = 'user_id = %d';
			$where_values[] = $args['user_id'];
		}

		if ( $args['is_completed'] !== '' ) {
			$where[] = 'is_completed = %d';
			$where_values[] = $args['is_completed'];
		}

		$where_clause = 'WHERE ' . implode( ' AND ', $where );

		$query = "SELECT COUNT(*) FROM $table_name $where_clause";

		if ( ! empty( $where_values ) ) {
			$query = $wpdb->prepare( $query, $where_values ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
		}

		return (int) $wpdb->get_var( $query ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
	}
}


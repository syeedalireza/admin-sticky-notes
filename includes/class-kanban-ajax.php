<?php
/**
 * Kanban AJAX handler class.
 *
 * @package AdminStickyNotes
 */

/**
 * Kanban AJAX handler class.
 */
class Admin_Sticky_Notes_Kanban_AJAX {

	/**
	 * Get Kanban board data.
	 */
	public function get_kanban_data() {
		check_ajax_referer( 'asn_nonce', 'nonce' );

		if ( ! current_user_can( 'edit_posts' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied.', 'admin-sticky-notes' ) ) );
		}

		$user_id = get_current_user_id();

		// Get columns.
		$columns = Admin_Sticky_Notes_Columns_Database::get_columns( $user_id );

		// Get notes for each column.
		$kanban_data = array();
		
		foreach ( $columns as $column ) {
			$notes = Admin_Sticky_Notes_Database::get_notes(
				array(
					'user_id' => $user_id,
					'orderby' => 'board_position',
					'order'   => 'ASC',
					'limit'   => 1000,
				)
			);

			// Filter notes for this column.
			$column_notes = array_filter(
				$notes,
				function( $note ) use ( $column ) {
					return $note->column_id == $column->id;
				}
			);

			$kanban_data[] = array(
				'column' => $column,
				'notes'  => array_values( $column_notes ),
			);
		}

		wp_send_json_success( array( 'data' => $kanban_data ) );
	}

	/**
	 * Move note to another column.
	 */
	public function move_note() {
		check_ajax_referer( 'asn_nonce', 'nonce' );

		if ( ! current_user_can( 'edit_posts' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied.', 'admin-sticky-notes' ) ) );
		}

		$note_id    = isset( $_POST['note_id'] ) ? absint( $_POST['note_id'] ) : 0;
		$column_id  = isset( $_POST['column_id'] ) ? absint( $_POST['column_id'] ) : 0;
		$position   = isset( $_POST['position'] ) ? absint( $_POST['position'] ) : 0;

		if ( ! $note_id || ! $column_id ) {
			wp_send_json_error( array( 'message' => __( 'Invalid data.', 'admin-sticky-notes' ) ) );
		}

		// Update note.
		$result = Admin_Sticky_Notes_Database::update_note(
			$note_id,
			array(
				'column_id'      => $column_id,
				'board_position' => $position,
			)
		);

		if ( $result ) {
			wp_send_json_success( array( 'message' => __( 'Note moved successfully.', 'admin-sticky-notes' ) ) );
		} else {
			wp_send_json_error( array( 'message' => __( 'Failed to move note.', 'admin-sticky-notes' ) ) );
		}
	}

	/**
	 * Create a new column.
	 */
	public function create_column() {
		check_ajax_referer( 'asn_nonce', 'nonce' );

		if ( ! current_user_can( 'edit_posts' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied.', 'admin-sticky-notes' ) ) );
		}

		$title = isset( $_POST['title'] ) ? sanitize_text_field( wp_unslash( $_POST['title'] ) ) : '';
		$color = isset( $_POST['color'] ) ? sanitize_text_field( wp_unslash( $_POST['color'] ) ) : 'blue';

		if ( empty( $title ) ) {
			wp_send_json_error( array( 'message' => __( 'Column title is required.', 'admin-sticky-notes' ) ) );
		}

		// Get max position.
		global $wpdb;
		$table_name = $wpdb->prefix . 'admin_sticky_notes_columns';
		$max_position = $wpdb->get_var(
			$wpdb->prepare(
				"SELECT MAX(position) FROM $table_name WHERE user_id = %d OR user_id = 0",
				get_current_user_id()
			)
		);

		// Handle NULL case (empty table).
		$next_position = ( null === $max_position ) ? 0 : ( $max_position + 1 );

		$column_id = Admin_Sticky_Notes_Columns_Database::insert_column(
			array(
				'title'    => $title,
				'color'    => $color,
				'position' => $next_position,
			)
		);

		if ( $column_id ) {
			$column = Admin_Sticky_Notes_Columns_Database::get_column( $column_id );
			wp_send_json_success(
				array(
					'message' => __( 'Column created successfully.', 'admin-sticky-notes' ),
					'column'  => $column,
				)
			);
		} else {
			wp_send_json_error( array( 'message' => __( 'Failed to create column.', 'admin-sticky-notes' ) ) );
		}
	}

	/**
	 * Update a column.
	 */
	public function update_column() {
		check_ajax_referer( 'asn_nonce', 'nonce' );

		if ( ! current_user_can( 'edit_posts' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied.', 'admin-sticky-notes' ) ) );
		}

		$column_id = isset( $_POST['column_id'] ) ? absint( $_POST['column_id'] ) : 0;
		$title     = isset( $_POST['title'] ) ? sanitize_text_field( wp_unslash( $_POST['title'] ) ) : '';
		$color     = isset( $_POST['color'] ) ? sanitize_text_field( wp_unslash( $_POST['color'] ) ) : '';

		if ( ! $column_id || empty( $title ) ) {
			wp_send_json_error( array( 'message' => __( 'Invalid data.', 'admin-sticky-notes' ) ) );
		}

		$data = array( 'title' => $title );
		if ( ! empty( $color ) ) {
			$data['color'] = $color;
		}

		$result = Admin_Sticky_Notes_Columns_Database::update_column( $column_id, $data );

		if ( $result ) {
			wp_send_json_success( array( 'message' => __( 'Column updated successfully.', 'admin-sticky-notes' ) ) );
		} else {
			wp_send_json_error( array( 'message' => __( 'Failed to update column.', 'admin-sticky-notes' ) ) );
		}
	}

	/**
	 * Delete a column.
	 */
	public function delete_column() {
		check_ajax_referer( 'asn_nonce', 'nonce' );

		if ( ! current_user_can( 'edit_posts' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied.', 'admin-sticky-notes' ) ) );
		}

		$column_id = isset( $_POST['column_id'] ) ? absint( $_POST['column_id'] ) : 0;

		if ( ! $column_id ) {
			wp_send_json_error( array( 'message' => __( 'Invalid column ID.', 'admin-sticky-notes' ) ) );
		}

		$result = Admin_Sticky_Notes_Columns_Database::delete_column( $column_id );

		if ( $result ) {
			wp_send_json_success( array( 'message' => __( 'Column deleted successfully.', 'admin-sticky-notes' ) ) );
		} else {
			wp_send_json_error( array( 'message' => __( 'Cannot delete default column or column not found.', 'admin-sticky-notes' ) ) );
		}
	}

	/**
	 * Reorder columns.
	 */
	public function reorder_columns() {
		check_ajax_referer( 'asn_nonce', 'nonce' );

		if ( ! current_user_can( 'edit_posts' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied.', 'admin-sticky-notes' ) ) );
		}

		$order = isset( $_POST['order'] ) ? json_decode( wp_unslash( $_POST['order'] ), true ) : array();

		if ( empty( $order ) || ! is_array( $order ) ) {
			wp_send_json_error( array( 'message' => __( 'Invalid order data.', 'admin-sticky-notes' ) ) );
		}

		$positions = array();
		foreach ( $order as $index => $column_id ) {
			$positions[ absint( $column_id ) ] = $index;
		}

		Admin_Sticky_Notes_Columns_Database::update_positions( $positions );

		wp_send_json_success( array( 'message' => __( 'Columns reordered successfully.', 'admin-sticky-notes' ) ) );
	}

	/**
	 * Update card positions within a column.
	 */
	public function update_card_positions() {
		check_ajax_referer( 'asn_nonce', 'nonce' );

		if ( ! current_user_can( 'edit_posts' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied.', 'admin-sticky-notes' ) ) );
		}

		$positions = isset( $_POST['positions'] ) ? json_decode( wp_unslash( $_POST['positions'] ), true ) : array();

		if ( empty( $positions ) || ! is_array( $positions ) ) {
			wp_send_json_error( array( 'message' => __( 'Invalid position data.', 'admin-sticky-notes' ) ) );
		}

		foreach ( $positions as $note_id => $position ) {
			Admin_Sticky_Notes_Database::update_note(
				absint( $note_id ),
				array( 'board_position' => absint( $position ) )
			);
		}

		wp_send_json_success( array( 'message' => __( 'Positions updated successfully.', 'admin-sticky-notes' ) ) );
	}
}


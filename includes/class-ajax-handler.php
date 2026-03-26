<?php
/**
 * AJAX handler class.
 *
 * @package AdminStickyNotes
 */

/**
 * AJAX handler class.
 */
class Admin_Sticky_Notes_AJAX_Handler {

	/**
	 * Get notes via AJAX.
	 */
	public function get_notes() {
		check_ajax_referer( 'asn_nonce', 'nonce' );

		if ( ! current_user_can( 'edit_posts' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied.', 'admin-sticky-notes' ) ) );
		}

		$args = array(
			'search'       => isset( $_POST['search'] ) ? sanitize_text_field( wp_unslash( $_POST['search'] ) ) : '',
			'note_type'    => isset( $_POST['note_type'] ) ? sanitize_text_field( wp_unslash( $_POST['note_type'] ) ) : '',
			'priority'     => isset( $_POST['priority'] ) ? sanitize_text_field( wp_unslash( $_POST['priority'] ) ) : '',
			'category'     => isset( $_POST['category'] ) ? sanitize_text_field( wp_unslash( $_POST['category'] ) ) : '',
			'is_completed' => ( isset( $_POST['is_completed'] ) && $_POST['is_completed'] !== '' ) ? absint( $_POST['is_completed'] ) : '',
		);

		$notes = Admin_Sticky_Notes_Database::get_notes( $args );

		wp_send_json_success( array( 'notes' => $notes ) );
	}

	/**
	 * Save note via AJAX.
	 */
	public function save_note() {
		check_ajax_referer( 'asn_nonce', 'nonce' );

		if ( ! current_user_can( 'edit_posts' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied.', 'admin-sticky-notes' ) ) );
		}

		$note_id = isset( $_POST['note_id'] ) ? absint( $_POST['note_id'] ) : 0;

		$data = array(
			'title'          => isset( $_POST['title'] ) ? sanitize_text_field( wp_unslash( $_POST['title'] ) ) : '',
			'content'        => isset( $_POST['content'] ) ? wp_kses_post( wp_unslash( $_POST['content'] ) ) : '',
			'note_type'      => isset( $_POST['note_type'] ) ? sanitize_text_field( wp_unslash( $_POST['note_type'] ) ) : 'note',
			'priority'       => isset( $_POST['priority'] ) ? sanitize_text_field( wp_unslash( $_POST['priority'] ) ) : 'medium',
			'color'          => isset( $_POST['color'] ) ? sanitize_text_field( wp_unslash( $_POST['color'] ) ) : 'yellow',
			'category'       => isset( $_POST['category'] ) ? sanitize_text_field( wp_unslash( $_POST['category'] ) ) : '',
			'tags'           => isset( $_POST['tags'] ) ? sanitize_text_field( wp_unslash( $_POST['tags'] ) ) : '',
			'is_public'      => isset( $_POST['is_public'] ) ? absint( $_POST['is_public'] ) : 0,
			'due_date'       => isset( $_POST['due_date'] ) ? sanitize_text_field( wp_unslash( $_POST['due_date'] ) ) : null,
			'checklist'      => isset( $_POST['checklist'] ) ? wp_json_encode( json_decode( wp_unslash( $_POST['checklist'] ) ) ) : null,
			'column_id'      => isset( $_POST['column_id'] ) ? absint( $_POST['column_id'] ) : null,
			'board_position' => isset( $_POST['board_position'] ) ? absint( $_POST['board_position'] ) : 0,
		);

		// Validate required fields.
		if ( empty( $data['title'] ) ) {
			wp_send_json_error( array( 'message' => __( 'Title is required.', 'admin-sticky-notes' ) ) );
		}

		if ( $note_id ) {
			// Update existing note.
			$note = Admin_Sticky_Notes_Database::get_note( $note_id );
			
			if ( ! $note ) {
				wp_send_json_error( array( 'message' => __( 'Note not found.', 'admin-sticky-notes' ) ) );
			}

			// Check permission.
			if ( $note->user_id !== get_current_user_id() && ! current_user_can( 'manage_options' ) ) {
				wp_send_json_error( array( 'message' => __( 'Permission denied.', 'admin-sticky-notes' ) ) );
			}

			$result = Admin_Sticky_Notes_Database::update_note( $note_id, $data );

			if ( $result ) {
				wp_send_json_success( array(
					'message' => __( 'Note updated successfully.', 'admin-sticky-notes' ),
					'note_id' => $note_id,
				) );
			} else {
				wp_send_json_error( array( 'message' => __( 'Failed to update note.', 'admin-sticky-notes' ) ) );
			}
		} else {
			// Create new note.
			$data['user_id'] = get_current_user_id();
			$note_id = Admin_Sticky_Notes_Database::insert_note( $data );

			if ( $note_id ) {
				wp_send_json_success( array(
					'message' => __( 'Note created successfully.', 'admin-sticky-notes' ),
					'note_id' => $note_id,
				) );
			} else {
				wp_send_json_error( array( 'message' => __( 'Failed to create note.', 'admin-sticky-notes' ) ) );
			}
		}
	}

	/**
	 * Delete note via AJAX.
	 */
	public function delete_note() {
		check_ajax_referer( 'asn_nonce', 'nonce' );

		if ( ! current_user_can( 'edit_posts' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied.', 'admin-sticky-notes' ) ) );
		}

		$note_id = isset( $_POST['note_id'] ) ? absint( $_POST['note_id'] ) : 0;

		if ( ! $note_id ) {
			wp_send_json_error( array( 'message' => __( 'Invalid note ID.', 'admin-sticky-notes' ) ) );
		}

		$note = Admin_Sticky_Notes_Database::get_note( $note_id );

		if ( ! $note ) {
			wp_send_json_error( array( 'message' => __( 'Note not found.', 'admin-sticky-notes' ) ) );
		}

		// Check permission.
		if ( $note->user_id !== get_current_user_id() && ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied.', 'admin-sticky-notes' ) ) );
		}

		$result = Admin_Sticky_Notes_Database::delete_note( $note_id );

		if ( $result ) {
			wp_send_json_success( array( 'message' => __( 'Note deleted successfully.', 'admin-sticky-notes' ) ) );
		} else {
			wp_send_json_error( array( 'message' => __( 'Failed to delete note.', 'admin-sticky-notes' ) ) );
		}
	}

	/**
	 * Toggle note completion status.
	 */
	public function toggle_complete() {
		check_ajax_referer( 'asn_nonce', 'nonce' );

		if ( ! current_user_can( 'edit_posts' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied.', 'admin-sticky-notes' ) ) );
		}

		$note_id = isset( $_POST['note_id'] ) ? absint( $_POST['note_id'] ) : 0;

		if ( ! $note_id ) {
			wp_send_json_error( array( 'message' => __( 'Invalid note ID.', 'admin-sticky-notes' ) ) );
		}

		$note = Admin_Sticky_Notes_Database::get_note( $note_id );

		if ( ! $note ) {
			wp_send_json_error( array( 'message' => __( 'Note not found.', 'admin-sticky-notes' ) ) );
		}

		$new_status = $note->is_completed ? 0 : 1;

		$result = Admin_Sticky_Notes_Database::update_note( $note_id, array( 'is_completed' => $new_status ) );

		if ( $result ) {
			wp_send_json_success( array(
				'message'      => __( 'Status updated.', 'admin-sticky-notes' ),
				'is_completed' => $new_status,
			) );
		} else {
			wp_send_json_error( array( 'message' => __( 'Failed to update status.', 'admin-sticky-notes' ) ) );
		}
	}

	/**
	 * Update note position.
	 */
	public function update_position() {
		check_ajax_referer( 'asn_nonce', 'nonce' );

		if ( ! current_user_can( 'edit_posts' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied.', 'admin-sticky-notes' ) ) );
		}

		$note_id    = isset( $_POST['note_id'] ) ? absint( $_POST['note_id'] ) : 0;
		$position_x = isset( $_POST['position_x'] ) ? absint( $_POST['position_x'] ) : 0;
		$position_y = isset( $_POST['position_y'] ) ? absint( $_POST['position_y'] ) : 0;

		if ( ! $note_id ) {
			wp_send_json_error( array( 'message' => __( 'Invalid note ID.', 'admin-sticky-notes' ) ) );
		}

		$result = Admin_Sticky_Notes_Database::update_note(
			$note_id,
			array(
				'position_x' => $position_x,
				'position_y' => $position_y,
			)
		);

		if ( $result ) {
			wp_send_json_success( array( 'message' => __( 'Position updated.', 'admin-sticky-notes' ) ) );
		} else {
			wp_send_json_error( array( 'message' => __( 'Failed to update position.', 'admin-sticky-notes' ) ) );
		}
	}
}


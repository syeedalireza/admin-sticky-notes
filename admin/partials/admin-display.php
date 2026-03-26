<?php
/**
 * Admin page template.
 *
 * @package AdminStickyNotes
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}
?>

<div class="wrap asn-admin-page">
	<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>

	<div class="asn-toolbar">
		<button type="button" class="button button-primary asn-add-note">
			<span class="dashicons dashicons-plus-alt"></span>
			<?php esc_html_e( 'Add New Note', 'admin-sticky-notes' ); ?>
		</button>

		<div class="asn-filters">
			<input type="text" class="asn-search" placeholder="<?php esc_attr_e( 'Search notes...', 'admin-sticky-notes' ); ?>">
			
			<select class="asn-filter-type">
				<option value=""><?php esc_html_e( 'All Types', 'admin-sticky-notes' ); ?></option>
				<option value="note"><?php esc_html_e( 'Note', 'admin-sticky-notes' ); ?></option>
				<option value="todo"><?php esc_html_e( 'Todo', 'admin-sticky-notes' ); ?></option>
				<option value="reminder"><?php esc_html_e( 'Reminder', 'admin-sticky-notes' ); ?></option>
				<option value="important"><?php esc_html_e( 'Important', 'admin-sticky-notes' ); ?></option>
			</select>

			<select class="asn-filter-priority">
				<option value=""><?php esc_html_e( 'All Priorities', 'admin-sticky-notes' ); ?></option>
				<option value="low"><?php esc_html_e( 'Low', 'admin-sticky-notes' ); ?></option>
				<option value="medium"><?php esc_html_e( 'Medium', 'admin-sticky-notes' ); ?></option>
				<option value="high"><?php esc_html_e( 'High', 'admin-sticky-notes' ); ?></option>
				<option value="urgent"><?php esc_html_e( 'Urgent', 'admin-sticky-notes' ); ?></option>
			</select>

			<select class="asn-filter-status">
				<option value=""><?php esc_html_e( 'All Status', 'admin-sticky-notes' ); ?></option>
				<option value="0"><?php esc_html_e( 'Active', 'admin-sticky-notes' ); ?></option>
				<option value="1"><?php esc_html_e( 'Completed', 'admin-sticky-notes' ); ?></option>
			</select>

			<button type="button" class="button asn-apply-filters"><?php esc_html_e( 'Filter', 'admin-sticky-notes' ); ?></button>
		</div>
	</div>

	<div class="asn-notes-container">
		<div class="asn-loading">
			<span class="spinner is-active"></span>
			<?php esc_html_e( 'Loading notes...', 'admin-sticky-notes' ); ?>
		</div>
		<div class="asn-notes-grid"></div>
		<div class="asn-no-notes" style="display: none;">
			<p><?php esc_html_e( 'No notes found. Create your first note!', 'admin-sticky-notes' ); ?></p>
		</div>
	</div>
</div>

<!-- Note Modal -->
<div id="asn-note-modal" class="asn-modal" style="display: none;">
	<div class="asn-modal-content">
		<div class="asn-modal-header">
			<h2 class="asn-modal-title"><?php esc_html_e( 'New Note', 'admin-sticky-notes' ); ?></h2>
			<button type="button" class="asn-modal-close">&times;</button>
		</div>
		<div class="asn-modal-body">
			<form id="asn-note-form">
				<input type="hidden" name="note_id" id="asn-note-id">

				<div class="asn-form-group">
					<label for="asn-note-title"><?php esc_html_e( 'Title', 'admin-sticky-notes' ); ?> *</label>
					<input type="text" id="asn-note-title" name="title" required>
				</div>

				<div class="asn-form-row">
					<div class="asn-form-group">
						<label for="asn-note-type"><?php esc_html_e( 'Type', 'admin-sticky-notes' ); ?></label>
						<select id="asn-note-type" name="note_type">
							<option value="note"><?php esc_html_e( 'Note', 'admin-sticky-notes' ); ?></option>
							<option value="todo"><?php esc_html_e( 'Todo', 'admin-sticky-notes' ); ?></option>
							<option value="reminder"><?php esc_html_e( 'Reminder', 'admin-sticky-notes' ); ?></option>
							<option value="important"><?php esc_html_e( 'Important', 'admin-sticky-notes' ); ?></option>
						</select>
					</div>

					<div class="asn-form-group">
						<label for="asn-note-priority"><?php esc_html_e( 'Priority', 'admin-sticky-notes' ); ?></label>
						<select id="asn-note-priority" name="priority">
							<option value="low"><?php esc_html_e( 'Low', 'admin-sticky-notes' ); ?></option>
							<option value="medium" selected><?php esc_html_e( 'Medium', 'admin-sticky-notes' ); ?></option>
							<option value="high"><?php esc_html_e( 'High', 'admin-sticky-notes' ); ?></option>
							<option value="urgent"><?php esc_html_e( 'Urgent', 'admin-sticky-notes' ); ?></option>
						</select>
					</div>

				<div class="asn-form-group asn-color-preview-group">
					<label for="asn-note-color">
						<?php esc_html_e( 'Color', 'admin-sticky-notes' ); ?>
						<span id="asn-color-preview" class="asn-color-preview color-yellow"></span>
					</label>
					<select id="asn-note-color" name="color">
						<option value="yellow"><?php esc_html_e( 'Yellow', 'admin-sticky-notes' ); ?></option>
						<option value="blue"><?php esc_html_e( 'Blue', 'admin-sticky-notes' ); ?></option>
						<option value="green"><?php esc_html_e( 'Green', 'admin-sticky-notes' ); ?></option>
						<option value="pink"><?php esc_html_e( 'Pink', 'admin-sticky-notes' ); ?></option>
						<option value="orange"><?php esc_html_e( 'Orange', 'admin-sticky-notes' ); ?></option>
						<option value="purple"><?php esc_html_e( 'Purple', 'admin-sticky-notes' ); ?></option>
					</select>
				</div>
				</div>

				<div class="asn-form-group">
					<label for="asn-note-content"><?php esc_html_e( 'Content', 'admin-sticky-notes' ); ?></label>
					<textarea id="asn-note-content" name="content" rows="6"></textarea>
				</div>

				<div class="asn-form-row">
					<div class="asn-form-group">
						<label for="asn-note-category"><?php esc_html_e( 'Category', 'admin-sticky-notes' ); ?></label>
						<input type="text" id="asn-note-category" name="category">
					</div>

					<div class="asn-form-group">
						<label for="asn-note-due-date"><?php esc_html_e( 'Due Date', 'admin-sticky-notes' ); ?></label>
						<input type="date" id="asn-note-due-date" name="due_date">
					</div>
				</div>

				<div class="asn-form-group">
					<label for="asn-note-tags"><?php esc_html_e( 'Tags', 'admin-sticky-notes' ); ?></label>
					<input type="text" id="asn-note-tags" name="tags" placeholder="<?php esc_attr_e( 'Comma separated tags', 'admin-sticky-notes' ); ?>">
				</div>

				<div class="asn-form-group">
					<label>
						<input type="checkbox" id="asn-note-public" name="is_public" value="1">
						<?php esc_html_e( 'Share with all administrators', 'admin-sticky-notes' ); ?>
					</label>
				</div>

				<div class="asn-modal-footer">
					<button type="button" class="button asn-modal-close"><?php esc_html_e( 'Cancel', 'admin-sticky-notes' ); ?></button>
					<button type="submit" class="button button-primary"><?php esc_html_e( 'Save Note', 'admin-sticky-notes' ); ?></button>
				</div>
			</form>
		</div>
	</div>
</div>


<?php
/**
 * Kanban Board template.
 *
 * @package AdminStickyNotes
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

// Check if Kanban is set up.
$status = Admin_Sticky_Notes_Kanban_Setup::get_status();

if ( ! $status['ready'] ) {
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Kanban Board', 'admin-sticky-notes' ); ?></h1>
		
		<div class="notice notice-warning" style="padding: 20px; margin-top: 20px;">
			<h2 style="margin-top: 0;"><?php esc_html_e( '⚠️ Setup Required', 'admin-sticky-notes' ); ?></h2>
			<p><?php esc_html_e( 'The Kanban Board feature requires initial setup. Please run the setup to create the necessary database tables and default columns.', 'admin-sticky-notes' ); ?></p>
			<p>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=admin-sticky-notes-kanban-setup' ) ); ?>" class="button button-primary button-large">
					🔧 <?php esc_html_e( 'Go to Setup Page', 'admin-sticky-notes' ); ?>
				</a>
			</p>
		</div>

		<div class="card" style="margin-top: 20px;">
			<h3><?php esc_html_e( 'Quick Fix', 'admin-sticky-notes' ); ?></h3>
			<p><?php esc_html_e( 'You can also fix this by deactivating and reactivating the plugin:', 'admin-sticky-notes' ); ?></p>
			<ol>
				<li><?php esc_html_e( 'Go to Plugins page', 'admin-sticky-notes' ); ?></li>
				<li><?php esc_html_e( 'Deactivate "Admin Sticky Notes"', 'admin-sticky-notes' ); ?></li>
				<li><?php esc_html_e( 'Activate it again', 'admin-sticky-notes' ); ?></li>
				<li><?php esc_html_e( 'Return to this page', 'admin-sticky-notes' ); ?></li>
			</ol>
		</div>
	</div>
	<?php
	return;
}

// Get columns and notes.
$columns = Admin_Sticky_Notes_Columns_Database::get_columns( get_current_user_id() );
$all_notes = Admin_Sticky_Notes_Database::get_notes(
	array(
		'user_id' => get_current_user_id(),
		'limit'   => 1000,
		'orderby' => 'board_position',
		'order'   => 'ASC',
	)
);
?>

<div class="wrap asn-kanban-page">
	<div class="asn-kanban-header">
		<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
		<div class="asn-kanban-actions">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=admin-sticky-notes' ) ); ?>" class="button">
				<span class="dashicons dashicons-list-view"></span>
				<?php esc_html_e( 'List View', 'admin-sticky-notes' ); ?>
			</a>
			<button type="button" class="button button-primary asn-add-column-btn">
				<span class="dashicons dashicons-plus-alt"></span>
				<?php esc_html_e( 'Add Column', 'admin-sticky-notes' ); ?>
			</button>
		</div>
	</div>

	<div class="asn-kanban-loading" style="display: none;">
		<span class="spinner is-active"></span>
		<?php esc_html_e( 'Loading board...', 'admin-sticky-notes' ); ?>
	</div>

	<div class="asn-kanban-board">
		<?php if ( ! empty( $columns ) ) : ?>
			<?php foreach ( $columns as $column ) : ?>
				<div class="asn-kanban-column" data-column-id="<?php echo esc_attr( $column->id ); ?>">
					<div class="asn-column-header" data-color="<?php echo esc_attr( $column->color ); ?>">
						<h3 class="asn-column-title"><?php echo esc_html( $column->title ); ?></h3>
						<div class="asn-column-count">
							<?php
							$count = count(
								array_filter(
									$all_notes,
									function( $note ) use ( $column ) {
										return $note->column_id == $column->id;
									}
								)
							);
							echo esc_html( $count );
							?>
						</div>
						<?php if ( ! $column->is_default ) : ?>
						<div class="asn-column-actions">
							<button type="button" class="asn-edit-column-btn" data-column-id="<?php echo esc_attr( $column->id ); ?>" title="<?php esc_attr_e( 'Edit Column', 'admin-sticky-notes' ); ?>">
								<span class="dashicons dashicons-edit"></span>
							</button>
							<button type="button" class="asn-delete-column-btn" data-column-id="<?php echo esc_attr( $column->id ); ?>" title="<?php esc_attr_e( 'Delete Column', 'admin-sticky-notes' ); ?>">
								<span class="dashicons dashicons-trash"></span>
							</button>
						</div>
						<?php endif; ?>
					</div>

					<div class="asn-column-cards" data-column-id="<?php echo esc_attr( $column->id ); ?>">
						<?php
						foreach ( $all_notes as $note ) :
							if ( $note->column_id == $column->id ) :
								?>
								<div class="asn-kanban-card asn-color-<?php echo esc_attr( $note->color ); ?> asn-priority-<?php echo esc_attr( $note->priority ); ?><?php echo $note->is_completed ? ' asn-completed' : ''; ?>" 
									 data-note-id="<?php echo esc_attr( $note->id ); ?>">
									<div class="asn-card-header">
										<h4><?php echo esc_html( $note->title ); ?></h4>
										<span class="asn-card-priority asn-priority-<?php echo esc_attr( $note->priority ); ?>">
											<?php echo esc_html( ucfirst( $note->priority ) ); ?>
										</span>
									</div>
									
									<?php if ( ! empty( $note->content ) ) : ?>
									<div class="asn-card-content">
										<?php echo esc_html( wp_trim_words( $note->content, 20 ) ); ?>
									</div>
									<?php endif; ?>

									<div class="asn-card-meta">
										<span class="asn-card-type asn-type-<?php echo esc_attr( $note->note_type ); ?>">
											<?php echo esc_html( ucfirst( $note->note_type ) ); ?>
										</span>
										
										<?php if ( $note->due_date ) : ?>
										<span class="asn-card-due-date">
											<span class="dashicons dashicons-calendar-alt"></span>
											<?php
											$due_date = strtotime( $note->due_date );
											echo esc_html( date_i18n( get_option( 'date_format' ), $due_date ) );
											?>
										</span>
										<?php endif; ?>

										<?php if ( $note->is_completed ) : ?>
										<span class="asn-card-completed">
											<span class="dashicons dashicons-yes"></span>
										</span>
										<?php endif; ?>
									</div>
								</div>
								<?php
							endif;
						endforeach;
						?>
					</div>

					<button type="button" class="asn-add-card-btn" data-column-id="<?php echo esc_attr( $column->id ); ?>">
						<span class="dashicons dashicons-plus-alt"></span>
						<?php esc_html_e( 'Add Card', 'admin-sticky-notes' ); ?>
					</button>
				</div>
			<?php endforeach; ?>
		<?php else : ?>
			<div class="asn-empty-board">
				<p><?php esc_html_e( 'No columns found. Add your first column!', 'admin-sticky-notes' ); ?></p>
			</div>
		<?php endif; ?>
	</div>
</div>

<!-- Note Modal (for adding cards) -->
<div id="asn-note-modal" class="asn-modal" style="display: none;">
	<div class="asn-modal-content">
		<div class="asn-modal-header">
			<h2 class="asn-modal-title"><?php esc_html_e( 'New Note', 'admin-sticky-notes' ); ?></h2>
			<button type="button" class="asn-modal-close">&times;</button>
		</div>
		<div class="asn-modal-body">
			<form id="asn-note-form">
				<input type="hidden" name="note_id" id="asn-note-id">
				<input type="hidden" name="column_id" id="asn-note-column-id">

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

<!-- Column Modal -->
<div id="asn-column-modal" class="asn-modal" style="display: none;">
	<div class="asn-modal-content">
		<div class="asn-modal-header">
			<h2 class="asn-modal-title"><?php esc_html_e( 'Add Column', 'admin-sticky-notes' ); ?></h2>
			<button type="button" class="asn-modal-close">&times;</button>
		</div>
		<div class="asn-modal-body">
			<form id="asn-column-form">
				<input type="hidden" name="column_id" id="asn-column-id">

				<div class="asn-form-group">
					<label for="asn-column-title"><?php esc_html_e( 'Column Title', 'admin-sticky-notes' ); ?> *</label>
					<input type="text" id="asn-column-title" name="title" required>
				</div>

				<div class="asn-form-group">
					<label for="asn-column-color"><?php esc_html_e( 'Color', 'admin-sticky-notes' ); ?></label>
					<select id="asn-column-color" name="color">
						<option value="blue"><?php esc_html_e( 'Blue', 'admin-sticky-notes' ); ?></option>
						<option value="orange"><?php esc_html_e( 'Orange', 'admin-sticky-notes' ); ?></option>
						<option value="green"><?php esc_html_e( 'Green', 'admin-sticky-notes' ); ?></option>
						<option value="purple"><?php esc_html_e( 'Purple', 'admin-sticky-notes' ); ?></option>
						<option value="pink"><?php esc_html_e( 'Pink', 'admin-sticky-notes' ); ?></option>
						<option value="yellow"><?php esc_html_e( 'Yellow', 'admin-sticky-notes' ); ?></option>
					</select>
				</div>

				<div class="asn-modal-footer">
					<button type="button" class="button asn-modal-close"><?php esc_html_e( 'Cancel', 'admin-sticky-notes' ); ?></button>
					<button type="submit" class="button button-primary"><?php esc_html_e( 'Save Column', 'admin-sticky-notes' ); ?></button>
				</div>
			</form>
		</div>
	</div>
</div>


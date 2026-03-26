<?php
/**
 * Dashboard widget template.
 *
 * @package AdminStickyNotes
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

// Get recent notes.
$notes = Admin_Sticky_Notes_Database::get_notes(
	array(
		'limit'        => 5,
		'is_completed' => 0,
		'orderby'      => 'created_at',
		'order'        => 'DESC',
	)
);

$stats = array(
	'total'     => Admin_Sticky_Notes_Database::get_notes_count(),
	'active'    => Admin_Sticky_Notes_Database::get_notes_count( array( 'is_completed' => 0 ) ),
	'completed' => Admin_Sticky_Notes_Database::get_notes_count( array( 'is_completed' => 1 ) ),
);
?>

<div class="asn-dashboard-widget">
	<div class="asn-widget-stats">
		<div class="asn-stat">
			<span class="asn-stat-number"><?php echo esc_html( $stats['total'] ); ?></span>
			<span class="asn-stat-label"><?php esc_html_e( 'Total', 'admin-sticky-notes' ); ?></span>
		</div>
		<div class="asn-stat">
			<span class="asn-stat-number"><?php echo esc_html( $stats['active'] ); ?></span>
			<span class="asn-stat-label"><?php esc_html_e( 'Active', 'admin-sticky-notes' ); ?></span>
		</div>
		<div class="asn-stat">
			<span class="asn-stat-number"><?php echo esc_html( $stats['completed'] ); ?></span>
			<span class="asn-stat-label"><?php esc_html_e( 'Completed', 'admin-sticky-notes' ); ?></span>
		</div>
	</div>

	<?php if ( ! empty( $notes ) ) : ?>
		<ul class="asn-widget-notes">
			<?php foreach ( $notes as $note ) : ?>
				<li class="asn-widget-note asn-priority-<?php echo esc_attr( $note->priority ); ?>">
					<div class="asn-note-header">
						<strong><?php echo esc_html( $note->title ); ?></strong>
						<span class="asn-note-type asn-type-<?php echo esc_attr( $note->note_type ); ?>">
							<?php echo esc_html( ucfirst( $note->note_type ) ); ?>
						</span>
					</div>
					<?php if ( ! empty( $note->content ) ) : ?>
						<div class="asn-note-content">
							<?php echo esc_html( wp_trim_words( $note->content, 15 ) ); ?>
						</div>
					<?php endif; ?>
					<?php if ( $note->due_date ) : ?>
						<div class="asn-note-due-date">
							<span class="dashicons dashicons-calendar-alt"></span>
							<?php
							$due_date = strtotime( $note->due_date );
							echo esc_html( date_i18n( get_option( 'date_format' ), $due_date ) );
							?>
						</div>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php else : ?>
		<p class="asn-no-notes"><?php esc_html_e( 'No active notes. Create your first note!', 'admin-sticky-notes' ); ?></p>
	<?php endif; ?>

	<div class="asn-widget-footer">
		<a href="<?php echo esc_url( admin_url( 'admin.php?page=admin-sticky-notes' ) ); ?>" class="button button-primary">
			<?php esc_html_e( 'View All Notes', 'admin-sticky-notes' ); ?>
		</a>
		<a href="#" class="button asn-add-note-widget">
			<?php esc_html_e( 'Add New', 'admin-sticky-notes' ); ?>
		</a>
	</div>
</div>


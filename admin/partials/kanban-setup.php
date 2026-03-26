<?php
/**
 * Kanban Setup/Diagnostic page.
 *
 * @package AdminStickyNotes
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

// Check permissions.
if ( ! current_user_can( 'manage_options' ) ) {
	wp_die( esc_html__( 'You do not have sufficient permissions to access this page.', 'admin-sticky-notes' ) );
}

// Handle setup action.
if ( isset( $_POST['asn_run_setup'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['asn_setup_nonce'] ) ), 'asn_run_setup' ) ) {
	Admin_Sticky_Notes_Kanban_Setup::maybe_setup();
	echo '<div class="notice notice-success"><p>' . esc_html__( 'Setup completed! Please check the status below.', 'admin-sticky-notes' ) . '</p></div>';
}

// Get diagnostic info.
$diagnostic = Admin_Sticky_Notes_Kanban_Setup::get_diagnostic_info();
$status = $diagnostic['status'];
?>

<div class="wrap">
	<h1>🔧 <?php esc_html_e( 'Kanban Setup & Diagnostics', 'admin-sticky-notes' ); ?></h1>

	<div class="notice notice-info">
		<p>
			<strong><?php esc_html_e( 'This page helps you diagnose and fix Kanban Board issues.', 'admin-sticky-notes' ); ?></strong>
		</p>
	</div>

	<!-- Overall Status -->
	<div class="card">
		<h2><?php esc_html_e( 'Overall Status', 'admin-sticky-notes' ); ?></h2>
		<table class="widefat striped">
			<tbody>
				<tr>
					<td><strong><?php esc_html_e( 'Kanban Ready', 'admin-sticky-notes' ); ?></strong></td>
					<td>
						<?php if ( $status['ready'] ) : ?>
							<span style="color: green; font-size: 20px;">✅</span> 
							<strong style="color: green;"><?php esc_html_e( 'Yes - Everything is working!', 'admin-sticky-notes' ); ?></strong>
						<?php else : ?>
							<span style="color: red; font-size: 20px;">❌</span> 
							<strong style="color: red;"><?php esc_html_e( 'No - Setup required!', 'admin-sticky-notes' ); ?></strong>
						<?php endif; ?>
					</td>
				</tr>
				<tr>
					<td><strong><?php esc_html_e( 'Tables Exist', 'admin-sticky-notes' ); ?></strong></td>
					<td>
						<?php if ( $status['tables_exist'] ) : ?>
							<span style="color: green;">✅</span> <?php esc_html_e( 'Yes', 'admin-sticky-notes' ); ?>
						<?php else : ?>
							<span style="color: red;">❌</span> <?php esc_html_e( 'No - Run setup below', 'admin-sticky-notes' ); ?>
						<?php endif; ?>
					</td>
				</tr>
				<tr>
					<td><strong><?php esc_html_e( 'Default Columns Exist', 'admin-sticky-notes' ); ?></strong></td>
					<td>
						<?php if ( $status['default_columns_exist'] ) : ?>
							<span style="color: green;">✅</span> <?php esc_html_e( 'Yes', 'admin-sticky-notes' ); ?>
						<?php else : ?>
							<span style="color: red;">❌</span> <?php esc_html_e( 'No - Run setup below', 'admin-sticky-notes' ); ?>
						<?php endif; ?>
					</td>
				</tr>
			</tbody>
		</table>
	</div>

	<!-- Statistics -->
	<div class="card" style="margin-top: 20px;">
		<h2><?php esc_html_e( 'Statistics', 'admin-sticky-notes' ); ?></h2>
		<table class="widefat striped">
			<tbody>
				<tr>
					<td><strong><?php esc_html_e( 'Total Columns', 'admin-sticky-notes' ); ?></strong></td>
					<td><?php echo esc_html( $diagnostic['total_columns'] ); ?></td>
				</tr>
				<tr>
					<td><strong><?php esc_html_e( 'Default Columns', 'admin-sticky-notes' ); ?></strong></td>
					<td><?php echo esc_html( $diagnostic['default_columns'] ); ?> / 4 <?php esc_html_e( 'expected', 'admin-sticky-notes' ); ?></td>
				</tr>
				<tr>
					<td><strong><?php esc_html_e( 'Total Notes', 'admin-sticky-notes' ); ?></strong></td>
					<td><?php echo esc_html( $diagnostic['total_notes'] ); ?></td>
				</tr>
				<tr>
					<td><strong><?php esc_html_e( 'Notes in Columns', 'admin-sticky-notes' ); ?></strong></td>
					<td><?php echo esc_html( $diagnostic['notes_with_column'] ); ?></td>
				</tr>
				<tr>
					<td><strong><?php esc_html_e( 'Notes without Column', 'admin-sticky-notes' ); ?></strong></td>
					<td>
						<?php echo esc_html( $diagnostic['notes_without_column'] ); ?>
						<?php if ( $diagnostic['notes_without_column'] > 0 ) : ?>
							<em style="color: #f57c00;">(<?php esc_html_e( 'These notes will not appear in Kanban view', 'admin-sticky-notes' ); ?>)</em>
						<?php endif; ?>
					</td>
				</tr>
			</tbody>
		</table>
	</div>

	<!-- System Info -->
	<div class="card" style="margin-top: 20px;">
		<h2><?php esc_html_e( 'System Information', 'admin-sticky-notes' ); ?></h2>
		<table class="widefat striped">
			<tbody>
				<tr>
					<td><strong><?php esc_html_e( 'Plugin Version', 'admin-sticky-notes' ); ?></strong></td>
					<td><?php echo esc_html( $diagnostic['plugin_version'] ); ?></td>
				</tr>
				<tr>
					<td><strong><?php esc_html_e( 'WordPress Version', 'admin-sticky-notes' ); ?></strong></td>
					<td><?php echo esc_html( $diagnostic['wordpress_version'] ); ?></td>
				</tr>
				<tr>
					<td><strong><?php esc_html_e( 'PHP Version', 'admin-sticky-notes' ); ?></strong></td>
					<td><?php echo esc_html( $diagnostic['php_version'] ); ?></td>
				</tr>
				<tr>
					<td><strong><?php esc_html_e( 'Database Prefix', 'admin-sticky-notes' ); ?></strong></td>
					<td><?php global $wpdb; echo esc_html( $wpdb->prefix ); ?></td>
				</tr>
			</tbody>
		</table>
	</div>

	<!-- Fix Actions -->
	<?php if ( ! $status['ready'] ) : ?>
	<div class="card" style="margin-top: 20px; border-left: 4px solid #f57c00;">
		<h2 style="color: #f57c00;"><?php esc_html_e( '⚠️ Action Required', 'admin-sticky-notes' ); ?></h2>
		<p><?php esc_html_e( 'The Kanban Board is not fully set up. Click the button below to run the setup process.', 'admin-sticky-notes' ); ?></p>
		
		<form method="post" style="margin-top: 20px;">
			<?php wp_nonce_field( 'asn_run_setup', 'asn_setup_nonce' ); ?>
			<button type="submit" name="asn_run_setup" class="button button-primary button-hero">
				🔧 <?php esc_html_e( 'Run Setup Now', 'admin-sticky-notes' ); ?>
			</button>
		</form>

		<div style="margin-top: 20px; padding: 15px; background: #fffbf0; border: 1px solid #f9d71c; border-radius: 4px;">
			<h3><?php esc_html_e( 'What will this do?', 'admin-sticky-notes' ); ?></h3>
			<ol>
				<li><?php esc_html_e( 'Create the columns database table', 'admin-sticky-notes' ); ?></li>
				<li><?php esc_html_e( 'Add column_id field to notes table', 'admin-sticky-notes' ); ?></li>
				<li><?php esc_html_e( 'Create 4 default columns (To Do, In Progress, Review, Done)', 'admin-sticky-notes' ); ?></li>
				<li><?php esc_html_e( 'Your existing notes will not be deleted', 'admin-sticky-notes' ); ?></li>
			</ol>
		</div>
	</div>
	<?php else : ?>
	<div class="card" style="margin-top: 20px; border-left: 4px solid #2ecc71;">
		<h2 style="color: #2ecc71;">✅ <?php esc_html_e( 'Everything is Ready!', 'admin-sticky-notes' ); ?></h2>
		<p><?php esc_html_e( 'Your Kanban Board is fully set up and ready to use.', 'admin-sticky-notes' ); ?></p>
		<a href="<?php echo esc_url( admin_url( 'admin.php?page=admin-sticky-notes-kanban' ) ); ?>" class="button button-primary button-hero">
			🎯 <?php esc_html_e( 'Go to Kanban Board', 'admin-sticky-notes' ); ?>
		</a>
	</div>
	<?php endif; ?>

	<!-- Manual Activation Alternative -->
	<div class="card" style="margin-top: 20px;">
		<h2><?php esc_html_e( 'Alternative: Manual Activation', 'admin-sticky-notes' ); ?></h2>
		<p><?php esc_html_e( 'If the button above doesn\'t work, you can manually trigger the setup:', 'admin-sticky-notes' ); ?></p>
		<ol>
			<li><?php esc_html_e( 'Go to Plugins page', 'admin-sticky-notes' ); ?></li>
			<li><?php esc_html_e( 'Deactivate Admin Sticky Notes', 'admin-sticky-notes' ); ?></li>
			<li><?php esc_html_e( 'Activate it again', 'admin-sticky-notes' ); ?></li>
			<li><?php esc_html_e( 'Come back to this page to verify', 'admin-sticky-notes' ); ?></li>
		</ol>
	</div>

	<!-- Back to Notes -->
	<p style="margin-top: 30px;">
		<a href="<?php echo esc_url( admin_url( 'admin.php?page=admin-sticky-notes' ) ); ?>" class="button">
			← <?php esc_html_e( 'Back to Notes', 'admin-sticky-notes' ); ?>
		</a>
	</p>
</div>


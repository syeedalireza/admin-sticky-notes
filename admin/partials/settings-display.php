<?php
/**
 * Settings page template.
 *
 * @package AdminStickyNotes
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

// Check user capabilities.
if ( ! current_user_can( 'manage_options' ) ) {
	return;
}

// Handle form submission.
if ( isset( $_POST['asn_settings_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['asn_settings_nonce'] ) ), 'asn_save_settings' ) ) {
	$settings = array(
		'default_color'           => isset( $_POST['default_color'] ) ? sanitize_text_field( wp_unslash( $_POST['default_color'] ) ) : 'yellow',
		'default_priority'        => isset( $_POST['default_priority'] ) ? sanitize_text_field( wp_unslash( $_POST['default_priority'] ) ) : 'medium',
		'enable_notifications'    => isset( $_POST['enable_notifications'] ) ? 1 : 0,
		'enable_email_reminders'  => isset( $_POST['enable_email_reminders'] ) ? 1 : 0,
		'dashboard_widget_limit'  => isset( $_POST['dashboard_widget_limit'] ) ? absint( $_POST['dashboard_widget_limit'] ) : 5,
		'auto_save_interval'      => isset( $_POST['auto_save_interval'] ) ? absint( $_POST['auto_save_interval'] ) : 30,
		'show_on_all_admin_pages' => isset( $_POST['show_on_all_admin_pages'] ) ? 1 : 0,
	);

	update_option( 'admin_sticky_notes_settings', $settings );
	echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'Settings saved successfully!', 'admin-sticky-notes' ) . '</p></div>';
}

// Get current settings.
$settings = get_option(
	'admin_sticky_notes_settings',
	array(
		'default_color'           => 'yellow',
		'default_priority'        => 'medium',
		'enable_notifications'    => true,
		'enable_email_reminders'  => false,
		'dashboard_widget_limit'  => 5,
		'auto_save_interval'      => 30,
		'show_on_all_admin_pages' => false,
	)
);
?>

<div class="wrap">
	<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>

	<form method="post" action="">
		<?php wp_nonce_field( 'asn_save_settings', 'asn_settings_nonce' ); ?>

		<table class="form-table">
			<tr>
				<th scope="row">
					<label for="default_color"><?php esc_html_e( 'Default Color', 'admin-sticky-notes' ); ?></label>
				</th>
				<td>
					<select name="default_color" id="default_color">
						<option value="yellow" <?php selected( $settings['default_color'], 'yellow' ); ?>><?php esc_html_e( 'Yellow', 'admin-sticky-notes' ); ?></option>
						<option value="blue" <?php selected( $settings['default_color'], 'blue' ); ?>><?php esc_html_e( 'Blue', 'admin-sticky-notes' ); ?></option>
						<option value="green" <?php selected( $settings['default_color'], 'green' ); ?>><?php esc_html_e( 'Green', 'admin-sticky-notes' ); ?></option>
						<option value="pink" <?php selected( $settings['default_color'], 'pink' ); ?>><?php esc_html_e( 'Pink', 'admin-sticky-notes' ); ?></option>
						<option value="orange" <?php selected( $settings['default_color'], 'orange' ); ?>><?php esc_html_e( 'Orange', 'admin-sticky-notes' ); ?></option>
						<option value="purple" <?php selected( $settings['default_color'], 'purple' ); ?>><?php esc_html_e( 'Purple', 'admin-sticky-notes' ); ?></option>
					</select>
				</td>
			</tr>

			<tr>
				<th scope="row">
					<label for="default_priority"><?php esc_html_e( 'Default Priority', 'admin-sticky-notes' ); ?></label>
				</th>
				<td>
					<select name="default_priority" id="default_priority">
						<option value="low" <?php selected( $settings['default_priority'], 'low' ); ?>><?php esc_html_e( 'Low', 'admin-sticky-notes' ); ?></option>
						<option value="medium" <?php selected( $settings['default_priority'], 'medium' ); ?>><?php esc_html_e( 'Medium', 'admin-sticky-notes' ); ?></option>
						<option value="high" <?php selected( $settings['default_priority'], 'high' ); ?>><?php esc_html_e( 'High', 'admin-sticky-notes' ); ?></option>
						<option value="urgent" <?php selected( $settings['default_priority'], 'urgent' ); ?>><?php esc_html_e( 'Urgent', 'admin-sticky-notes' ); ?></option>
					</select>
				</td>
			</tr>

			<tr>
				<th scope="row">
					<label for="dashboard_widget_limit"><?php esc_html_e( 'Dashboard Widget Limit', 'admin-sticky-notes' ); ?></label>
				</th>
				<td>
					<input type="number" name="dashboard_widget_limit" id="dashboard_widget_limit" value="<?php echo esc_attr( $settings['dashboard_widget_limit'] ); ?>" min="1" max="20">
					<p class="description"><?php esc_html_e( 'Number of notes to display in the dashboard widget.', 'admin-sticky-notes' ); ?></p>
				</td>
			</tr>

			<tr>
				<th scope="row">
					<label for="auto_save_interval"><?php esc_html_e( 'Auto-save Interval (seconds)', 'admin-sticky-notes' ); ?></label>
				</th>
				<td>
					<input type="number" name="auto_save_interval" id="auto_save_interval" value="<?php echo esc_attr( $settings['auto_save_interval'] ); ?>" min="10" max="300">
					<p class="description"><?php esc_html_e( 'How often to auto-save notes while editing.', 'admin-sticky-notes' ); ?></p>
				</td>
			</tr>

			<tr>
				<th scope="row"><?php esc_html_e( 'Notifications', 'admin-sticky-notes' ); ?></th>
				<td>
					<fieldset>
						<label>
							<input type="checkbox" name="enable_notifications" value="1" <?php checked( $settings['enable_notifications'], 1 ); ?>>
							<?php esc_html_e( 'Enable dashboard notifications', 'admin-sticky-notes' ); ?>
						</label>
						<br>
						<label>
							<input type="checkbox" name="enable_email_reminders" value="1" <?php checked( $settings['enable_email_reminders'], 1 ); ?>>
							<?php esc_html_e( 'Enable email reminders for due dates', 'admin-sticky-notes' ); ?>
						</label>
					</fieldset>
				</td>
			</tr>

			<tr>
				<th scope="row"><?php esc_html_e( 'Display Options', 'admin-sticky-notes' ); ?></th>
				<td>
					<label>
						<input type="checkbox" name="show_on_all_admin_pages" value="1" <?php checked( $settings['show_on_all_admin_pages'], 1 ); ?>>
						<?php esc_html_e( 'Show sticky notes on all admin pages', 'admin-sticky-notes' ); ?>
					</label>
					<p class="description"><?php esc_html_e( 'If enabled, you can see floating sticky notes on any admin page.', 'admin-sticky-notes' ); ?></p>
				</td>
			</tr>
		</table>

		<?php submit_button(); ?>
	</form>
</div>


<?php
/**
 * Fired when the plugin is uninstalled.
 *
 * @package AdminStickyNotes
 */

// If uninstall not called from WordPress, then exit.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

global $wpdb;

// Delete all plugin data.
$table_name = $wpdb->prefix . 'admin_sticky_notes';

// Drop the custom table.
$wpdb->query( "DROP TABLE IF EXISTS {$table_name}" ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared

// Delete plugin options.
delete_option( 'admin_sticky_notes_version' );
delete_option( 'admin_sticky_notes_settings' );

// For multisite.
if ( is_multisite() ) {
	$blog_ids = $wpdb->get_col( "SELECT blog_id FROM {$wpdb->blogs}" );
	
	foreach ( $blog_ids as $blog_id ) {
		switch_to_blog( $blog_id );
		
		$table_name = $wpdb->prefix . 'admin_sticky_notes';
		$wpdb->query( "DROP TABLE IF EXISTS {$table_name}" ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		
		delete_option( 'admin_sticky_notes_version' );
		delete_option( 'admin_sticky_notes_settings' );
		
		restore_current_blog();
	}
}


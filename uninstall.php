<?php
/**
 * Fired when the plugin is uninstalled.
 *
 * @package Triogency_Quote_Manager
 */

// If uninstall not called from WordPress, exit.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    exit;
}

global $wpdb;

// Delete all trioquma_quote posts and their meta
$quote_ids = $wpdb->get_col( "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'trioquma_quote'" );
foreach ( $quote_ids as $quote_id ) {
    wp_delete_post( (int) $quote_id, true );
}

// Drop custom table
$wpdb->query( "DROP TABLE IF EXISTS {$wpdb->prefix}trioquma_quote_items" );

// Delete plugin options
$options = array(
    'trioquma_admin_email',
    'trioquma_expiry_days',
    'trioquma_button_label',
    'trioquma_quote_request_page_id',
    'trioquma_quote_confirmation_page_id',
    'trioquma_db_version',
);
foreach ( $options as $option ) {
    delete_option( $option );
}

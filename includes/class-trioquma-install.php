<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class TRIOQUMA_Install {

    public static function activate() {
        self::create_tables();
        self::create_pages();
        self::add_capabilities();
        flush_rewrite_rules();
    }

    public static function deactivate() {
        flush_rewrite_rules();
    }

    private static function create_tables() {
        global $wpdb;
        $charset = $wpdb->get_charset_collate();

        // quote_items: per-item pricing set by admin
        $sql = "CREATE TABLE IF NOT EXISTS {$wpdb->prefix}trioquma_quote_items (
            id          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            quote_id    BIGINT UNSIGNED NOT NULL,
            product_id  BIGINT UNSIGNED NOT NULL,
            variation_id BIGINT UNSIGNED NOT NULL DEFAULT 0,
            qty         INT UNSIGNED    NOT NULL DEFAULT 1,
            original_price DECIMAL(12,4) NOT NULL DEFAULT 0,
            quoted_price   DECIMAL(12,4) NOT NULL DEFAULT 0,
            item_name   VARCHAR(255)    NOT NULL DEFAULT '',
            item_meta   LONGTEXT        NULL,
            PRIMARY KEY  (id),
            KEY quote_id (quote_id)
        ) $charset;";

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        dbDelta( $sql );
    }

    private static function create_pages() {
        $pages = array(
            'quote-request' => array(
                'title'   => __( 'Request a Quote', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ),
                'content' => '[trioquma_quote_form]',
                'option'  => 'trioquma_quote_request_page_id',
            ),
            'quote-confirmation' => array(
                'title'   => __( 'Quote Confirmation', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ),
                'content' => '[trioquma_quote_confirmation]',
                'option'  => 'trioquma_quote_confirmation_page_id',
            ),
        );

        foreach ( $pages as $slug => $data ) {
            if ( get_option( $data['option'] ) ) continue;

            $existing = get_page_by_path( $slug );
            if ( $existing ) {
                update_option( $data['option'], $existing->ID );
                continue;
            }

            $id = wp_insert_post( array(
                'post_title'   => $data['title'],
                'post_name'    => $slug,
                'post_content' => $data['content'],
                'post_status'  => 'publish',
                'post_type'    => 'page',
                'post_author'  => 1,
            ) );

            if ( $id && ! is_wp_error( $id ) ) {
                update_option( $data['option'], $id );
            }
        }
    }

    private static function add_capabilities() {
        $admin = get_role( 'administrator' );
        if ( $admin ) {
            $admin->add_cap( 'manage_quotes' );
        }
    }
}

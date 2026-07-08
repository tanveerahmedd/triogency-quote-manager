<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class TRIOQUMA_Admin {

    public static function init() {
        add_action( 'admin_menu',           array( __CLASS__, 'add_menu' ) );
        add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue_scripts' ) );

        // AJAX: save prices + send quote
        add_action( 'wp_ajax_trioquma_send_quote',    array( __CLASS__, 'ajax_send_quote' ) );

        // AJAX: customer accepts/declines
        add_action( 'wp_ajax_trioquma_accept_quote',  array( __CLASS__, 'ajax_accept_quote' ) );
        add_action( 'wp_ajax_nopriv_trioquma_accept_quote', array( __CLASS__, 'ajax_accept_quote' ) );
        add_action( 'wp_ajax_trioquma_decline_quote', array( __CLASS__, 'ajax_decline_quote' ) );
        add_action( 'wp_ajax_nopriv_trioquma_decline_quote', array( __CLASS__, 'ajax_decline_quote' ) );

        // Settings save
        add_action( 'admin_post_trioquma_save_settings', array( __CLASS__, 'save_settings' ) );
    }

    /* ------------------------------------------------------------------ *
     *  Menu                                                               *
     * ------------------------------------------------------------------ */
    public static function add_menu() {
        add_submenu_page(
            'woocommerce',
            __( 'Quotes', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ),
            __( 'Quotes', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ),
            'manage_woocommerce',
            'trioquma-quotes',
            array( __CLASS__, 'render_quotes_page' )
        );
        add_submenu_page(
            'woocommerce',
            __( 'Quote Settings', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ),
            __( 'Quote Settings', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ),
            'manage_woocommerce',
            'trioquma-settings',
            array( __CLASS__, 'render_settings_page' )
        );
    }

    /* ------------------------------------------------------------------ *
     *  Scripts / Styles                                                   *
     * ------------------------------------------------------------------ */
    public static function enqueue_scripts( $hook ) {
        if ( strpos( $hook, 'trioquma' ) === false ) return;

        wp_enqueue_style(
            'trioquma-admin',
            TRIOQUMA_PLUGIN_URL . 'admin/css/trioquma-admin.css',
            array(),
            TRIOQUMA_VERSION
        );
        wp_enqueue_script(
            'trioquma-admin',
            TRIOQUMA_PLUGIN_URL . 'admin/js/trioquma-admin.js',
            array( 'jquery' ),
            TRIOQUMA_VERSION,
            true
        );
        wp_localize_script( 'trioquma-admin', 'trioqumaAdmin', array(
            'ajaxurl' => admin_url( 'admin-ajax.php' ),
            'nonce'   => wp_create_nonce( 'trioquma_admin_action' ),
            'i18n'    => array(
                'confirm_send'   => __( 'Send this quote to the customer?', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ),
                'sending'        => __( 'Sending…', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ),
                'sent'           => __( 'Quote sent!', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ),
                'error'          => __( 'Something went wrong. Please try again.', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ),
            ),
        ) );
    }

    /* ------------------------------------------------------------------ *
     *  Quotes list page                                                   *
     * ------------------------------------------------------------------ */
    public static function render_quotes_page() {
        // Single quote view
        if ( ! empty( $_GET['quote_id'] ) ) {
            self::render_quote_detail( absint( $_GET['quote_id'] ) );
            return;
        }

        $status_filter = sanitize_key( $_GET['status'] ?? 'all' );
        $paged         = max( 1, absint( $_GET['paged'] ?? 1 ) );
        $per_page      = 20;

        $args = array(
            'post_type'      => 'trioquma_quote',
            'post_status'    => $status_filter === 'all' ? TRIOQUMA_Post_Type::get_all_statuses() : array( $status_filter ),
            'posts_per_page' => $per_page,
            'paged'          => $paged,
            'orderby'        => 'date',
            'order'          => 'DESC',
        );
        $query  = new WP_Query( $args );
        $quotes = $query->posts;

        include TRIOQUMA_PLUGIN_DIR . 'admin/views/quotes-list.php';
    }

    /* ------------------------------------------------------------------ *
     *  Single quote detail                                                *
     * ------------------------------------------------------------------ */
    private static function render_quote_detail( $quote_id ) {
        $quote = TRIOQUMA_Quote::get( $quote_id );
        if ( ! $quote ) {
            echo '<div class="notice notice-error"><p>' . esc_html__( 'Quote not found.', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ) . '</p></div>';
            return;
        }

        // Mark as reviewing if still pending
        if ( $quote->status === TRIOQUMA_Post_Type::STATUS_PENDING ) {
            TRIOQUMA_Quote::update_status( $quote_id, TRIOQUMA_Post_Type::STATUS_REVIEWING );
            $quote->status = TRIOQUMA_Post_Type::STATUS_REVIEWING;
        }

        include TRIOQUMA_PLUGIN_DIR . 'admin/views/quote-detail.php';
    }

    /* ------------------------------------------------------------------ *
     *  AJAX: admin sends priced quote to customer                        *
     * ------------------------------------------------------------------ */
    public static function ajax_send_quote() {
        check_ajax_referer( 'trioquma_admin_action', 'nonce' );

        if ( ! current_user_can( 'manage_woocommerce' ) ) {
            wp_send_json_error( array( 'message' => __( 'Permission denied.', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ) ) );
        }

        $quote_id  = absint( $_POST['quote_id'] ?? 0 );
        $prices    = isset( $_POST['prices'] ) ? map_deep( wp_unslash( $_POST['prices'] ), 'sanitize_text_field' ) : array();
        $admin_note = sanitize_textarea_field( wp_unslash( $_POST['admin_note'] ?? '' ) );

        if ( ! $quote_id ) {
            wp_send_json_error( array( 'message' => __( 'Invalid quote.', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ) ) );
        }

        // Save prices
        $clean_prices = array();
        foreach ( (array) $prices as $item_id => $price ) {
            $clean_prices[ absint( $item_id ) ] = floatval( $price );
        }
        TRIOQUMA_Quote::set_item_prices( $quote_id, $clean_prices );

        // Save admin note
        if ( $admin_note ) {
            update_post_meta( $quote_id, '_trioquma_admin_note', $admin_note );
        }

        // Update expiry from now
        $expire_days = absint( get_option( 'trioquma_expiry_days', 7 ) );
        $expires     = gmdate( 'Y-m-d H:i:s', strtotime( "+{$expire_days} days" ) );
        update_post_meta( $quote_id, '_trioquma_expires_at', $expires );

        // Update status to quoted
        TRIOQUMA_Quote::update_status( $quote_id, TRIOQUMA_Post_Type::STATUS_QUOTED );

        wp_send_json_success( array( 'message' => __( 'Quote sent to customer!', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ) ) );
    }

    /* ------------------------------------------------------------------ *
     *  AJAX: customer accepts quote + selects items                      *
     * ------------------------------------------------------------------ */
    public static function ajax_accept_quote() {
        check_ajax_referer( 'trioquma_customer_action', 'nonce' );

        $quote_id      = absint( $_POST['quote_id'] ?? 0 );
        $selected_ids  = array_map( 'absint', (array) ( $_POST['selected_items'] ?? array() ) );

        $quote = TRIOQUMA_Quote::get( $quote_id );
        if ( ! $quote ) {
            wp_send_json_error( array( 'message' => __( 'Quote not found.', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ) ) );
        }

        // Verify ownership (logged-in) or match email (guest with token)
        if ( ! self::verify_quote_access( $quote ) ) {
            wp_send_json_error( array( 'message' => __( 'Access denied.', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ) ) );
        }

        $order_id = TRIOQUMA_Quote::convert_to_order( $quote_id, $selected_ids );

        if ( is_wp_error( $order_id ) ) {
            wp_send_json_error( array( 'message' => $order_id->get_error_message() ) );
        }

        $order         = wc_get_order( $order_id );
        $checkout_url  = $order->get_checkout_payment_url();

        wp_send_json_success( array(
            'message'      => __( 'Order created! Redirecting to payment…', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ),
            'checkout_url' => $checkout_url,
            'order_id'     => $order_id,
        ) );
    }

    /* ------------------------------------------------------------------ *
     *  AJAX: customer declines quote                                     *
     * ------------------------------------------------------------------ */
    public static function ajax_decline_quote() {
        check_ajax_referer( 'trioquma_customer_action', 'nonce' );

        $quote_id = absint( $_POST['quote_id'] ?? 0 );
        $quote    = TRIOQUMA_Quote::get( $quote_id );

        if ( ! $quote || ! self::verify_quote_access( $quote ) ) {
            wp_send_json_error( array( 'message' => __( 'Access denied.', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ) ) );
        }

        TRIOQUMA_Quote::update_status( $quote_id, TRIOQUMA_Post_Type::STATUS_DECLINED );
        wp_send_json_success( array( 'message' => __( 'Quote declined.', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ) ) );
    }

    /* ------------------------------------------------------------------ *
     *  Access check                                                       *
     * ------------------------------------------------------------------ */
    private static function verify_quote_access( $quote ) {
        if ( current_user_can( 'manage_woocommerce' ) ) return true;

        $uid = get_current_user_id();
        if ( $uid && $uid === (int) $quote->customer_id ) return true;

        // Guest: verify via session token
        $token = sanitize_text_field( wp_unslash( $_POST['token'] ?? '' ) );
        $saved = get_post_meta( $quote->id, '_trioquma_access_token', true );
        if ( $token && $saved && hash_equals( $saved, $token ) ) return true;

        return false;
    }

    /* ------------------------------------------------------------------ *
     *  Settings page                                                      *
     * ------------------------------------------------------------------ */
    public static function render_settings_page() {
        include TRIOQUMA_PLUGIN_DIR . 'admin/views/settings.php';
    }

    public static function save_settings() {
        check_admin_referer( 'trioquma_save_settings' );
        if ( ! current_user_can( 'manage_woocommerce' ) ) wp_die( 'No access' );

        update_option( 'trioquma_admin_email',  sanitize_email( wp_unslash( $_POST['trioquma_admin_email'] ?? '' ) ) );
        update_option( 'trioquma_expiry_days',  absint( $_POST['trioquma_expiry_days']  ?? 7 ) );
        update_option( 'trioquma_button_label', sanitize_text_field( wp_unslash( $_POST['trioquma_button_label'] ?? '' ) ) );

        wp_safe_redirect( admin_url( 'admin.php?page=trioquma-settings&saved=1' ) );
        exit;
    }
}

<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class TRIOQUMA_Cart {

    public static function init() {
        // Inject "Request a Quote" button on cart page
        add_action( 'woocommerce_cart_actions', array( __CLASS__, 'render_cart_button' ) );

        // Handle quote form submission (AJAX + non-AJAX)
        add_action( 'wp_ajax_trioquma_submit_quote',        array( __CLASS__, 'ajax_submit_quote' ) );
        add_action( 'wp_ajax_nopriv_trioquma_submit_quote', array( __CLASS__, 'ajax_submit_quote' ) );

        // Also handle non-JS form post
        add_action( 'init', array( __CLASS__, 'handle_form_post' ) );
    }

    /* ------------------------------------------------------------------ *
     *  Cart button                                                        *
     * ------------------------------------------------------------------ */
    public static function render_cart_button() {
        if ( WC()->cart->is_empty() ) return;
        ?>
        <a href="<?php echo esc_url( get_permalink( get_option( 'trioquma_quote_request_page_id' ) ) ); ?>"
           class="button tqm-request-quote-btn">
            <?php echo esc_html( apply_filters( 'trioquma_cart_button_label', __( '📋 Request a Quote', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ) ) ); ?>
        </a>
        <?php
    }

    /* ------------------------------------------------------------------ *
     *  Build items array from WC cart                                    *
     * ------------------------------------------------------------------ */
    public static function build_items_from_cart() {
        $items = array();
        foreach ( WC()->cart->get_cart() as $cart_item ) {
            $product      = $cart_item['data'];
            $product_id   = $cart_item['product_id'];
            $variation_id = $cart_item['variation_id'] ?? 0;
            $qty          = $cart_item['quantity'];

            // Collect variation / addon meta for display
            $meta = array();
            if ( ! empty( $cart_item['variation'] ) ) {
                foreach ( $cart_item['variation'] as $attr => $val ) {
                    $meta[ wc_attribute_label( str_replace( 'attribute_', '', $attr ) ) ] = $val;
                }
            }

            $items[] = array(
                'product_id'   => $product_id,
                'variation_id' => $variation_id,
                'qty'          => $qty,
                'name'         => $product->get_name(),
                'price'        => wc_get_price_excluding_tax( $product ),
                'meta'         => $meta,
            );
        }
        return $items;
    }

    /* ------------------------------------------------------------------ *
     *  AJAX handler                                                       *
     * ------------------------------------------------------------------ */
    public static function ajax_submit_quote() {
        check_ajax_referer( 'trioquma_submit_quote', 'nonce' );

        $items = self::build_items_from_cart();

        if ( empty( $items ) ) {
            wp_send_json_error( array( 'message' => __( 'Your cart is empty.', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ) ) );
        }

        // If guest, require name + email
        $customer_id = get_current_user_id();
        $name        = sanitize_text_field( wp_unslash( $_POST['trioquma_name']  ?? '' ) );
        $email       = sanitize_email( wp_unslash( $_POST['trioquma_email']      ?? '' ) );
        $phone       = sanitize_text_field( wp_unslash( $_POST['trioquma_phone'] ?? '' ) );
        $message     = sanitize_textarea_field( wp_unslash( $_POST['trioquma_message'] ?? '' ) );

        if ( ! $customer_id && ( empty( $name ) || ! is_email( $email ) ) ) {
            wp_send_json_error( array( 'message' => __( 'Please enter your name and a valid email address.', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ) ) );
        }

        if ( $customer_id && empty( $email ) ) {
            $user  = get_userdata( $customer_id );
            $email = $user->user_email;
            $name  = $user->display_name;
        }

        $quote_id = TRIOQUMA_Quote::create( array(
            'customer_id'    => $customer_id,
            'customer_email' => $email,
            'customer_name'  => $name,
            'customer_phone' => $phone,
            'message'        => $message,
            'items'          => $items,
        ) );

        if ( is_wp_error( $quote_id ) ) {
            wp_send_json_error( array( 'message' => $quote_id->get_error_message() ) );
        }

        // Trigger emails
        TRIOQUMA_Emails::send_customer_received( $quote_id );
        TRIOQUMA_Emails::send_admin_new_quote( $quote_id );

        wp_send_json_success( array(
            'message'   => __( 'Your quote request has been submitted! We\'ll be in touch shortly.', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ),
            'quote_url' => TRIOQUMA_Quote::get_quote_url( $quote_id ),
            'quote_id'  => $quote_id,
        ) );
    }

    /* ------------------------------------------------------------------ *
     *  Non-JS fallback                                                    *
     * ------------------------------------------------------------------ */
    public static function handle_form_post() {
        if ( ! isset( $_POST['trioquma_submit_quote'] ) ) return;

        $submitted_nonce = isset( $_POST['trioquma_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['trioquma_nonce'] ) ) : '';

        if ( ! $submitted_nonce || ! wp_verify_nonce( $submitted_nonce, 'trioquma_submit_quote' ) ) {
            wc_add_notice( __( 'Security check failed.', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ), 'error' );
            return;
        }
        // Re-use AJAX logic by mocking superglobals
        $_POST['nonce']  = $submitted_nonce;
        // Manually run the same logic
        $items = self::build_items_from_cart();
        if ( empty( $items ) ) {
            wc_add_notice( __( 'Your cart is empty.', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ), 'error' );
            return;
        }

        $customer_id = get_current_user_id();
        $name        = sanitize_text_field( wp_unslash( $_POST['trioquma_name']  ?? '' ) );
        $email       = sanitize_email( wp_unslash( $_POST['trioquma_email']      ?? '' ) );
        $phone       = sanitize_text_field( wp_unslash( $_POST['trioquma_phone'] ?? '' ) );
        $message     = sanitize_textarea_field( wp_unslash( $_POST['trioquma_message'] ?? '' ) );

        if ( $customer_id ) {
            $user  = get_userdata( $customer_id );
            if ( empty( $email ) ) $email = $user->user_email;
            if ( empty( $name ) )  $name  = $user->display_name;
        }

        $quote_id = TRIOQUMA_Quote::create( array(
            'customer_id'    => $customer_id,
            'customer_email' => $email,
            'customer_name'  => $name,
            'customer_phone' => $phone,
            'message'        => $message,
            'items'          => $items,
        ) );

        if ( is_wp_error( $quote_id ) ) {
            wc_add_notice( $quote_id->get_error_message(), 'error' );
            return;
        }

        TRIOQUMA_Emails::send_customer_received( $quote_id );
        TRIOQUMA_Emails::send_admin_new_quote( $quote_id );

        wp_safe_redirect( TRIOQUMA_Quote::get_quote_url( $quote_id ) );
        exit;
    }
}

<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class TRIOQUMA_Public {

    public static function init() {
        add_action( 'wp_enqueue_scripts',  array( __CLASS__, 'enqueue_scripts' ) );

        // Shortcodes
        add_shortcode( 'trioquma_quote_form',         array( __CLASS__, 'shortcode_quote_form' ) );
        add_shortcode( 'trioquma_quote_confirmation', array( __CLASS__, 'shortcode_quote_confirmation' ) );

        // My Account tab
        add_filter( 'woocommerce_account_menu_items',       array( __CLASS__, 'add_account_menu_item' ) );
        add_action( 'woocommerce_account_my-quotes_endpoint', array( __CLASS__, 'render_my_quotes' ) );
        add_action( 'init',                                 array( __CLASS__, 'add_account_endpoint' ) );
    }

    /* ------------------------------------------------------------------ *
     *  Scripts + Styles                                                   *
     * ------------------------------------------------------------------ */
    public static function enqueue_scripts() {
        wp_enqueue_style(
            'trioquma-public',
            TRIOQUMA_PLUGIN_URL . 'public/css/trioquma-public.css',
            array(),
            TRIOQUMA_VERSION
        );
        wp_enqueue_script(
            'trioquma-public',
            TRIOQUMA_PLUGIN_URL . 'public/js/trioquma-public.js',
            array( 'jquery' ),
            TRIOQUMA_VERSION,
            true
        );
        wp_localize_script( 'trioquma-public', 'trioqumaPublic', array(
            'ajaxurl'  => admin_url( 'admin-ajax.php' ),
            'nonce'    => wp_create_nonce( 'trioquma_submit_quote' ),
            'cusNonce' => wp_create_nonce( 'trioquma_customer_action' ),
            'i18n'     => array(
                'submitting'   => __( 'Submitting your quote…',  'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ),
                'accepting'    => __( 'Processing…',             'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ),
                'confirm_buy'  => __( 'Proceed to checkout with selected items?', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ),
                'select_one'   => __( 'Please select at least one product.', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ),
                'error'        => __( 'Something went wrong. Please try again.', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ),
            ),
        ) );
    }

    /* ------------------------------------------------------------------ *
     *  Shortcode: [trioquma_quote_form]                                       *
     *  Shown on the "Request a Quote" page.                              *
     *  Displays the cart contents + contact form.                        *
     * ------------------------------------------------------------------ */
    public static function shortcode_quote_form() {
        if ( ! function_exists( 'WC' ) || ! WC()->cart ) return '';

        if ( WC()->cart->is_empty() ) {
            return '<p class="tqm-empty">'
                . esc_html__( 'Your cart is empty. Please add products before requesting a quote.', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' )
                . ' <a href="' . esc_url( wc_get_page_permalink('shop') ) . '">'
                . esc_html__( 'Go to Shop', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ) . '</a></p>';
        }

        $user        = wp_get_current_user();
        $is_logged   = $user->ID > 0;
        $cart_items  = WC()->cart->get_cart();

        ob_start();
        include TRIOQUMA_PLUGIN_DIR . 'public/templates/quote-form.php';
        return ob_get_clean();
    }

    /* ------------------------------------------------------------------ *
     *  Shortcode: [trioquma_quote_confirmation]                               *
     *  Shown after submission or when viewing a quote.                   *
     * ------------------------------------------------------------------ */
    public static function shortcode_quote_confirmation() {
        $quote_id = isset( $_GET['trioquma_quote_id'] ) ? absint( $_GET['trioquma_quote_id'] ) : 0;
        $token    = isset( $_GET['trioquma_token'] ) ? sanitize_text_field( wp_unslash( $_GET['trioquma_token'] ) ) : '';

        if ( ! $quote_id ) {
            return '<p>' . esc_html__( 'No quote specified.', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ) . '</p>';
        }

        $quote = TRIOQUMA_Quote::get( $quote_id );

        if ( ! $quote ) {
            return '<p>' . esc_html__( 'Quote not found.', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ) . '</p>';
        }

        if ( ! $quote->user_can_view( $token ) ) {
            return '<p>' . esc_html__( 'You do not have permission to view this quote.', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ) . '</p>';
        }

        ob_start();
        include TRIOQUMA_PLUGIN_DIR . 'public/templates/quote-view.php';
        return ob_get_clean();
    }

    /* ------------------------------------------------------------------ *
     *  My Account > My Quotes                                            *
     * ------------------------------------------------------------------ */
    public static function add_account_endpoint() {
        add_rewrite_endpoint( 'my-quotes', EP_ROOT | EP_PAGES );
    }

    public static function add_account_menu_item( $items ) {
        $logout = $items['customer-logout'] ?? false;
        unset( $items['customer-logout'] );
        $items['my-quotes'] = __( 'My Quotes', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' );
        if ( $logout ) $items['customer-logout'] = $logout;
        return $items;
    }

    public static function render_my_quotes() {
        $customer_id = get_current_user_id();
        if ( ! $customer_id ) return;

        $posts = TRIOQUMA_Quote::get_quotes_by_customer( $customer_id );
        include TRIOQUMA_PLUGIN_DIR . 'public/templates/my-quotes.php';
    }
}

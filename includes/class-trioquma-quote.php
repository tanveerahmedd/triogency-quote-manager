<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Core data model for a quote.
 */
class TRIOQUMA_Quote {

    /* ------------------------------------------------------------------ *
     *  Properties                                                         *
     * ------------------------------------------------------------------ */
    public $id           = 0;
    public $status       = '';
    public $customer_id  = 0;
    public $customer_email = '';
    public $customer_name  = '';
    public $customer_phone = '';
    public $message      = '';
    public $items        = array();   // TRIOQUMA_Quote_Item[]
    public $created_at   = '';
    public $expires_at   = '';
    public $admin_note   = '';
    public $order_id     = 0;
    public $access_token = '';

    /* ------------------------------------------------------------------ *
     *  Static factory                                                     *
     * ------------------------------------------------------------------ */
    public static function get( $quote_id ) {
        $post = get_post( $quote_id );
        if ( ! $post || 'trioquma_quote' !== $post->post_type ) return null;

        $q = new self();
        $q->id             = (int) $post->ID;
        $q->status         = $post->post_status;
        $q->created_at     = $post->post_date;
        $q->customer_id    = (int) get_post_meta( $post->ID, '_trioquma_customer_id',    true );
        $q->customer_email = get_post_meta( $post->ID, '_trioquma_customer_email', true );
        $q->customer_name  = get_post_meta( $post->ID, '_trioquma_customer_name',  true );
        $q->customer_phone = get_post_meta( $post->ID, '_trioquma_customer_phone', true );
        $q->message        = get_post_meta( $post->ID, '_trioquma_message',        true );
        $q->expires_at     = get_post_meta( $post->ID, '_trioquma_expires_at',     true );
        $q->admin_note     = get_post_meta( $post->ID, '_trioquma_admin_note',     true );
        $q->order_id       = (int) get_post_meta( $post->ID, '_trioquma_order_id', true );
        $q->access_token   = get_post_meta( $post->ID, '_trioquma_access_token', true );
        $q->items          = self::get_items( $post->ID );
        return $q;
    }

    /* ------------------------------------------------------------------ *
     *  Create                                                             *
     * ------------------------------------------------------------------ */
    public static function create( array $data ) {
        global $wpdb;

        $customer_id    = isset( $data['customer_id'] )    ? absint( $data['customer_id'] ) : get_current_user_id();
        $customer_email = isset( $data['customer_email'] ) ? sanitize_email( $data['customer_email'] ) : '';
        $customer_name  = isset( $data['customer_name'] )  ? sanitize_text_field( $data['customer_name'] ) : '';
        $customer_phone = isset( $data['customer_phone'] ) ? sanitize_text_field( $data['customer_phone'] ) : '';
        $message        = isset( $data['message'] )        ? sanitize_textarea_field( $data['message'] ) : '';
        $items          = isset( $data['items'] )          ? (array) $data['items'] : array();

        if ( empty( $items ) ) {
            return new WP_Error( 'no_items', __( 'No items provided for the quote.', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ) );
        }

        // Build title: Quote #timestamp
        $title = sprintf( __( 'Quote #%s', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ), time() );

        $post_id = wp_insert_post( array(
            'post_title'  => $title,
            'post_type'   => 'trioquma_quote',
            'post_status' => TRIOQUMA_Post_Type::STATUS_PENDING,
        ), true );

        if ( is_wp_error( $post_id ) ) return $post_id;

        update_post_meta( $post_id, '_trioquma_customer_id',    $customer_id );
        update_post_meta( $post_id, '_trioquma_customer_email', $customer_email );
        update_post_meta( $post_id, '_trioquma_customer_name',  $customer_name );
        update_post_meta( $post_id, '_trioquma_customer_phone', $customer_phone );
        update_post_meta( $post_id, '_trioquma_message',        $message );
        update_post_meta( $post_id, '_trioquma_access_token',    wp_generate_password( 32, false ) );

        // Expiry: default 7 days from now
        $expire_days = absint( get_option( 'trioquma_expiry_days', 7 ) );
        $expires     = gmdate( 'Y-m-d H:i:s', strtotime( "+{$expire_days} days" ) );
        update_post_meta( $post_id, '_trioquma_expires_at', $expires );

        // Insert line items
        foreach ( $items as $item ) {
            $product_id   = absint( $item['product_id'] );
            $variation_id = absint( $item['variation_id'] ?? 0 );
            $qty          = absint( $item['qty'] ?? 1 );
            $item_name    = sanitize_text_field( $item['name'] ?? '' );
            $original_price = floatval( $item['price'] ?? 0 );
            $item_meta    = isset( $item['meta'] ) ? wp_json_encode( $item['meta'] ) : null;

            $wpdb->insert(
                $wpdb->prefix . 'trioquma_quote_items',
                array(
                    'quote_id'       => $post_id,
                    'product_id'     => $product_id,
                    'variation_id'   => $variation_id,
                    'qty'            => $qty,
                    'original_price' => $original_price,
                    'quoted_price'   => 0,
                    'item_name'      => $item_name,
                    'item_meta'      => $item_meta,
                ),
                array( '%d','%d','%d','%d','%f','%f','%s','%s' )
            );
        }

        do_action( 'trioquma_quote_created', $post_id );
        return $post_id;
    }

    /* ------------------------------------------------------------------ *
     *  Items                                                              *
     * ------------------------------------------------------------------ */
    public static function get_items( $quote_id ) {
        global $wpdb;
        return $wpdb->get_results(
            $wpdb->prepare(
                "SELECT * FROM {$wpdb->prefix}trioquma_quote_items WHERE quote_id = %d ORDER BY id ASC",
                $quote_id
            )
        );
    }

    /**
     * Admin sets quoted price per item.
     *
     * @param int   $quote_id
     * @param array $prices  [ item_id => price, ... ]
     */
    public static function set_item_prices( $quote_id, array $prices ) {
        global $wpdb;
        foreach ( $prices as $item_id => $price ) {
            $wpdb->update(
                $wpdb->prefix . 'trioquma_quote_items',
                array( 'quoted_price' => floatval( $price ) ),
                array( 'id' => absint( $item_id ), 'quote_id' => absint( $quote_id ) ),
                array( '%f' ),
                array( '%d', '%d' )
            );
        }
    }

    /* ------------------------------------------------------------------ *
     *  Status helpers                                                     *
     * ------------------------------------------------------------------ */
    public static function update_status( $quote_id, $new_status ) {
        wp_update_post( array(
            'ID'          => absint( $quote_id ),
            'post_status' => sanitize_key( $new_status ),
        ) );
        do_action( 'trioquma_quote_status_changed', $quote_id, $new_status );
    }

    public function is_expired() {
        if ( empty( $this->expires_at ) ) return false;
        return strtotime( $this->expires_at ) < time();
    }

    /**
     * Verify the current visitor is allowed to view this quote.
     * Allowed if:
     *  - they are the owner (logged in, matching customer_id), OR
     *  - they supply the correct access token (guest / email link access), OR
     *  - they have manage_woocommerce capability (admin/shop manager).
     *
     * @param string $token Token supplied via URL, already sanitized.
     * @return bool
     */
    public function user_can_view( $token = '' ) {
        if ( current_user_can( 'manage_woocommerce' ) ) {
            return true;
        }

        $current_user_id = get_current_user_id();
        if ( $current_user_id && $this->customer_id && $current_user_id === $this->customer_id ) {
            return true;
        }

        if ( $token && $this->access_token && hash_equals( $this->access_token, $token ) ) {
            return true;
        }

        return false;
    }

    /* ------------------------------------------------------------------ *
     *  Convert accepted quote to WC order                                *
     *  $selected_item_ids: array of trioquma_quote_items.id the customer      *
     *  chose to purchase.                                                 *
     * ------------------------------------------------------------------ */
    public static function convert_to_order( $quote_id, array $selected_item_ids ) {
        global $wpdb;

        $quote = self::get( $quote_id );
        if ( ! $quote ) return new WP_Error( 'not_found', __( 'Quote not found.', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ) );

        if ( $quote->status !== TRIOQUMA_Post_Type::STATUS_QUOTED ) {
            return new WP_Error( 'invalid_status', __( 'Quote is not in a quoted state.', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ) );
        }

        // Filter items to only selected ones
        $selected_items = array_filter( $quote->items, function( $item ) use ( $selected_item_ids ) {
            return in_array( (int) $item->id, array_map( 'intval', $selected_item_ids ), true );
        } );

        if ( empty( $selected_items ) ) {
            return new WP_Error( 'no_items_selected', __( 'Please select at least one product to purchase.', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ) );
        }

        // Build WooCommerce order
        $order = wc_create_order( array(
            'customer_id' => $quote->customer_id,
            'status'      => 'pending',
        ) );

        if ( is_wp_error( $order ) ) return $order;

        foreach ( $selected_items as $item ) {
            $product = wc_get_product( $item->variation_id ?: $item->product_id );
            if ( ! $product ) continue;

            $order->add_product( $product, $item->qty, array(
                'subtotal' => floatval( $item->quoted_price ) * $item->qty,
                'total'    => floatval( $item->quoted_price ) * $item->qty,
            ) );
        }

        // Address
        $name_parts = explode( ' ', $quote->customer_name, 2 );
        $address = array(
            'first_name' => $name_parts[0] ?? '',
            'last_name'  => $name_parts[1] ?? '',
            'email'      => $quote->customer_email,
            'phone'      => $quote->customer_phone,
        );
        $order->set_address( $address, 'billing' );
        $order->set_address( $address, 'shipping' );

        $order->add_order_note(
            sprintf( __( 'Order created from Quote #%d', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ), $quote_id )
        );

        $order->calculate_totals();
        $order->save();

        $order_id = $order->get_id();

        // Link quote → order
        update_post_meta( $quote_id, '_trioquma_order_id', $order_id );
        update_post_meta( $order_id, '_trioquma_quote_id', $quote_id );

        self::update_status( $quote_id, TRIOQUMA_Post_Type::STATUS_ORDERED );

        do_action( 'trioquma_quote_converted_to_order', $quote_id, $order_id );

        return $order_id;
    }

    /* ------------------------------------------------------------------ *
     *  Utility                                                            *
     * ------------------------------------------------------------------ */
    public static function get_quote_url( $quote_id ) {
        $page_id = get_option( 'trioquma_quote_confirmation_page_id' );
        if ( ! $page_id ) return home_url( '/' );

        $token = get_post_meta( $quote_id, '_trioquma_access_token', true );

        return add_query_arg(
            array(
                'trioquma_quote_id' => $quote_id,
                'trioquma_token'    => $token,
            ),
            get_permalink( $page_id )
        );
    }

    public static function get_quotes_by_customer( $customer_id, $statuses = array() ) {
        $args = array(
            'post_type'      => 'trioquma_quote',
            'post_status'    => empty( $statuses ) ? TRIOQUMA_Post_Type::get_all_statuses() : $statuses,
            'posts_per_page' => -1,
            'meta_query'     => array(
                array(
                    'key'   => '_trioquma_customer_id',
                    'value' => absint( $customer_id ),
                    'type'  => 'NUMERIC',
                ),
            ),
        );
        return get_posts( $args );
    }
}

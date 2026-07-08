<?php if ( ! defined( 'ABSPATH' ) ) exit;
$status = $quote->status;
?>
<div class="tqm-quote-view">

    <!-- Status banner -->
    <div class="trioquma-status-banner trioquma-status-<?php echo esc_attr( str_replace('trioquma-','',$status) ); ?>">
        <?php
        $banners = array(
            TRIOQUMA_Post_Type::STATUS_PENDING   => '⏳ ' . __( 'Your quote has been received! We\'ll review it and send you pricing soon.', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ),
            TRIOQUMA_Post_Type::STATUS_REVIEWING => '🔍 ' . __( 'We\'re currently reviewing your quote request.', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ),
            TRIOQUMA_Post_Type::STATUS_QUOTED    => '✅ ' . __( 'Your quote is ready! Review the prices below and select the products you\'d like to purchase.', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ),
            TRIOQUMA_Post_Type::STATUS_ACCEPTED  => '🎉 ' . __( 'Quote accepted! Your order is being processed.', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ),
            TRIOQUMA_Post_Type::STATUS_ORDERED   => '📦 ' . __( 'Order placed from this quote.', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ),
            TRIOQUMA_Post_Type::STATUS_DECLINED  => '❌ ' . __( 'Quote declined.', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ),
            TRIOQUMA_Post_Type::STATUS_EXPIRED   => '⌛ ' . __( 'This quote has expired. Please contact us for updated pricing.', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ),
        );
        echo esc_html( $banners[$status] ?? ucfirst(str_replace('trioquma-','',$status)) );
        ?>
    </div>

    <h2><?php printf( esc_html__( 'Quote #%d', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ), absint( $quote->id ) ); ?></h2>

    <?php if ( $quote->admin_note ) : ?>
    <div class="tqm-admin-note-box">
        <strong><?php esc_html_e( 'Note from us:', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></strong>
        <p><?php echo nl2br( esc_html( $quote->admin_note ) ); ?></p>
    </div>
    <?php endif; ?>

    <!-- Products table -->
    <div id="tqm-messages"></div>

    <form id="tqm-accept-form">
        <input type="hidden" name="quote_id" value="<?php echo esc_attr( $quote->id ); ?>">
        <input type="hidden" name="token" value="<?php echo esc_attr( isset( $_GET['trioquma_token'] ) ? sanitize_text_field( wp_unslash( $_GET['trioquma_token'] ) ) : '' ); ?>">

        <table class="tqm-quoted-items shop_table">
            <thead>
                <tr>
                    <?php if ( $status === TRIOQUMA_Post_Type::STATUS_QUOTED ) : ?>
                    <th class="tqm-col-check"><?php esc_html_e( 'Buy?', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></th>
                    <?php endif; ?>
                    <th><?php esc_html_e( 'Product', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></th>
                    <th><?php esc_html_e( 'Qty', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></th>
                    <th><?php esc_html_e( 'Original Price', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></th>
                    <?php if ( $status !== TRIOQUMA_Post_Type::STATUS_PENDING && $status !== TRIOQUMA_Post_Type::STATUS_REVIEWING ) : ?>
                    <th><?php esc_html_e( 'Quoted Price', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></th>
                    <th><?php esc_html_e( 'Line Total', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
            <?php
            $grand_total = 0;
            foreach ( $quote->items as $item ) :
                $product  = wc_get_product( $item->variation_id ?: $item->product_id );
                $thumb    = $product ? $product->get_image(array(50,50)) : '';
                $meta     = $item->item_meta ? json_decode($item->item_meta, true) : array();
                $q_price  = floatval( $item->quoted_price );
                $line     = $q_price * $item->qty;
                $grand_total += $line;
            ?>
            <tr>
                <?php if ( $status === TRIOQUMA_Post_Type::STATUS_QUOTED ) : ?>
                <td class="tqm-col-check">
                    <input type="checkbox"
                           name="selected_items[]"
                           value="<?php echo esc_attr($item->id); ?>"
                           class="tqm-item-check"
                           checked>
                </td>
                <?php endif; ?>

                <td>
                    <?php echo wp_kses_post( $thumb ); ?>
                    <strong><?php echo esc_html( $item->item_name ); ?></strong>
                    <?php if ( $meta ) : ?>
                        <br><small><?php
                            foreach ($meta as $k=>$v) echo esc_html("$k: $v  ");
                        ?></small>
                    <?php endif; ?>
                </td>
                <td><?php echo esc_html( $item->qty ); ?></td>
                <td><?php echo wp_kses_post( wc_price( $item->original_price ) ); ?></td>

                <?php if ( $status !== TRIOQUMA_Post_Type::STATUS_PENDING && $status !== TRIOQUMA_Post_Type::STATUS_REVIEWING ) : ?>
                <td class="<?php echo $q_price < floatval($item->original_price) ? 'trioquma-price-lower' : ''; ?>">
                    <?php echo wp_kses_post( wc_price( $q_price ?: $item->original_price ) ); ?>
                    <?php if ( $q_price > 0 && $q_price < floatval($item->original_price) ) : ?>
                        <span class="tqm-saving"><?php esc_html_e( '(discounted)', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></span>
                    <?php endif; ?>
                </td>
                <td><?php echo wp_kses_post( wc_price( $line ?: ( floatval($item->original_price) * $item->qty ) ) ); ?></td>
                <?php endif; ?>
            </tr>
            <?php endforeach; ?>
            </tbody>

            <?php if ( $status !== TRIOQUMA_Post_Type::STATUS_PENDING && $status !== TRIOQUMA_Post_Type::STATUS_REVIEWING ) : ?>
            <tfoot>
                <tr>
                    <td colspan="<?php echo $status === TRIOQUMA_Post_Type::STATUS_QUOTED ? '4' : '3'; ?>" style="text-align:right">
                        <strong><?php esc_html_e( 'Selected Total:', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></strong>
                    </td>
                    <td id="tqm-selected-total"><strong><?php echo wp_kses_post( wc_price($grand_total) ); ?></strong></td>
                </tr>
            </tfoot>
            <?php endif; ?>
        </table>

        <?php if ( $status === TRIOQUMA_Post_Type::STATUS_QUOTED && ! $quote->is_expired() ) : ?>
        <div class="tqm-actions">
            <button type="submit" class="button tqm-accept-btn wc-forward">
                <?php esc_html_e( '🛒 Buy Selected Items', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?>
            </button>
            <button type="button" class="button tqm-decline-btn">
                <?php esc_html_e( 'Decline Quote', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?>
            </button>
        </div>
        <?php elseif ( $quote->is_expired() ) : ?>
        <p class="tqm-expired-msg"><?php esc_html_e( 'This quote has expired. Please contact us for new pricing.', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></p>
        <?php endif; ?>

        <?php if ( $quote->order_id ) : ?>
        <p>
            <a href="<?php echo esc_url( wc_get_account_endpoint_url('orders') ); ?>" class="button">
                <?php esc_html_e( 'View Your Orders', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?>
            </a>
        </p>
        <?php endif; ?>
    </form>
</div>

<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<div class="wrap tqm-admin-wrap">
    <h1>
        <?php
        /* translators: %d: quote ID */
        printf( esc_html__( 'Quote #%d', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ), absint( $quote->id ) );
        ?>
        <span class="trioquma-badge trioquma-status-<?php echo esc_attr( str_replace('trioquma-', '', $quote->status) ); ?>">
            <?php echo esc_html( str_replace('trioquma-', '', $quote->status) ); ?>
        </span>
    </h1>
    <a href="<?php echo esc_url( admin_url('admin.php?page=trioquma-quotes') ); ?>" class="page-title-action">
        &larr; <?php esc_html_e( 'Back to Quotes', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?>
    </a>
    <hr class="wp-header-end">

    <div class="tqm-quote-detail-grid">

        <!-- LEFT: Products -->
        <div class="tqm-panel tqm-products-panel">
            <h2><?php esc_html_e( 'Products &amp; Pricing', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></h2>
            <p class="description">
                <?php esc_html_e( 'Enter your quoted price for each product. Leave at 0 to use the original price.', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?>
            </p>

            <form id="tqm-send-quote-form">
                <input type="hidden" name="quote_id" value="<?php echo esc_attr( $quote->id ); ?>">
                <?php wp_nonce_field( 'trioquma_admin_action', 'nonce' ); ?>

                <table class="widefat tqm-items-table">
                    <thead>
                        <tr>
                            <th><?php esc_html_e( 'Product', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></th>
                            <th><?php esc_html_e( 'Qty', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></th>
                            <th><?php esc_html_e( 'Original Price', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></th>
                            <th><?php esc_html_e( 'Your Quoted Price', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></th>
                            <th><?php esc_html_e( 'Line Total', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ( $quote->items as $item ) :
                            $product = wc_get_product( $item->variation_id ?: $item->product_id );
                            $thumb   = $product ? get_the_post_thumbnail( $product->get_id(), array(40,40) ) : '';
                            $meta    = $item->item_meta ? json_decode( $item->item_meta, true ) : array();
                        ?>
                        <tr data-item-id="<?php echo esc_attr( $item->id ); ?>">
                            <td class="tqm-product-cell">
                                <?php echo wp_kses_post( $thumb ); ?>
                                <span>
                                    <?php echo esc_html( $item->item_name ); ?>
                                    <?php if ( $meta ) : ?>
                                        <br>
                                        <small>
                                            <?php foreach ( $meta as $k => $v ) : ?>
                                                <?php echo esc_html("$k: $v"); ?> &nbsp;
                                            <?php endforeach; ?>
                                        </small>
                                    <?php endif; ?>
                                </span>
                            </td>
                            <td><?php echo esc_html( $item->qty ); ?></td>
                            <td><?php echo wp_kses_post( wc_price( $item->original_price ) ); ?></td>
                            <td>
                                <input
                                    type="number"
                                    name="prices[<?php echo esc_attr( $item->id ); ?>]"
                                    class="tqm-price-input"
                                    value="<?php echo esc_attr( $item->quoted_price > 0 ? $item->quoted_price : $item->original_price ); ?>"
                                    step="0.01"
                                    min="0"
                                    data-qty="<?php echo esc_attr( $item->qty ); ?>"
                                >
                            </td>
                            <td class="tqm-line-total">
                                <?php
                                $display_price = $item->quoted_price > 0 ? $item->quoted_price : $item->original_price;
                                echo wp_kses_post( wc_price( $display_price * $item->qty ) );
                                ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="4" style="text-align:right"><strong><?php esc_html_e( 'Grand Total:', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></strong></td>
                            <td id="tqm-grand-total">—</td>
                        </tr>
                    </tfoot>
                </table>

                <div class="tqm-admin-note">
                    <label for="trioquma_admin_note"><strong><?php esc_html_e( 'Note to Customer (optional)', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></strong></label>
                    <textarea id="trioquma_admin_note" name="admin_note" rows="3" style="width:100%"><?php echo esc_textarea( $quote->admin_note ); ?></textarea>
                </div>

                <?php if ( in_array( $quote->status, array( TRIOQUMA_Post_Type::STATUS_REVIEWING, TRIOQUMA_Post_Type::STATUS_PENDING, TRIOQUMA_Post_Type::STATUS_QUOTED ) ) ) : ?>
                <p style="margin-top:16px">
                    <button type="submit" class="button button-primary button-large" id="tqm-send-quote-btn">
                        <?php esc_html_e( '📧 Save & Send Quote to Customer', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?>
                    </button>
                    <span class="tqm-spinner spinner" style="float:none;visibility:hidden;margin-top:4px"></span>
                    <span class="tqm-send-msg" style="margin-left:8px;display:none;color:green;font-weight:600"></span>
                </p>
                <?php endif; ?>
            </form>
        </div>

        <!-- RIGHT: Customer + Meta -->
        <div class="tqm-panel tqm-meta-panel">
            <h2><?php esc_html_e( 'Customer Details', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></h2>
            <table class="tqm-meta-table">
                <tr>
                    <th><?php esc_html_e( 'Name', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></th>
                    <td><?php echo esc_html( $quote->customer_name ); ?></td>
                </tr>
                <tr>
                    <th><?php esc_html_e( 'Email', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></th>
                    <td><a href="mailto:<?php echo esc_attr($quote->customer_email); ?>"><?php echo esc_html($quote->customer_email); ?></a></td>
                </tr>
                <?php if ( $quote->customer_phone ) : ?>
                <tr>
                    <th><?php esc_html_e( 'Phone', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></th>
                    <td><?php echo esc_html( $quote->customer_phone ); ?></td>
                </tr>
                <?php endif; ?>
                <?php if ( $quote->message ) : ?>
                <tr>
                    <th><?php esc_html_e( 'Message', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></th>
                    <td><?php echo nl2br( esc_html( $quote->message ) ); ?></td>
                </tr>
                <?php endif; ?>
                <tr>
                    <th><?php esc_html_e( 'Submitted', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></th>
                    <td><?php echo esc_html( date_i18n( get_option('date_format') . ' ' . get_option('time_format'), strtotime($quote->created_at) ) ); ?></td>
                </tr>
                <?php if ( $quote->expires_at ) : ?>
                <tr>
                    <th><?php esc_html_e( 'Expires', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></th>
                    <td><?php echo esc_html( date_i18n( get_option('date_format'), strtotime($quote->expires_at) ) ); ?></td>
                </tr>
                <?php endif; ?>
                <?php if ( $quote->order_id ) : ?>
                <tr>
                    <th><?php esc_html_e( 'Order', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></th>
                    <td><a href="<?php echo esc_url(admin_url('post.php?post='.$quote->order_id.'&action=edit')); ?>">#<?php echo esc_html($quote->order_id); ?></a></td>
                </tr>
                <?php endif; ?>
            </table>
        </div>

    </div><!-- .tqm-quote-detail-grid -->
</div>

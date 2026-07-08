<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<div class="tqm-quote-form-wrap">
    <h2><?php esc_html_e( 'Your Cart Items', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></h2>
    <p class="tqm-intro"><?php esc_html_e( 'Review the products below and submit your quote request. We\'ll reply with custom pricing.', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></p>

    <!-- Cart preview table -->
    <table class="tqm-cart-preview shop_table">
        <thead>
            <tr>
                <th><?php esc_html_e( 'Product', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></th>
                <th><?php esc_html_e( 'Price', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></th>
                <th><?php esc_html_e( 'Qty', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></th>
                <th><?php esc_html_e( 'Subtotal', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ( $cart_items as $cart_item ) :
            $product      = $cart_item['data'];
            $qty          = $cart_item['quantity'];
            $price        = wc_get_price_including_tax( $product );
            $variation    = $cart_item['variation'] ?? array();
        ?>
            <tr>
                <td>
                    <?php echo wp_kses_post( $product->get_image( array(50,50) ) ); ?>
                    <strong><?php echo esc_html( $product->get_name() ); ?></strong>
                    <?php if ( $variation ) : ?>
                        <br><small>
                        <?php foreach ( $variation as $attr => $val ) :
                            echo esc_html( wc_attribute_label( str_replace('attribute_','',$attr) ) . ': ' . $val . '  ' );
                        endforeach; ?>
                        </small>
                    <?php endif; ?>
                </td>
                <td><?php echo wp_kses_post( wc_price( $price ) ); ?></td>
                <td><?php echo esc_html( $qty ); ?></td>
                <td><?php echo wp_kses_post( wc_price( $price * $qty ) ); ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Contact form -->
    <div class="tqm-contact-form">
        <h3><?php esc_html_e( 'Your Details', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></h3>

        <div id="tqm-form-messages"></div>

        <form id="tqm-quote-form" novalidate>
            <?php if ( ! $is_logged ) : ?>
            <div class="tqm-field-row">
                <div class="tqm-field">
                    <label for="trioquma_name"><?php esc_html_e( 'Full Name', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?> <span class="required">*</span></label>
                    <input type="text" id="trioquma_name" name="trioquma_name" required>
                </div>
                <div class="tqm-field">
                    <label for="trioquma_email"><?php esc_html_e( 'Email Address', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?> <span class="required">*</span></label>
                    <input type="email" id="trioquma_email" name="trioquma_email" required>
                </div>
            </div>
            <?php else : ?>
                <p><?php printf( esc_html__( 'Logged in as %s', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ), esc_html($user->display_name) ); ?></p>
            <?php endif; ?>

            <div class="tqm-field">
                <label for="trioquma_phone"><?php esc_html_e( 'Phone (optional)', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></label>
                <input type="tel" id="trioquma_phone" name="trioquma_phone">
            </div>

            <div class="tqm-field">
                <label for="trioquma_message"><?php esc_html_e( 'Message / Special Requirements (optional)', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></label>
                <textarea id="trioquma_message" name="trioquma_message" rows="4"></textarea>
            </div>

            <button type="submit" class="button tqm-submit-btn">
                <?php esc_html_e( '📋 Submit Quote Request', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?>
            </button>

            <!-- Non-JS fallback hidden fields -->
            <noscript>
                <input type="hidden" name="trioquma_submit_quote" value="1">
                <input type="hidden" name="trioquma_nonce" value="<?php echo esc_attr( wp_create_nonce('trioquma_submit_quote') ); ?>">
            </noscript>
        </form>
    </div>
</div>

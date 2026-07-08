<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<div class="tqm-my-quotes">
    <?php if ( empty( $posts ) ) : ?>
        <p><?php esc_html_e( 'You have not submitted any quote requests yet.', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></p>
        <a href="<?php echo esc_url( wc_get_page_permalink('shop') ); ?>" class="button">
            <?php esc_html_e( 'Start Shopping', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?>
        </a>
    <?php else : ?>
        <table class="woocommerce-orders-table woocommerce-MyAccount-orders shop_table">
            <thead>
                <tr>
                    <th><?php esc_html_e( 'Quote', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></th>
                    <th><?php esc_html_e( 'Date', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></th>
                    <th><?php esc_html_e( 'Items', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></th>
                    <th><?php esc_html_e( 'Status', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></th>
                    <th><?php esc_html_e( 'Actions', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ( $posts as $post ) :
                $q = TRIOQUMA_Quote::get( $post->ID );
                if ( ! $q ) continue;
                $status_label = ucfirst( str_replace('trioquma-','',$q->status) );
            ?>
            <tr>
                <td><strong>#<?php echo esc_html($q->id); ?></strong></td>
                <td><?php echo esc_html( date_i18n( get_option('date_format'), strtotime($q->created_at) ) ); ?></td>
                <td><?php echo count($q->items); ?></td>
                <td><span class="trioquma-badge trioquma-status-<?php echo esc_attr(str_replace('trioquma-','',$q->status)); ?>"><?php echo esc_html($status_label); ?></span></td>
                <td>
                    <a href="<?php echo esc_url( TRIOQUMA_Quote::get_quote_url($q->id) ); ?>" class="button woocommerce-button">
                        <?php esc_html_e( 'View', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?>
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<div class="wrap tqm-admin-wrap">
    <h1><?php esc_html_e( 'Quote Settings', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></h1>
    <?php if ( ! empty( $_GET['saved'] ) ) : ?>
        <div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Settings saved.', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></p></div>
    <?php endif; ?>

    <form method="post" action="<?php echo esc_url( admin_url('admin-post.php') ); ?>">
        <input type="hidden" name="action" value="trioquma_save_settings">
        <?php wp_nonce_field( 'trioquma_save_settings' ); ?>
        <table class="form-table">
            <tr>
                <th><label for="trioquma_admin_email"><?php esc_html_e( 'Admin Notification Email', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></label></th>
                <td>
                    <input type="email" id="trioquma_admin_email" name="trioquma_admin_email"
                           value="<?php echo esc_attr( get_option('trioquma_admin_email', get_option('admin_email')) ); ?>"
                           class="regular-text">
                    <p class="description"><?php esc_html_e( 'Email to notify when a new quote is submitted.', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></p>
                </td>
            </tr>
            <tr>
                <th><label for="trioquma_expiry_days"><?php esc_html_e( 'Quote Expiry (days)', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></label></th>
                <td>
                    <input type="number" id="trioquma_expiry_days" name="trioquma_expiry_days"
                           value="<?php echo esc_attr( get_option('trioquma_expiry_days', 7) ); ?>"
                           min="1" max="365" class="small-text">
                    <p class="description"><?php esc_html_e( 'How many days after sending the quote it remains valid.', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></p>
                </td>
            </tr>
            <tr>
                <th><label for="trioquma_button_label"><?php esc_html_e( 'Cart Button Label', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></label></th>
                <td>
                    <input type="text" id="trioquma_button_label" name="trioquma_button_label"
                           value="<?php echo esc_attr( get_option('trioquma_button_label', '📋 Request a Quote') ); ?>"
                           class="regular-text">
                </td>
            </tr>
        </table>
        <?php submit_button( __( 'Save Settings', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ) ); ?>
    </form>
</div>

<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"></head>
<body style="font-family:Arial,sans-serif;background:#f5f5f5;margin:0;padding:20px">
<div style="max-width:600px;margin:0 auto;background:#fff;border-radius:8px;overflow:hidden">
    <div style="background:#e74c3c;padding:24px">
        <h1 style="color:#fff;margin:0;font-size:20px">🔔 <?php esc_html_e( 'New Quote Request', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></h1>
    </div>
    <div style="padding:32px">
        <p><strong><?php esc_html_e( 'Quote #:', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></strong> <?php echo esc_html($quote->id); ?></p>
        <p><strong><?php esc_html_e( 'From:', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></strong> <?php echo esc_html($quote->customer_name); ?> (<?php echo esc_html($quote->customer_email); ?>)</p>
        <?php if ($quote->customer_phone) : ?>
        <p><strong><?php esc_html_e( 'Phone:', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></strong> <?php echo esc_html($quote->customer_phone); ?></p>
        <?php endif; ?>
        <?php if ($quote->message) : ?>
        <p><strong><?php esc_html_e( 'Message:', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></strong><br><?php echo nl2br(esc_html($quote->message)); ?></p>
        <?php endif; ?>
        <hr>
        <h3><?php esc_html_e( 'Items Requested', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></h3>
        <table width="100%" cellpadding="8" style="border-collapse:collapse">
            <tr style="background:#f5f5f5">
                <th style="text-align:left"><?php esc_html_e('Product','triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce'); ?></th>
                <th style="text-align:right"><?php esc_html_e('Qty','triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce'); ?></th>
                <th style="text-align:right"><?php esc_html_e('Price','triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce'); ?></th>
            </tr>
            <?php foreach ($quote->items as $item) : ?>
            <tr style="border-bottom:1px solid #eee">
                <td><?php echo esc_html($item->item_name); ?></td>
                <td style="text-align:right"><?php echo esc_html($item->qty); ?></td>
                <td style="text-align:right"><?php echo wp_kses_post( wc_price($item->original_price) ); ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
        <div style="margin:24px 0;text-align:center">
            <a href="<?php echo esc_url($admin_url); ?>"
               style="background:#e74c3c;color:#fff;padding:12px 28px;border-radius:4px;text-decoration:none;font-weight:bold">
                <?php esc_html_e( 'Review & Set Prices', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?>
            </a>
        </div>
    </div>
</div>
</body>
</html>

<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"></head>
<body style="font-family:Arial,sans-serif;background:#f5f5f5;margin:0;padding:20px">
<div style="max-width:600px;margin:0 auto;background:#fff;border-radius:8px;overflow:hidden">
    <div style="background:#27ae60;padding:24px">
        <h1 style="color:#fff;margin:0;font-size:20px">💰 <?php esc_html_e( 'Your Quote is Ready!', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></h1>
    </div>
    <div style="padding:32px">
        <p><?php printf( esc_html__( 'Hi %s,', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ), esc_html($quote->customer_name) ); ?></p>
        <p><?php esc_html_e( 'Great news! We\'ve reviewed your request and your custom pricing is ready. Review the prices below, select the products you want, and proceed to checkout.', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></p>

        <table width="100%" cellpadding="8" style="border-collapse:collapse">
            <tr style="background:#f5f5f5">
                <th style="text-align:left"><?php esc_html_e('Product','triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce'); ?></th>
                <th style="text-align:right"><?php esc_html_e('Qty','triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce'); ?></th>
                <th style="text-align:right"><?php esc_html_e('Your Price','triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce'); ?></th>
                <th style="text-align:right"><?php esc_html_e('Total','triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce'); ?></th>
            </tr>
            <?php
            $grand = 0;
            foreach ($quote->items as $item) :
                $p = floatval($item->quoted_price) ?: floatval($item->original_price);
                $grand += $p * $item->qty;
            ?>
            <tr style="border-bottom:1px solid #eee">
                <td><?php echo esc_html($item->item_name); ?></td>
                <td style="text-align:right"><?php echo esc_html($item->qty); ?></td>
                <td style="text-align:right;color:<?php echo floatval($item->quoted_price) < floatval($item->original_price) ? '#27ae60' : 'inherit'; ?>">
                    <?php echo wp_kses_post( wc_price($p) ); ?>
                </td>
                <td style="text-align:right"><?php echo wp_kses_post( wc_price($p * $item->qty) ); ?></td>
            </tr>
            <?php endforeach; ?>
            <tr style="border-top:2px solid #2c3e50">
                <td colspan="3" style="text-align:right"><strong><?php esc_html_e('Total:','triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce'); ?></strong></td>
                <td style="text-align:right"><strong><?php echo wp_kses_post( wc_price($grand) ); ?></strong></td>
            </tr>
        </table>

        <?php if ($quote->admin_note) : ?>
        <div style="background:#fef9e7;border-left:4px solid #f39c12;padding:12px;margin:16px 0">
            <strong><?php esc_html_e('Note:','triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce'); ?></strong> <?php echo nl2br(esc_html($quote->admin_note)); ?>
        </div>
        <?php endif; ?>

        <?php if ($quote->expires_at) : ?>
        <p style="color:#e74c3c;font-size:13px">
            ⚠️ <?php printf( esc_html__( 'This quote expires on %s.', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ), esc_html( date_i18n( get_option( 'date_format' ), strtotime( $quote->expires_at ) ) ) ); ?>
        </p>
        <?php endif; ?>

        <div style="margin:24px 0;text-align:center">
            <a href="<?php echo esc_url($quote_url); ?>"
               style="background:#27ae60;color:#fff;padding:14px 32px;border-radius:4px;text-decoration:none;font-weight:bold;font-size:16px">
                🛒 <?php esc_html_e( 'Review &amp; Buy Now', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?>
            </a>
        </div>
    </div>
</div>
</body>
</html>

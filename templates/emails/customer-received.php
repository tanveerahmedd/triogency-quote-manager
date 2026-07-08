<?php
if ( ! defined( 'ABSPATH' ) ) exit;
$site_name = get_bloginfo('name');
$site_url  = home_url('/');
?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title><?php echo esc_html($site_name); ?></title></head>
<body style="font-family:Arial,sans-serif;background:#f5f5f5;margin:0;padding:20px">
<div style="max-width:600px;margin:0 auto;background:#fff;border-radius:8px;overflow:hidden">
    <div style="background:#2c3e50;padding:24px;text-align:center">
        <h1 style="color:#fff;margin:0;font-size:22px"><?php echo esc_html($site_name); ?></h1>
    </div>
    <div style="padding:32px">
        <h2 style="color:#2c3e50">✅ <?php esc_html_e( 'Quote Request Received', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></h2>
        <p><?php printf( esc_html__( 'Hi %s,', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ), esc_html($quote->customer_name) ); ?></p>
        <p><?php esc_html_e( 'We\'ve received your quote request and our team will review it shortly. We\'ll email you as soon as your custom pricing is ready.', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></p>
        <p><strong><?php esc_html_e( 'Quote Reference:', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></strong> #<?php echo esc_html($quote->id); ?></p>
        <p><strong><?php esc_html_e( 'Products Requested:', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?></strong> <?php echo count($quote->items); ?></p>
        <div style="margin:24px 0;text-align:center">
            <a href="<?php echo esc_url(TRIOQUMA_Quote::get_quote_url($quote->id)); ?>"
               style="background:#2c3e50;color:#fff;padding:12px 28px;border-radius:4px;text-decoration:none;font-weight:bold">
                <?php esc_html_e( 'View Quote Status', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ); ?>
            </a>
        </div>
    </div>
    <div style="background:#f5f5f5;padding:16px;text-align:center;font-size:12px;color:#999">
        <a href="<?php echo esc_url($site_url); ?>"><?php echo esc_html($site_name); ?></a>
    </div>
</div>
</body>
</html>

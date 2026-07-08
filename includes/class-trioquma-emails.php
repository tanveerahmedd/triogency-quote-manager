<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class TRIOQUMA_Emails {

    public static function init() {
        // Hook into tqm actions to send emails
        add_action( 'trioquma_quote_status_changed', array( __CLASS__, 'on_status_change' ), 10, 2 );
    }

    public static function on_status_change( $quote_id, $new_status ) {
        if ( $new_status === TRIOQUMA_Post_Type::STATUS_QUOTED ) {
            self::send_customer_quote_ready( $quote_id );
        }
    }

    /* ------------------------------------------------------------------ *
     *  Email: customer - quote received                                  *
     * ------------------------------------------------------------------ */
    public static function send_customer_received( $quote_id ) {
        $quote = TRIOQUMA_Quote::get( $quote_id );
        if ( ! $quote ) return;

        $to      = $quote->customer_email;
        $subject = /* translators: %s: site name */
        sprintf( __( '[%s] Your Quote Request Has Been Received', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ), get_bloginfo('name') );

        ob_start();
        include self::get_template( 'customer-received.php' );
        $body = ob_get_clean();

        self::send( $to, $subject, $body );
    }

    /* ------------------------------------------------------------------ *
     *  Email: admin - new quote submitted                                *
     * ------------------------------------------------------------------ */
    public static function send_admin_new_quote( $quote_id ) {
        $quote = TRIOQUMA_Quote::get( $quote_id );
        if ( ! $quote ) return;

        $to      = get_option( 'trioquma_admin_email', get_option('admin_email') );
        $subject = /* translators: 1: site name, 2: customer name */
        sprintf( __( '[%1\$s] New Quote Request from %2\$s', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ), get_bloginfo('name'), $quote->customer_name );

        $admin_url = admin_url( 'admin.php?page=trioquma-quotes&quote_id=' . $quote_id );

        ob_start();
        include self::get_template( 'admin-new-quote.php' );
        $body = ob_get_clean();

        self::send( $to, $subject, $body );
    }

    /* ------------------------------------------------------------------ *
     *  Email: customer - admin has set prices                            *
     * ------------------------------------------------------------------ */
    public static function send_customer_quote_ready( $quote_id ) {
        $quote = TRIOQUMA_Quote::get( $quote_id );
        if ( ! $quote ) return;

        $to      = $quote->customer_email;
        $subject = /* translators: %s: site name */
        sprintf( __( '[%s] Your Quote is Ready - Review and Purchase', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' ), get_bloginfo('name') );
        $quote_url = TRIOQUMA_Quote::get_quote_url( $quote_id );

        ob_start();
        include self::get_template( 'customer-quote-ready.php' );
        $body = ob_get_clean();

        self::send( $to, $subject, $body );
    }

    /* ------------------------------------------------------------------ *
     *  Core mailer                                                        *
     * ------------------------------------------------------------------ */
    private static function send( $to, $subject, $body ) {
        $headers = array(
            'Content-Type: text/html; charset=UTF-8',
            'From: ' . get_bloginfo('name') . ' <' . get_option('admin_email') . '>',
        );
        wp_mail( $to, $subject, $body, $headers );
    }

    private static function get_template( $file ) {
        // Allow themes to override
        $theme_file = get_stylesheet_directory() . '/tam-quote-manager/emails/' . $file;
        if ( file_exists( $theme_file ) ) return $theme_file;
        return TRIOQUMA_PLUGIN_DIR . 'templates/emails/' . $file;
    }
}

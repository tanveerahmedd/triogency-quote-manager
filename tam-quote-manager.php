<?php
/**
 * Plugin Name:       Triogency Quote Manager – B2B & Wholesale Price Requests for WooCommerce
 * Plugin URI:        https://triogency.com/plugins/triogency-quote-manager/
 * Description:       Full B2B & wholesale quote workflow for WooCommerce: customers request custom prices, admin quotes per item, customers select and buy. Woodmart compatible.
 * Version:           1.0.7
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Author:            Tanveer Ahmed
 * Author URI:        https://triogency.com/
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce
 * Domain Path:       /languages
 * WC requires at least: 5.0
 * WC tested up to:   8.9
 * Requires Plugins:   woocommerce
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'TRIOQUMA_VERSION',     '1.0.7' );
define( 'TRIOQUMA_PLUGIN_FILE', __FILE__ );
define( 'TRIOQUMA_PLUGIN_DIR',  plugin_dir_path( __FILE__ ) );
define( 'TRIOQUMA_PLUGIN_URL',  plugin_dir_url( __FILE__ ) );

require_once TRIOQUMA_PLUGIN_DIR . 'includes/class-trioquma-install.php';

register_activation_hook( __FILE__, array( 'TRIOQUMA_Install', 'activate' ) );
register_deactivation_hook( __FILE__, array( 'TRIOQUMA_Install', 'deactivate' ) );

function trioquma_check_dependencies() {
    if ( ! class_exists( 'WooCommerce' ) ) {
        add_action( 'admin_notices', function () {
            echo '<div class="notice notice-error"><p>'
                . esc_html__( 'Triogency Quote Manager requires WooCommerce to be installed and active.', 'triogency-quote-manager-b2b-wholesale-price-requests-for-woocommerce' )
                . '</p></div>';
        } );
        return false;
    }
    return true;
}

function trioquma_init() {
    if ( ! trioquma_check_dependencies() ) return;

    require_once TRIOQUMA_PLUGIN_DIR . 'includes/class-trioquma-post-type.php';
    require_once TRIOQUMA_PLUGIN_DIR . 'includes/class-trioquma-quote.php';
    require_once TRIOQUMA_PLUGIN_DIR . 'includes/class-trioquma-cart.php';
    require_once TRIOQUMA_PLUGIN_DIR . 'includes/class-trioquma-emails.php';
    require_once TRIOQUMA_PLUGIN_DIR . 'admin/class-trioquma-admin.php';
    require_once TRIOQUMA_PLUGIN_DIR . 'public/class-trioquma-public.php';

    TRIOQUMA_Post_Type::init();
    TRIOQUMA_Cart::init();
    TRIOQUMA_Emails::init();
    TRIOQUMA_Admin::init();
    TRIOQUMA_Public::init();
}
add_action( 'plugins_loaded', 'trioquma_init' );

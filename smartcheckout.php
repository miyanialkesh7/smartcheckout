<?php
/**
 * Plugin Name: SmartCheckout — Field Editor for WooCommerce
 * Description: Effortlessly edit field labels, and control visibility and required status for optional checkout fields — all from a simple, intuitive interface.
 * Version: 1.0.12
 * Author: Faraz Shoaib
 * Requires at least: 5.6
 * Requires PHP: 7.2
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: smartcheckout
 * Domain Path: /languages
 */

// Prevent direct access
defined( 'ABSPATH' ) || exit;

// ✅ WooCommerce dependency check
if ( ! in_array( 'woocommerce/woocommerce.php', apply_filters( 'active_plugins', get_option( 'active_plugins' ) ) ) ) {
    add_action( 'admin_notices', function () {
        echo '<div class="notice notice-error"><p><strong>SmartCheckout for Woo</strong> requires <a href="https://wordpress.org/plugins/woocommerce/">WooCommerce</a> to be installed and active.</p></div>';
    } );
    return;
}

// ✅ Define constants
define( 'SMARTCHECKOUT_VERSION', '1.0.12' );
define( 'SMARTCHECKOUT_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );
define( 'SMARTCHECKOUT_PLUGIN_URL', plugin_dir_url( __FILE__ ) );



// Include required files
require_once SMARTCHECKOUT_PLUGIN_PATH . 'includes/class-plugin.php';
require_once SMARTCHECKOUT_PLUGIN_PATH . 'includes/frontend/Checkout.php';
require_once SMARTCHECKOUT_PLUGIN_PATH . 'includes/admin/Admin.php';
require_once SMARTCHECKOUT_PLUGIN_PATH . 'includes/frontend/field-overrides.php';


// Initialize plugin
add_action( 'plugins_loaded', function () {
    SmartCheckout\Plugin::instance();
});

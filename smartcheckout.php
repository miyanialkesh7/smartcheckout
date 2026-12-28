<?php
/**
 * Plugin Name: SmartCheckout — Field Editor for WooCommerce
 * Description: Effortlessly edit field labels, and control visibility and required status for optional checkout fields — all from a simple, intuitive interface.
 * Version: 1.1.0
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

function smartcheckout_pro_plugin_is_active() {
    if ( defined( 'SMARTCHECKOUT_PRO_VERSION' ) ) {
        return true;
    }

    if ( ! function_exists( 'is_plugin_active' ) ) {
        require_once ABSPATH . 'wp-admin/includes/plugin.php';
    }

    return is_plugin_active( 'smartcheckout-pro/smartcheckout-pro.php' );
}

if ( ! function_exists( 'smartcheckout_fs' ) ) {
    /**
     * Returns the Freemius instance for the WordPress.org version.
     *
     * @return Freemius|null
     */
    function smartcheckout_fs() {
        global $smartcheckout_fs;

        // Pro owns the shared Freemius product when both plugins are active.
        if ( smartcheckout_pro_plugin_is_active() ) {
            return null;
        }

        if ( ! isset( $smartcheckout_fs ) ) {
            $sdk_path = plugin_dir_path( __FILE__ ) . 'vendor/freemius/start.php';

            if ( ! file_exists( $sdk_path ) ) {
                return null;
            }

            require_once $sdk_path;

            $smartcheckout_fs = fs_dynamic_init(
                array(
                    'id'                  => '33400',
                    'slug'                => 'smartcheckout',
                    'premium_slug'        => 'smartcheckout-pro',
                    'type'                => 'plugin',
                    'public_key'          => 'pk_241f686638f5b29cdfd724a92fcca',
                    'is_premium'          => false,
                    'is_premium_only'     => false,
                    'has_premium_version' => true,
                    'has_addons'          => false,
                    'has_paid_plans'      => true,
                    'is_org_compliant'    => true,
                    'parallel_activation' => array(
                        'enabled'                   => true,
                        'premium_version_basename' => 'smartcheckout-pro/smartcheckout-pro.php',
                    ),
                    'menu'                => array(
                        'slug'    => 'smartcheckout',
                        'parent'  => array(
                            'slug' => 'woocommerce',
                        ),
                        'contact' => false,
                        'support' => false,
                        'addons'  => false,
                        'pricing' => true,
                        'account' => true,
                    ),
                )
            );
        }

        return $smartcheckout_fs;
    }
}

function smartcheckout_freemius_connect_header() {
    return __( 'Help improve SmartCheckout', 'smartcheckout' );
}

function smartcheckout_freemius_connect_message() {
    return __( 'Share basic site and WordPress environment information with Freemius to help improve SmartCheckout. You can skip this and keep using the free checkout editor.', 'smartcheckout' );
}

$smartcheckout_fs_instance = smartcheckout_fs();

if ( is_object( $smartcheckout_fs_instance ) ) {
    $smartcheckout_fs_instance->add_filter( 'connect_header', 'smartcheckout_freemius_connect_header' );
    $smartcheckout_fs_instance->add_filter( 'connect_header_on_update', 'smartcheckout_freemius_connect_header' );
    $smartcheckout_fs_instance->add_filter( 'connect_message', 'smartcheckout_freemius_connect_message' );
    $smartcheckout_fs_instance->add_filter( 'connect_message_on_update', 'smartcheckout_freemius_connect_message' );
}

function smartcheckout_add_privacy_policy_content() {
    if ( ! function_exists( 'wp_add_privacy_policy_content' ) ) {
        return;
    }

    $content = '<p>' . wp_kses_post( __( 'If the site administrator opts in to SmartCheckout usage tracking, Freemius receives basic website and WordPress environment information, plugin activation and deactivation information, and any optional deactivation feedback. SmartCheckout does not send checkout settings, customer checkout entries, or order data to Freemius. The administrator can skip or disable the connection. See the <a href="https://freemius.com/privacy/">Freemius Privacy Policy</a> for details.', 'smartcheckout' ) ) . '</p>';

    wp_add_privacy_policy_content( 'SmartCheckout', $content );
}
add_action( 'admin_init', 'smartcheckout_add_privacy_policy_content' );

// ✅ WooCommerce dependency check
// Network-activated plugins on multisite aren't listed in `active_plugins`.
if ( ! in_array( 'woocommerce/woocommerce.php', apply_filters( 'active_plugins', get_option( 'active_plugins' ) ), true )
    && ! ( function_exists( 'is_multisite' ) && is_multisite() && array_key_exists( 'woocommerce/woocommerce.php', (array) get_site_option( 'active_sitewide_plugins' ) ) ) ) {
    add_action( 'admin_notices', function () {
        echo '<div class="notice notice-error"><p><strong>SmartCheckout for Woo</strong> requires <a href="https://wordpress.org/plugins/woocommerce/">WooCommerce</a> to be installed and active.</p></div>';
    } );
    return;
}

// ✅ Define constants
define( 'SMARTCHECKOUT_VERSION', '1.1.0' );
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

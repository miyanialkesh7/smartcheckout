<?php
/**
 * Override checkout field labels using saved SmartCheckout config.
 */

defined( 'ABSPATH' ) || exit;

add_action('wp_enqueue_scripts', 'scfw_enqueue_frontend_js');
function scfw_enqueue_frontend_js() {
    if (is_checkout()) {
        if ( get_option( 'smartcheckout_modern_classic_style' ) && scfw_is_classic_checkout_page() ) {
            wp_enqueue_style(
                'smartcheckout-modern-classic',
                plugin_dir_url(__FILE__) . '../../assets/css/modern-classic-checkout.css',
                [],
                SMARTCHECKOUT_VERSION
            );
        }

        wp_enqueue_script(
            'smartcheckout-label-fix',
            plugin_dir_url(__FILE__) . '../../assets/js/label-fix.js',
            ['jquery'],
            SMARTCHECKOUT_VERSION,
            true
        );

        $config = get_option('smartcheckout_field_config', []);
        $fields = [];

        foreach ($config as $key => $data) {
            if ( empty($data['label']) ) {
                continue;
            }

            $fields[$key] = [
                'label'    => isset($data['label']) ? $data['label'] : '',
                'required' => !empty($data['required']),
            ];
        }

        wp_localize_script('smartcheckout-label-fix', 'SmartCheckoutLabels', [
            'fields' => $fields,
        ]);
    }
}

/**
 * Checks whether the checkout page is using the classic shortcode.
 *
 * @return bool
 */
function scfw_is_classic_checkout_page() {
    $checkout_page_id = function_exists( 'wc_get_page_id' ) ? wc_get_page_id( 'checkout' ) : 0;

    if ( $checkout_page_id <= 0 ) {
        return false;
    }

    $checkout_post = get_post( $checkout_page_id );

    if ( ! $checkout_post ) {
        return false;
    }

    if ( function_exists( 'has_block' ) && has_block( 'woocommerce/checkout', $checkout_post ) ) {
        return false;
    }

    return has_shortcode( $checkout_post->post_content, 'woocommerce_checkout' );
}

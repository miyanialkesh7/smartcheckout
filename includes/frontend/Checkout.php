<?php
namespace SmartCheckout\Frontend;

defined( 'ABSPATH' ) || exit;

/**
 * Class Checkout
 *
 * Applies admin configurations (label, required, visible) to WooCommerce checkout fields.
 */

class Checkout {

    /**
     * Constructor to hook into WooCommerce filters and actions.
     */
    public function __construct() {       
        if ( ! is_admin() ) {
            add_filter('woocommerce_checkout_fields', [$this, 'apply_field_config']);
        }
    }  

    /**
     * Apply saved SmartCheckout field configurations (label, required, visible)
     * to WooCommerce checkout fields before rendering.
     *
     * @param array $fields The original WooCommerce checkout fields.
     * @return array Modified checkout fields with configuration applied.
     */

    public function apply_field_config( $fields ) {       

        $config = get_option('smartcheckout_field_config', []);

        // Protected fields retain WooCommerce's required and visibility behavior.
        $locked_fields = [
            'billing_first_name',
            'billing_last_name',
            'billing_address_1',
            'billing_city',
            'billing_postcode',
            'billing_country',
            'billing_state',
            'billing_email',
        ];

        foreach ( $fields as $section => &$group ) {
            foreach ( $group as $key => &$field ) {
                if ( isset($config[$key]) ) {
                    $conf = $config[$key];

                    // Apply label
                    if ( ! empty( $conf['label'] ) ) {
                        $field['label'] = $conf['label'];
                    }

                    if ( in_array( $key, $locked_fields, true ) ) {
                        continue;
                    }

                    // Required override
                    $field['required'] = !empty($conf['required']);

                    // Apply visibility
                    if ( isset($conf['visible']) && !$conf['visible'] ) {
                        unset($group[$key]);
                    }
                }
            }

            // Clean up empty sections
            if ( empty($group) ) {
                unset($fields[$section]);
            }
        }

        return $fields;
    }
}

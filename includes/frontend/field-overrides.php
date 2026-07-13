<?php
/**
 * Override checkout field labels using saved SmartCheckout config.
 */
add_action('wp_enqueue_scripts', 'scfw_enqueue_frontend_js');
function scfw_enqueue_frontend_js() {
    if (is_checkout()) {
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

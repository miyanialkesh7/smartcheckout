<?php

function is_admin() {
    return false;
}

function add_filter( $name, $callback ) {
    return true;
}

function get_option( $name, $default = false ) {
    return $GLOBALS['smartcheckout_test_config'];
}

require_once dirname( __DIR__ ) . '/includes/frontend/Checkout.php';

function expect_field( $actual, $expected, $message ) {
    if ( $actual !== $expected ) {
        throw new RuntimeException( $message . ': expected ' . var_export( $expected, true ) . ', got ' . var_export( $actual, true ) );
    }
}

$GLOBALS['smartcheckout_test_config'] = [
    'billing_email'   => [ 'label' => 'Email for receipt', 'required' => 0, 'visible' => 0 ],
    'billing_state'   => [ 'label' => 'Province', 'required' => 1, 'visible' => 0 ],
    'billing_company' => [ 'label' => 'Company', 'required' => 1, 'visible' => 1 ],
    'billing_phone'   => [ 'required' => 0, 'visible' => 0 ],
];

$fields = [
    'billing' => [
        'billing_email'   => [ 'label' => 'Email address', 'required' => true ],
        'billing_state'   => [ 'label' => 'State', 'required' => false ],
        'billing_company' => [ 'label' => 'Company name', 'required' => false ],
        'billing_phone'   => [ 'label' => 'Phone', 'required' => false ],
    ],
];

$checkout = new SmartCheckout\Frontend\Checkout();
$result   = $checkout->apply_field_config( $fields );

expect_field( $result['billing']['billing_email']['label'], 'Email for receipt', 'Protected label' );
expect_field( $result['billing']['billing_email']['required'], true, 'Required protected field' );
expect_field( $result['billing']['billing_state']['required'], false, 'Optional protected field' );
expect_field( $result['billing']['billing_company']['required'], true, 'Editable required field' );
expect_field( isset( $result['billing']['billing_phone'] ), false, 'Hidden optional field' );

echo "Checkout field behavior passed.\n";

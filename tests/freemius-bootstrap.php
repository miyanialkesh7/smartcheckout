<?php

$mode = isset( $argv[1] ) ? $argv[1] : '';
if ( ! in_array( $mode, array( 'free', 'pro' ), true ) ) {
    throw new RuntimeException( 'Expected free or pro mode.' );
}

$fixture = tempnam( sys_get_temp_dir(), 'sc-fs-' );
unlink( $fixture );
mkdir( $fixture );
mkdir( $fixture . '/vendor' );
mkdir( $fixture . '/vendor/freemius' );
file_put_contents( $fixture . '/vendor/freemius/start.php', '<?php' );

$GLOBALS['smartcheckout_test_fixture'] = $fixture;
$GLOBALS['smartcheckout_test_pro_active'] = ( 'pro' === $mode );
$GLOBALS['smartcheckout_test_init'] = array();
$GLOBALS['smartcheckout_test_actions'] = array();
$GLOBALS['smartcheckout_test_filters'] = array();

define( 'ABSPATH', $fixture . '/' );

function plugin_dir_path( $file ) {
    return $GLOBALS['smartcheckout_test_fixture'] . '/';
}

function is_plugin_active( $plugin ) {
    if ( 'smartcheckout-pro/smartcheckout-pro.php' !== $plugin ) {
        throw new RuntimeException( 'Unexpected Pro plugin basename.' );
    }

    return $GLOBALS['smartcheckout_test_pro_active'];
}

function fs_dynamic_init( $settings ) {
    $GLOBALS['smartcheckout_test_init'][] = $settings;

    return new SmartCheckout_Test_Freemius();
}

class SmartCheckout_Test_Freemius {
    public function add_filter( $name, $callback ) {
        $GLOBALS['smartcheckout_test_filters'][ $name ] = $callback;
    }
}

function __( $text, $domain ) {
    return $text;
}

function add_action( $name, $callback ) {
    $GLOBALS['smartcheckout_test_actions'][ $name ] = $callback;
}

function apply_filters( $name, $value ) {
    return $value;
}

function get_option( $name ) {
    return array();
}

require dirname( __DIR__ ) . '/smartcheckout.php';

if ( 'pro' === $mode ) {
    if ( 0 !== count( $GLOBALS['smartcheckout_test_init'] ) || null !== smartcheckout_fs() ) {
        throw new RuntimeException( 'Free initialized a second Freemius instance with Pro active.' );
    }
} else {
    if ( 1 !== count( $GLOBALS['smartcheckout_test_init'] ) ) {
        throw new RuntimeException( 'Free did not initialize Freemius.' );
    }

    $settings = $GLOBALS['smartcheckout_test_init'][0];
    if (
        '33400' !== $settings['id'] ||
        'smartcheckout' !== $settings['slug'] ||
        'smartcheckout-pro' !== $settings['premium_slug'] ||
        true !== $settings['is_org_compliant'] ||
        true !== $settings['parallel_activation']['enabled'] ||
        'smartcheckout-pro/smartcheckout-pro.php' !== $settings['parallel_activation']['premium_version_basename'] ||
        true !== $settings['menu']['pricing'] ||
        ! is_object( smartcheckout_fs() )
    ) {
        throw new RuntimeException( 'Free Freemius configuration is incomplete.' );
    }
}

if ( ! isset( $GLOBALS['smartcheckout_test_actions']['admin_notices'] ) ) {
    throw new RuntimeException( 'Missing WooCommerce notice was not registered.' );
}

unlink( $fixture . '/vendor/freemius/start.php' );
rmdir( $fixture . '/vendor/freemius' );
rmdir( $fixture . '/vendor' );
rmdir( $fixture );

echo "Freemius bootstrap ($mode) passed.\n";

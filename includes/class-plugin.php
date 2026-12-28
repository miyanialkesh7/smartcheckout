<?php
namespace SmartCheckout;

defined( 'ABSPATH' ) || exit;

use SmartCheckout\Frontend\Checkout;

/**
 * Main Plugin Class
 *
 * Bootstraps the SmartCheckout plugin. Handles instantiation of admin and frontend classes.
 *
 * @since 1.0.0
 * @package SmartCheckout
 */

final class Plugin {

    /**
     * Holds the singleton instance of the plugin.
     *
     * @var Plugin
     */

    private static $instance;

    /**
     * Returns the singleton instance of the plugin.
     *
     * @since 1.0.0
     * @return Plugin
     */

    public static function instance() {
        return self::$instance ?? self::$instance = new self;
    }

    /**
     * Plugin constructor.
     *
     * Initializes admin or frontend components based on context.
     *
     * @since 1.0.0
     */

    public function __construct() {
        if (is_admin()) {
            new Admin\Admin();
        }
        new Frontend\Checkout(); // Frontend functionality is always needed (even on frontend ajax)
    }
}


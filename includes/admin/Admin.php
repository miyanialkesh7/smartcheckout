<?php
namespace SmartCheckout\Admin;

/**
 * Class Admin
 *
 * Manages the admin settings page for SmartCheckout plugin.
 *
 * @package SmartCheckout\Admin
 * @since 1.0.0
 */
class Admin {

    /**
     * Admin constructor.
     *
     * @since 1.0.0
     */
    public function __construct() {
        add_action('admin_menu', [ $this, 'menu' ]);
        add_action('admin_enqueue_scripts', [ $this, 'enqueue_assets' ]);
        add_action('admin_init', [ $this, 'handle_review_action' ]);
    }

    /**
     * Registers submenu page under WooCommerce menu.
     *
     * @since 1.0.0
     */
    public function menu() {
        add_submenu_page(
            'woocommerce',
            'SmartCheckout',
            'SmartCheckout',
            'manage_options',
            'smartcheckout',
            [ $this, 'render' ]
        );
    }

    /**
     * Renders the admin settings form and saves field config.
     *
     * @since 1.0.0
     */
    public function render() {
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

        if ( isset( $_POST['smartcheckout_fields'] ) && check_admin_referer('smartcheckout_save') ) {
            $submitted_raw = isset( $_POST['smartcheckout_fields'] )
                ? (array) wp_unslash( $_POST['smartcheckout_fields'] )
                : [];

            $cleaned = [];

            foreach ( $submitted_raw as $key => $field ) {
                $key = sanitize_key( $key );
                $cleaned[ $key ] = [
                    'label'    => isset($field['label']) ? sanitize_text_field($field['label']) : '',
                    'required' => in_array( $key, $locked_fields ) ? 1 : ( isset($field['required']) ? 1 : 0 ),
                    'visible'  => in_array( $key, $locked_fields ) ? 1 : ( isset($field['visible']) ? 1 : 0 ),
                ];
            }

            update_option( 'smartcheckout_field_config', $cleaned );
            update_option( 'smartcheckout_has_saved_settings', 1 );
            echo '<div class="updated"><p>Settings saved.</p></div>';
        }

        $checkout    = new \WC_Checkout();
        $all_fields  = $checkout->checkout_fields;
        $fields      = array_filter($all_fields, function ($key) {
            return in_array($key, ['billing', 'order'], true);
        }, ARRAY_FILTER_USE_KEY);
        $saved       = get_option('smartcheckout_field_config', []);
        ?>

        <div class="wrap">
            <h1>SmartCheckout Field Manager</h1>
            <?php $this->render_review_request(); ?>
            <?php if ( ! $this->is_pro_active() ) : ?>
            <section class="smartcheckout-pro-panel" aria-labelledby="smartcheckout-pro-title">
                <div class="smartcheckout-pro-content">
                    <span class="smartcheckout-pro-kicker">SmartCheckout Pro</span>
                    <h2 id="smartcheckout-pro-title">Need more checkout control?</h2>
                    <p>Add custom checkout fields, use conditional display rules, and show submitted values in WooCommerce orders and emails without writing code.</p>

                    <ul class="smartcheckout-pro-features">
                        <li>Add custom checkout fields</li>
                        <li>Multiple advanced field types</li>
                        <li>Basic conditional display rules</li>
                        <li>Show field values in order admin</li>
                        <li>Include submitted values in order emails</li>
                        <li>Reorder advanced checkout fields</li>
                    </ul>
                </div>

                <div class="smartcheckout-pro-cta">
                    <h3>Upgrade when your checkout needs more.</h3>
                    <p>Start with the free field editor, then move to Pro when you need advanced field creation and output controls.</p>
                    <a class="button button-primary" href="https://checkout.freemius.com/plugin/33400/plan/54827/" target="_blank" rel="noopener noreferrer">View Pro Features</a>
                    <p class="smartcheckout-pro-note">Launch offer: use LAUNCH20 for 20% off.</p>
                </div>
            </section>

            <details class="smartcheckout-comparison-card">
                <summary>Compare Free vs Pro features</summary>
                <table class="widefat smartcheckout-comparison-table">
                    <thead>
                        <tr>
                            <th>Feature</th>
                            <th>Free</th>
                            <th>Pro</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Edit checkout labels</td>
                            <td><span class="smartcheckout-yes">Yes</span></td>
                            <td><span class="smartcheckout-yes">Yes</span></td>
                        </tr>
                        <tr>
                            <td>Show or hide optional fields</td>
                            <td><span class="smartcheckout-yes">Yes</span></td>
                            <td><span class="smartcheckout-yes">Yes</span></td>
                        </tr>
                        <tr>
                            <td>Add new custom checkout fields</td>
                            <td><span class="smartcheckout-no">No</span></td>
                            <td><span class="smartcheckout-pro-yes">Yes</span></td>
                        </tr>
                        <tr>
                            <td>Conditional display rules</td>
                            <td><span class="smartcheckout-no">No</span></td>
                            <td><span class="smartcheckout-pro-yes">Yes</span></td>
                        </tr>
                        <tr>
                            <td>Show field values in orders and emails</td>
                            <td><span class="smartcheckout-no">No</span></td>
                            <td><span class="smartcheckout-pro-yes">Yes</span></td>
                        </tr>
                    </tbody>
                </table>
            </details>
            <?php endif; ?>
            <form method="post">
                <?php wp_nonce_field('smartcheckout_save'); ?>
                <table class="widefat fixed striped">
                    <thead>
                        <tr>
                            <th>Field Key</th>
                            <th>Type</th>
                            <th>Label</th>
                            <th>Required</th>
                            <th>Visible</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($fields as $section => $group): ?>
                            <?php foreach ($group as $key => $field): 
                                $conf     = $saved[$key] ?? [];
                                $label    = $conf['label'] ?? $field['label'] ?? '';
                                $required = $conf['required'] ?? $field['required'] ?? false;
                                $visible  = $conf['visible'] ?? true;
                                $locked   = in_array($key, $locked_fields);
                            ?>
                            <tr>
                                <td><?php echo esc_html($key); ?></td>
                                <td><?php echo esc_html( isset($field['type']) ? $field['type'] : 'N/A' ); ?></td>
                                <td>
                                    <input type="text" name="smartcheckout_fields[<?php echo esc_attr($key); ?>][label]" value="<?php echo esc_attr($label); ?>" />
                                </td>
                                <td class="<?php echo $locked ? 'locked-col' : ''; ?>">
                                    <?php if ($locked): ?>
                                        🔒
                                    <?php else: ?>
                                        <input type="checkbox" name="smartcheckout_fields[<?php echo esc_attr($key); ?>][required]" value="1" <?php checked($required); ?> />
                                    <?php endif; ?>
                                </td>
                                <td class="<?php echo $locked ? 'locked-col' : ''; ?>">
                                    <?php if ($locked): ?>
                                        🔒
                                    <?php else: ?>
                                        <input type="checkbox" name="smartcheckout_fields[<?php echo esc_attr($key); ?>][visible]" value="1" <?php checked($visible); ?> />
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php submit_button(); ?>
            </form>
        </div>
        <?php
    }

    /**
     * Handles review request button actions.
     *
     * @return void
     */
    public function handle_review_action() {
        if ( ! is_admin() || ! current_user_can( 'manage_options' ) ) {
            return;
        }

        if ( ! isset( $_GET['smartcheckout_review_action'], $_GET['_wpnonce'] ) ) {
            return;
        }

        if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'smartcheckout_review_action' ) ) {
            return;
        }

        $action = sanitize_key( wp_unslash( $_GET['smartcheckout_review_action'] ) );

        if ( $action === 'later' ) {
            update_option( 'smartcheckout_review_later_until', time() + WEEK_IN_SECONDS );
        } elseif ( $action === 'reviewed' ) {
            update_option( 'smartcheckout_review_dismissed', 1 );
        }

        wp_safe_redirect( remove_query_arg( [ 'smartcheckout_review_action', '_wpnonce' ] ) );
        exit;
    }

    /**
     * Renders a gentle review request after the plugin has been used.
     *
     * @return void
     */
    private function render_review_request() {
        if ( get_option( 'smartcheckout_review_dismissed' ) ) {
            return;
        }

        if ( ! get_option( 'smartcheckout_has_saved_settings' ) ) {
            return;
        }

        $later_until = (int) get_option( 'smartcheckout_review_later_until', 0 );
        if ( $later_until && $later_until > time() ) {
            return;
        }

        $later_url = wp_nonce_url(
            add_query_arg( 'smartcheckout_review_action', 'later' ),
            'smartcheckout_review_action'
        );

        $reviewed_url = wp_nonce_url(
            add_query_arg( 'smartcheckout_review_action', 'reviewed' ),
            'smartcheckout_review_action'
        );
        ?>
        <section class="smartcheckout-review-card" aria-labelledby="smartcheckout-review-title">
            <div>
                <h2 id="smartcheckout-review-title">Enjoying SmartCheckout?</h2>
                <p>If it helped you customize your WooCommerce checkout, a quick review would mean a lot and help us keep improving the plugin.</p>
            </div>
            <div class="smartcheckout-review-actions">
                <a class="button button-primary" href="https://wordpress.org/support/plugin/smartcheckout/reviews/#new-post" target="_blank" rel="noopener noreferrer">Leave a Review</a>
                <a class="button" href="<?php echo esc_url( $later_url ); ?>">Maybe Later</a>
                <a class="button button-link" href="<?php echo esc_url( $reviewed_url ); ?>">Already Reviewed</a>
            </div>
        </section>
        <?php
    }

    /**
     * Checks whether SmartCheckout Pro is installed or active.
     *
     * @return bool
     */
    private function is_pro_active() {
        if ( class_exists( '\\SmartCheckoutPro\\Plugin' ) || defined( 'SMARTCHECKOUT_PRO_VERSION' ) ) {
            return true;
        }

        if ( ! function_exists( 'is_plugin_active' ) ) {
            require_once ABSPATH . 'wp-admin/includes/plugin.php';
        }

        return is_plugin_active( 'smartcheckout-pro/smartcheckout-pro.php' ) || file_exists( WP_PLUGIN_DIR . '/smartcheckout-pro/smartcheckout-pro.php' );
    }

    /**
     * Enqueues admin CSS styles.
     *
     * @param string $hook
     */
    public function enqueue_assets( $hook ) {
        if ( $hook !== 'woocommerce_page_smartcheckout' ) return;

        wp_register_style(
            'smartcheckout-admin',
            SMARTCHECKOUT_PLUGIN_URL . 'assets/css/admin.css',
            [],
            SMARTCHECKOUT_VERSION
        );
        wp_enqueue_style( 'smartcheckout-admin' );
    }
}

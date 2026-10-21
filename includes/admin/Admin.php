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
        add_action( 'admin_menu', [ $this, 'menu' ] );
        add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_assets' ] );
        add_action( 'admin_init', [ $this, 'handle_review_action' ] );
        add_action( 'admin_init', [ $this, 'handle_checkout_layout_action' ] );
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

        $checkout   = new \WC_Checkout();
        $all_fields = $checkout->checkout_fields;
        $fields     = array_filter( $all_fields, function ( $key ) {
            return in_array( $key, [ 'billing', 'order' ], true );
        }, ARRAY_FILTER_USE_KEY );

        $notice_html = '';

        if ( isset( $_GET['smartcheckout_checkout_notice'] ) ) {
            $notice_html = $this->get_checkout_layout_notice( sanitize_key( wp_unslash( $_GET['smartcheckout_checkout_notice'] ) ) );
        }

        if ( isset( $_POST['smartcheckout_reset_fields'] ) && check_admin_referer( 'smartcheckout_save' ) ) {
            delete_option( 'smartcheckout_field_config' );
            update_option( 'smartcheckout_has_saved_settings', 1 );
            update_option( 'smartcheckout_last_saved', current_time( 'timestamp' ) );
            $notice_html = '<div class="notice notice-success is-dismissible"><p><strong>SmartCheckout:</strong> All checkout field settings were reset to WooCommerce defaults.</p></div>';
        } elseif ( isset( $_POST['smartcheckout_fields'] ) && check_admin_referer( 'smartcheckout_save' ) ) {
            $submitted_raw = isset( $_POST['smartcheckout_fields'] )
                ? (array) wp_unslash( $_POST['smartcheckout_fields'] )
                : [];

            $cleaned = [];
            $reset_field = isset( $_POST['smartcheckout_reset_field'] ) ? sanitize_key( wp_unslash( $_POST['smartcheckout_reset_field'] ) ) : '';

            foreach ( $submitted_raw as $key => $field ) {
                $key = sanitize_key( $key );

                if ( $reset_field && $reset_field === $key ) {
                    continue;
                }

                $cleaned[ $key ] = [
                    'label'    => isset( $field['label'] ) ? sanitize_text_field( $field['label'] ) : '',
                    'required' => in_array( $key, $locked_fields, true ) ? 1 : ( isset( $field['required'] ) ? 1 : 0 ),
                    'visible'  => in_array( $key, $locked_fields, true ) ? 1 : ( isset( $field['visible'] ) ? 1 : 0 ),
                ];
            }

            update_option( 'smartcheckout_field_config', $cleaned );
            update_option( 'smartcheckout_has_saved_settings', 1 );
            update_option( 'smartcheckout_last_saved', current_time( 'timestamp' ) );

            if ( $reset_field ) {
                $notice_html = '<div class="notice notice-success is-dismissible"><p><strong>SmartCheckout:</strong> Field reset to its WooCommerce defaults.</p></div>';
            } else {
                $notice_html = sprintf(
                    '<div class="notice notice-success is-dismissible"><p><strong>SmartCheckout:</strong> Settings saved. %s</p></div>',
                    esc_html( $this->get_save_summary_message( $cleaned, $fields, $locked_fields ) )
                );
            }
        }

        $saved         = get_option( 'smartcheckout_field_config', [] );
        $stats         = $this->get_field_stats( $fields, $saved, $locked_fields );
        $checkout_type = $this->get_checkout_type();
        $last_saved    = $this->get_last_saved_label();
        ?>

        <div class="wrap smartcheckout-admin-wrap">
            <h1 class="smartcheckout-page-title">SmartCheckout</h1>
            <?php echo wp_kses_post( $notice_html ); ?>

            <section class="smartcheckout-hero" aria-labelledby="smartcheckout-hero-title">
                <div class="smartcheckout-hero-content">
                    <span class="smartcheckout-kicker">WooCommerce checkout field editor</span>
                    <h2 id="smartcheckout-hero-title">SmartCheckout Field Manager</h2>
                    <p>Customize checkout labels, visibility, and required fields from one focused dashboard while keeping important WooCommerce fields protected.</p>
                    <div class="smartcheckout-hero-actions">
                        <a class="button button-primary" href="#smartcheckout-fields">Manage Fields</a>
                        <a class="button" href="<?php echo esc_url( wc_get_checkout_url() ); ?>" target="_blank" rel="noopener noreferrer">Preview Checkout</a>
                        <?php if ( ! $this->is_pro_active() ) : ?>
                            <a class="button" href="#smartcheckout-pro-comparison">Check out Pro</a>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="smartcheckout-hero-meta" aria-label="Plugin summary">
                    <span class="smartcheckout-version">Version <?php echo esc_html( SMARTCHECKOUT_VERSION ); ?></span>
                    <span><?php echo esc_html( $checkout_type['label'] ); ?></span>
                </div>
            </section>

            <section class="smartcheckout-status-grid" aria-label="SmartCheckout status">
                <div class="smartcheckout-status-card">
                    <span class="smartcheckout-status-dot is-ok"></span>
                    <div>
                        <strong>WooCommerce active</strong>
                        <p>SmartCheckout is connected to WooCommerce checkout fields.</p>
                    </div>
                </div>
                <div class="smartcheckout-status-card">
                    <span class="smartcheckout-status-dot <?php echo esc_attr( $checkout_type['class'] ); ?>"></span>
                    <div>
                        <strong><?php echo esc_html( $checkout_type['label'] ); ?></strong>
                        <p><?php echo esc_html( $checkout_type['description'] ); ?></p>
                    </div>
                </div>
            </section>

            <section class="smartcheckout-stats" aria-label="Checkout field summary">
                <div class="smartcheckout-stat-card">
                    <span>Total fields</span>
                    <strong><?php echo esc_html( $stats['total'] ); ?></strong>
                </div>
                <div class="smartcheckout-stat-card">
                    <span>Editable fields</span>
                    <strong><?php echo esc_html( $stats['editable'] ); ?></strong>
                </div>
                <div class="smartcheckout-stat-card">
                    <span>Customized</span>
                    <strong><?php echo esc_html( $stats['modified'] ); ?></strong>
                </div>
                <div class="smartcheckout-stat-card">
                    <span>Protected fields</span>
                    <strong><?php echo esc_html( $stats['locked'] ); ?></strong>
                </div>
                <div class="smartcheckout-stat-card smartcheckout-last-saved">
                    <span>Last saved</span>
                    <strong><?php echo esc_html( $last_saved ); ?></strong>
                </div>
            </section>

            <?php $this->render_review_request(); ?>

            <form method="post" class="smartcheckout-fields-form" id="smartcheckout-fields">
                <?php wp_nonce_field( 'smartcheckout_save' ); ?>
                <section class="smartcheckout-fields-card">
                    <div class="smartcheckout-card-header">
                        <div>
                            <span class="smartcheckout-kicker">Checkout fields</span>
                            <h2>Manage field settings</h2>
                            <p>Leave a label empty to use the original WooCommerce label. Protected fields stay visible to prevent checkout errors.</p>
                        </div>
                        <div class="smartcheckout-card-actions">
                            <a class="button" href="<?php echo esc_url( wc_get_checkout_url() ); ?>" target="_blank" rel="noopener noreferrer">Preview Checkout</a>
                            <button type="submit" class="button" name="smartcheckout_reset_fields" value="1" onclick="return confirm('Reset all SmartCheckout field settings to WooCommerce defaults?');">Reset to Defaults</button>
                            <?php submit_button( 'Save Changes', 'primary smartcheckout-save-top', 'submit', false ); ?>
                        </div>
                    </div>

                    <div class="smartcheckout-preview-tip">Tip: add a product to the cart before previewing checkout so WooCommerce shows the full checkout form.</div>

                    <?php if ( ! $stats['modified'] ) : ?>
                        <div class="smartcheckout-no-changes">No checkout fields have been customized yet. Edit a label, hide an optional field, or change a required setting to get started.</div>
                    <?php endif; ?>

                    <div class="smartcheckout-field-tools" aria-label="Field search and filters">
                        <label class="smartcheckout-search" for="smartcheckout-field-search">
                            <span>Search fields</span>
                            <input type="search" id="smartcheckout-field-search" placeholder="Search by field key, label, or type..." autocomplete="off" />
                        </label>
                        <div class="smartcheckout-filter-group" aria-label="Field filters">
                            <button type="button" class="button smartcheckout-filter is-active" data-filter="all">All</button>
                            <button type="button" class="button smartcheckout-filter" data-filter="modified">Modified</button>
                            <button type="button" class="button smartcheckout-filter" data-filter="hidden">Hidden</button>
                            <button type="button" class="button smartcheckout-filter" data-filter="protected">Protected</button>
                        </div>
                        <p class="smartcheckout-filter-empty" hidden>No fields match the current search or filter.</p>
                    </div>

                    <?php foreach ( $fields as $section => $group ) : ?>
                        <div class="smartcheckout-section-block" data-smartcheckout-section>
                            <div class="smartcheckout-section-title">
                                <h3><?php echo esc_html( ucfirst( $section ) ); ?> fields</h3>
                                <span><?php echo esc_html( count( $group ) ); ?> fields</span>
                            </div>
                            <table class="widefat fixed smartcheckout-fields-table">
                                <thead>
                                    <tr>
                                        <th>Field</th>
                                        <th>Type</th>
                                        <th>Checkout Label</th>
                                        <th>Required</th>
                                        <th>Visible</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ( $group as $key => $field ) :
                                        $conf       = $saved[ $key ] ?? [];
                                        $state      = $this->get_field_state( $key, $field, $conf, $locked_fields );
                                        $row_class  = $state['locked'] ? 'is-locked' : '';
                                        $row_class .= $state['modified'] ? ' is-modified' : '';
                                    ?>
                                    <tr class="<?php echo esc_attr( trim( $row_class ) ); ?>" data-search="<?php echo esc_attr( strtolower( $key . ' ' . $state['display_name'] . ' ' . $state['label'] . ' ' . $state['default_label'] . ' ' . $state['type'] ) ); ?>" data-modified="<?php echo $state['modified'] ? '1' : '0'; ?>" data-hidden="<?php echo $state['visible_modified'] ? '1' : '0'; ?>" data-protected="<?php echo $state['locked'] ? '1' : '0'; ?>">
                                        <td>
                                            <span class="smartcheckout-field-name"><?php echo esc_html( $state['display_name'] ); ?></span>
                                            <strong><?php echo esc_html( $key ); ?></strong>
                                            <div class="smartcheckout-row-badges">
                                                <?php if ( $state['locked'] ) : ?>
                                                    <span class="smartcheckout-lock-badge">Protected</span>
                                                <?php endif; ?>
                                                <?php if ( $state['modified'] ) : ?>
                                                    <span class="smartcheckout-change-badge">Modified</span>
                                                <?php endif; ?>
                                                <?php if ( $state['label_modified'] ) : ?>
                                                    <span class="smartcheckout-small-badge">Custom label</span>
                                                <?php endif; ?>
                                                <?php if ( $state['visible_modified'] ) : ?>
                                                    <span class="smartcheckout-small-badge">Hidden</span>
                                                <?php endif; ?>
                                                <?php if ( $state['required_modified'] ) : ?>
                                                    <span class="smartcheckout-small-badge">Required changed</span>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td><span class="smartcheckout-type-badge"><?php echo esc_html( $state['type'] ); ?></span></td>
                                        <td>
                                            <input type="text" name="smartcheckout_fields[<?php echo esc_attr( $key ); ?>][label]" value="<?php echo esc_attr( $state['label'] ); ?>" placeholder="Leave empty to use default" />
                                            <span class="smartcheckout-default-label">Default: <?php echo esc_html( $state['default_label'] ); ?></span>
                                        </td>
                                        <td>
                                            <?php if ( $state['locked'] ) : ?>
                                                <span class="smartcheckout-muted">Locked</span>
                                                <span class="smartcheckout-help-text">Protected to prevent checkout errors.</span>
                                            <?php else : ?>
                                                <label class="smartcheckout-toggle">
                                                    <input type="checkbox" name="smartcheckout_fields[<?php echo esc_attr( $key ); ?>][required]" value="1" <?php checked( $state['required'] ); ?> />
                                                    <span></span>
                                                    <em><?php echo $state['required'] ? 'Required' : 'Optional'; ?></em>
                                                </label>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ( $state['modified'] ) : ?>
                                                <button type="submit" class="button-link smartcheckout-reset-field" name="smartcheckout_reset_field" value="<?php echo esc_attr( $key ); ?>" onclick="return confirm('Reset this field to its WooCommerce defaults?');">Reset field</button>
                                            <?php endif; ?>
                                            <?php if ( $state['locked'] ) : ?>
                                                <span class="smartcheckout-muted">Always visible</span>
                                                <span class="smartcheckout-help-text">WooCommerce needs this field for a stable checkout.</span>
                                            <?php else : ?>
                                                <label class="smartcheckout-toggle">
                                                    <input type="checkbox" name="smartcheckout_fields[<?php echo esc_attr( $key ); ?>][visible]" value="1" <?php checked( $state['visible'] ); ?> />
                                                    <span></span>
                                                    <em><?php echo $state['visible'] ? 'Visible' : 'Hidden'; ?></em>
                                                </label>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endforeach; ?>

                    <?php $this->render_checkout_block_notice( $checkout_type ); ?>

                    <div class="smartcheckout-form-footer">
                        <span class="smartcheckout-footer-note">Last saved: <?php echo esc_html( $last_saved ); ?></span>
                        <button type="submit" class="button" name="smartcheckout_reset_fields" value="1" onclick="return confirm('Reset all SmartCheckout field settings to WooCommerce defaults?');">Reset to Defaults</button>
                        <?php submit_button( 'Save Changes', 'primary', 'submit', false ); ?>
                    </div>
                </section>
            </form>

            <?php $this->render_pro_comparison(); ?>
        </div>
        <?php
    }

    /**
     * Calculates a concise save summary for admin feedback.
     *
     * @param array $config
     * @param array $fields
     * @param array $locked_fields
     * @return string
     */
    private function get_save_summary_message( $config, $fields, $locked_fields ) {
        $labels   = 0;
        $hidden   = 0;
        $required = 0;

        foreach ( $fields as $group ) {
            foreach ( $group as $key => $field ) {
                $state = $this->get_field_state( $key, $field, $config[ $key ] ?? [], $locked_fields );

                if ( $state['label_modified'] ) {
                    $labels++;
                }

                if ( $state['visible_modified'] ) {
                    $hidden++;
                }

                if ( $state['required_modified'] ) {
                    $required++;
                }
            }
        }

        return sprintf(
            '%d custom labels, %d hidden fields, and %d required-status changes are active.',
            $labels,
            $hidden,
            $required
        );
    }

    /**
     * Returns admin notice HTML for checkout layout actions.
     *
     * @param string $code Notice code.
     * @return string
     */
    private function get_checkout_layout_notice( $code ) {
        $messages = [
            'switched'       => [ 'success', 'Checkout page switched to the classic WooCommerce shortcode. The previous Checkout Block content was backed up.' ],
            'restored'       => [ 'success', 'Previous Checkout Block page content restored.' ],
            'missing_page'   => [ 'error', 'Checkout page could not be found in WooCommerce settings.' ],
            'missing_backup' => [ 'error', 'No Checkout Block backup was found to restore.' ],
            'switch_failed'  => [ 'error', 'SmartCheckout could not switch the checkout page. Please check page permissions and try again.' ],
            'restore_failed' => [ 'error', 'SmartCheckout could not restore the previous checkout page content.' ],
            'style_enabled'  => [ 'success', 'Modern classic checkout style enabled.' ],
            'style_disabled' => [ 'success', 'Modern classic checkout style disabled.' ],
        ];

        if ( ! isset( $messages[ $code ] ) ) {
            return '';
        }

        return sprintf(
            '<div class="notice notice-%1$s is-dismissible"><p><strong>SmartCheckout:</strong> %2$s</p></div>',
            esc_attr( $messages[ $code ][0] ),
            esc_html( $messages[ $code ][1] )
        );
    }

    /**
     * Renders a Checkout Block compatibility notice for the free plugin.
     *
     * @param array $checkout_type Current checkout type details.
     * @return void
     */
    private function render_checkout_block_notice( $checkout_type ) {
        $switch_url = wp_nonce_url(
            add_query_arg( 'smartcheckout_checkout_action', 'switch_to_classic' ),
            'smartcheckout_checkout_action'
        );

        $restore_url = wp_nonce_url(
            add_query_arg( 'smartcheckout_checkout_action', 'restore_checkout_block' ),
            'smartcheckout_checkout_action'
        );

        $enable_style_url = wp_nonce_url(
            add_query_arg( 'smartcheckout_checkout_action', 'enable_modern_style' ),
            'smartcheckout_checkout_action'
        );

        $disable_style_url = wp_nonce_url(
            add_query_arg( 'smartcheckout_checkout_action', 'disable_modern_style' ),
            'smartcheckout_checkout_action'
        );

        $modern_style_enabled = (bool) get_option( 'smartcheckout_modern_classic_style' );
        ?>
        <div class="smartcheckout-section-block smartcheckout-block-notice" id="smartcheckout-block-support">
            <div class="smartcheckout-section-title">
                <div>
                    <?php if ( ! empty( $checkout_type['is_block'] ) ) : ?>
                        <h3>Checkout Block compatibility</h3>
                        <p>Your checkout page uses the WooCommerce Checkout Block. Free SmartCheckout can detect this checkout type, but classic field edits may not apply to block-based checkout.</p>
                    <?php elseif ( ! empty( $checkout_type['has_backup'] ) ) : ?>
                        <h3>Classic checkout active</h3>
                        <p>Your checkout page is using the classic WooCommerce shortcode. A previous Checkout Block layout backup is available if you need to restore it.</p>
                    <?php else : ?>
                        <h3>Modern Classic Checkout Style</h3>
                        <p>Your checkout page is using the classic WooCommerce shortcode. You can apply a cleaner two-column checkout style without changing the theme background.</p>
                    <?php endif; ?>
                </div>
                <span><?php echo esc_html( ! empty( $checkout_type['is_block'] ) ? 'Block checkout' : 'Classic checkout' ); ?></span>
            </div>

            <?php if ( ! empty( $checkout_type['is_block'] ) ) : ?>
                <div class="smartcheckout-block-help">
                    <strong>Free option:</strong> switch this checkout page to the classic shortcode so the field editor above can apply reliably.
                </div>

                <div class="smartcheckout-block-warning">
                    SmartCheckout will save a backup of your current Checkout Block page content before switching. You can restore it from this screen later.
                </div>
            <?php endif; ?>

            <?php if ( empty( $checkout_type['is_block'] ) ) : ?>
                <div class="smartcheckout-modern-style-card">
                    <div>
                        <strong>Modern Classic Checkout Style</strong>
                        <p>Apply a bordered two-column layout with cleaner fields and order summary styling while keeping your theme background unchanged.</p>
                    </div>
                    <?php if ( $modern_style_enabled ) : ?>
                        <a class="button" href="<?php echo esc_url( $disable_style_url ); ?>">Disable Style</a>
                    <?php else : ?>
                        <a class="button button-primary" href="<?php echo esc_url( $enable_style_url ); ?>">Enable Style</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <div class="smartcheckout-block-actions">
                <?php if ( ! empty( $checkout_type['is_block'] ) ) : ?>
                    <a class="button button-primary" href="<?php echo esc_url( $switch_url ); ?>" onclick="return confirm('Switch the checkout page to the classic WooCommerce shortcode? SmartCheckout will save a backup of the current page content first.');">Switch to Classic Checkout</a>
                <?php endif; ?>
                <a class="button" href="<?php echo esc_url( wc_get_checkout_url() ); ?>" target="_blank" rel="noopener noreferrer">Preview Checkout</a>
                <?php if ( ! empty( $checkout_type['has_backup'] ) ) : ?>
                    <a class="button" href="<?php echo esc_url( $restore_url ); ?>" onclick="return confirm('Restore the previous Checkout Block page content?');">Restore Checkout Block</a>
                <?php endif; ?>
                <?php if ( ! $this->is_pro_active() ) : ?>
                    <a class="button" href="https://checkout.freemius.com/plugin/33400/plan/54827/" target="_blank" rel="noopener noreferrer">Upgrade for Block Fields</a>
                <?php endif; ?>
            </div>
        </div>
        <?php
    }
    /**
     * Calculates admin dashboard field stats.
     *
     * @param array $fields
     * @param array $saved
     * @param array $locked_fields
     * @return array
     */
    private function get_field_stats( $fields, $saved, $locked_fields ) {
        $stats = [
            'total'    => 0,
            'editable' => 0,
            'modified' => 0,
            'locked'   => 0,
        ];

        foreach ( $fields as $group ) {
            foreach ( $group as $key => $field ) {
                $stats['total']++;
                $state = $this->get_field_state( $key, $field, $saved[ $key ] ?? [], $locked_fields );

                if ( $state['locked'] ) {
                    $stats['locked']++;
                } else {
                    $stats['editable']++;
                }

                if ( $state['modified'] ) {
                    $stats['modified']++;
                }
            }
        }

        return $stats;
    }

    /**
     * Normalizes a field row into display and modified state values.
     *
     * @param string $key
     * @param array  $field
     * @param array  $conf
     * @param array  $locked_fields
     * @return array
     */
    private function get_field_state( $key, $field, $conf, $locked_fields ) {
        $locked           = in_array( $key, $locked_fields, true );
        $default_label    = isset( $field['label'] ) ? (string) $field['label'] : '';
        $label            = isset( $conf['label'] ) ? (string) $conf['label'] : $default_label;
        $default_required = ! empty( $field['required'] );
        $required         = $locked ? true : ( isset( $conf['required'] ) ? (bool) $conf['required'] : $default_required );
        $visible          = $locked ? true : ( isset( $conf['visible'] ) ? (bool) $conf['visible'] : true );
        $type             = ! empty( $field['type'] ) ? (string) $field['type'] : 'text';

        $label_modified    = trim( $label ) !== '' && $label !== $default_label;
        $required_modified = ! $locked && $required !== $default_required;
        $visible_modified  = ! $locked && ! $visible;

        return [
            'default_label'     => $default_label,
            'label'             => $label,
            'type'              => ucfirst( $type ),
            'display_name'      => $this->get_display_name( $key, $default_label ),
            'locked'            => $locked,
            'required'          => $required,
            'visible'           => $visible,
            'label_modified'    => $label_modified,
            'required_modified' => $required_modified,
            'visible_modified'  => $visible_modified,
            'modified'          => $label_modified || $required_modified || $visible_modified,
        ];
    }

    /**
     * Gets a readable field name for the admin table.
     *
     * @param string $key
     * @param string $default_label
     * @return string
     */
    private function get_display_name( $key, $default_label ) {
        if ( trim( $default_label ) !== '' ) {
            return $default_label;
        }

        $name = preg_replace( '/^(billing|shipping|order)_/', '', $key );
        $name = str_replace( '_', ' ', $name );

        return ucwords( $name );
    }

    /**
     * Gets a human-readable last saved timestamp.
     *
     * @return string
     */
    private function get_last_saved_label() {
        $timestamp = (int) get_option( 'smartcheckout_last_saved', 0 );

        if ( ! $timestamp ) {
            return 'Not yet';
        }

        return date_i18n( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), $timestamp );
    }

    /**
     * Detects the active checkout page type.
     *
     * @return array
     */
    private function get_checkout_type() {
        $checkout_page_id = function_exists( 'wc_get_page_id' ) ? wc_get_page_id( 'checkout' ) : 0;
        $checkout_post    = $checkout_page_id > 0 ? get_post( $checkout_page_id ) : null;
        $has_backup       = $checkout_page_id > 0 && get_post_meta( $checkout_page_id, '_smartcheckout_checkout_block_backup', true ) !== '';

        if ( $checkout_post && function_exists( 'has_block' ) && has_block( 'woocommerce/checkout', $checkout_post ) ) {
            return [
                'label'       => 'Checkout Blocks detected',
                'description' => 'Your checkout page uses the WooCommerce Checkout Block. Free SmartCheckout can detect this checkout type, but classic field edits may not apply to block-based checkout.',
                'class'       => 'is-ok',
                'is_block'    => true,
                'page_id'     => $checkout_page_id,
                'has_backup'  => $has_backup,
            ];
        }

        return [
            'label'       => 'Classic checkout ready',
            'description' => 'Your checkout page appears compatible with SmartCheckout field editing.',
            'class'       => 'is-ok',
            'is_block'    => false,
            'page_id'     => $checkout_page_id,
            'has_backup'  => $has_backup,
        ];
    }

    /**
     * Handles switching the checkout page between Checkout Block and classic shortcode.
     *
     * @return void
     */
    public function handle_checkout_layout_action() {
        if ( ! is_admin() || ! current_user_can( 'manage_options' ) ) {
            return;
        }

        if ( ! isset( $_GET['smartcheckout_checkout_action'], $_GET['_wpnonce'] ) ) {
            return;
        }

        if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'smartcheckout_checkout_action' ) ) {
            return;
        }

        $action           = sanitize_key( wp_unslash( $_GET['smartcheckout_checkout_action'] ) );
        $checkout_page_id = function_exists( 'wc_get_page_id' ) ? wc_get_page_id( 'checkout' ) : 0;
        $redirect_args    = [ 'page' => 'smartcheckout' ];

        if ( $checkout_page_id <= 0 ) {
            $redirect_args['smartcheckout_checkout_notice'] = 'missing_page';
            wp_safe_redirect( add_query_arg( $redirect_args, admin_url( 'admin.php' ) ) );
            exit;
        }

        $checkout_post = get_post( $checkout_page_id );

        if ( ! $checkout_post ) {
            $redirect_args['smartcheckout_checkout_notice'] = 'missing_page';
            wp_safe_redirect( add_query_arg( $redirect_args, admin_url( 'admin.php' ) ) );
            exit;
        }

        if ( $action === 'switch_to_classic' ) {
            update_post_meta( $checkout_page_id, '_smartcheckout_checkout_block_backup', $checkout_post->post_content );
            update_post_meta( $checkout_page_id, '_smartcheckout_checkout_block_backup_time', current_time( 'timestamp' ) );
            $result = wp_update_post(
                [
                    'ID'           => $checkout_page_id,
                    'post_content' => '[woocommerce_checkout]',
                ],
                true
            );

            $redirect_args['smartcheckout_checkout_notice'] = is_wp_error( $result ) ? 'switch_failed' : 'switched';
        } elseif ( $action === 'restore_checkout_block' ) {
            $backup = get_post_meta( $checkout_page_id, '_smartcheckout_checkout_block_backup', true );

            if ( $backup === '' ) {
                $redirect_args['smartcheckout_checkout_notice'] = 'missing_backup';
            } else {
                $result = wp_update_post(
                    [
                        'ID'           => $checkout_page_id,
                        'post_content' => $backup,
                    ],
                    true
                );

                if ( is_wp_error( $result ) ) {
                    $redirect_args['smartcheckout_checkout_notice'] = 'restore_failed';
                } else {
                    delete_post_meta( $checkout_page_id, '_smartcheckout_checkout_block_backup' );
                    delete_post_meta( $checkout_page_id, '_smartcheckout_checkout_block_backup_time' );
                    delete_option( 'smartcheckout_modern_classic_style' );
                    $redirect_args['smartcheckout_checkout_notice'] = 'restored';
                }
            }
        } elseif ( $action === 'enable_modern_style' ) {
            update_option( 'smartcheckout_modern_classic_style', 1 );
            $redirect_args['smartcheckout_checkout_notice'] = 'style_enabled';
        } elseif ( $action === 'disable_modern_style' ) {
            delete_option( 'smartcheckout_modern_classic_style' );
            $redirect_args['smartcheckout_checkout_notice'] = 'style_disabled';
        }

        wp_safe_redirect( add_query_arg( $redirect_args, admin_url( 'admin.php' ) ) );
        exit;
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
                <span class="smartcheckout-kicker">Your feedback helps</span>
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
     * Renders the Pro upgrade and comparison section after the free controls.
     *
     * @return void
     */
    private function render_pro_comparison() {
        if ( $this->is_pro_active() ) {
            return;
        }
        ?>
        <section id="smartcheckout-pro-comparison" class="smartcheckout-pro-panel" aria-labelledby="smartcheckout-pro-title">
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

        return is_plugin_active( 'smartcheckout-pro/smartcheckout-pro.php' );
    }

    /**
     * Enqueues admin CSS styles.
     *
     * @param string $hook
     */
    public function enqueue_assets( $hook ) {
        if ( $hook !== 'woocommerce_page_smartcheckout' ) {
            return;
        }

        wp_register_style(
            'smartcheckout-admin',
            SMARTCHECKOUT_PLUGIN_URL . 'assets/css/admin.css',
            [],
            SMARTCHECKOUT_VERSION
        );
        wp_enqueue_style( 'smartcheckout-admin' );

        wp_register_script(
            'smartcheckout-admin',
            SMARTCHECKOUT_PLUGIN_URL . 'assets/js/admin.js',
            [],
            SMARTCHECKOUT_VERSION,
            true
        );
        wp_enqueue_script( 'smartcheckout-admin' );
    }
}

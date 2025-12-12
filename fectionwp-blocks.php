<?php
/**
 * Plugin Name: FectionWP Blocks
 * Plugin URI: https://fectionlabs.com/fectionwp-blocks
 * Description: Bootstrap 5 Gutenberg blocks en page sections voor FectionWP Pro theme. Inclusief heroes, features, testimonials, pricing en meer.
 * Version: 1.0.0
 * Author: FectionLabs
 * Author URI: https://fectionlabs.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: fectionwp-blocks
 * Domain Path: /languages
 * Requires PHP: 7.4
 * Requires at least: 6.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

// Define plugin constants
define( 'FWP_BLOCKS_VERSION', '1.0.0' );
define( 'FWP_BLOCKS_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'FWP_BLOCKS_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'FWP_BLOCKS_PLUGIN_FILE', __FILE__ );

/**
 * Check if FectionWP Pro theme is active
 */
function fwp_blocks_check_theme() {
    $theme = wp_get_theme();
    $theme_name = $theme->get( 'Name' );
    $parent_theme = $theme->parent() ? $theme->parent()->get( 'Name' ) : '';
    
    if ( $theme_name !== 'FectionWP Pro' && $parent_theme !== 'FectionWP Pro' ) {
        add_action( 'admin_notices', 'fwp_blocks_theme_notice' );
        return false;
    }
    return true;
}

/**
 * Show admin notice if theme is not active
 */
function fwp_blocks_theme_notice() {
    ?>
    <div class="notice notice-warning">
        <p>
            <strong><?php esc_html_e( 'FectionWP Blocks', 'fectionwp-blocks' ); ?></strong>
            <?php esc_html_e( ' vereist het FectionWP Pro thema om optimaal te werken.', 'fectionwp-blocks' ); ?>
        </p>
    </div>
    <?php
}

// Load plugin components
require_once FWP_BLOCKS_PLUGIN_DIR . 'includes/gutenberg-blocks.php';
require_once FWP_BLOCKS_PLUGIN_DIR . 'includes/page-sections.php';

/**
 * Load plugin textdomain
 */
function fwp_blocks_load_textdomain() {
    load_plugin_textdomain(
        'fectionwp-blocks',
        false,
        dirname( plugin_basename( __FILE__ ) ) . '/languages'
    );
}
add_action( 'plugins_loaded', 'fwp_blocks_load_textdomain' );

/**
 * Activation hook
 */
function fwp_blocks_activate() {
    // Check WordPress version
    if ( version_compare( get_bloginfo( 'version' ), '6.0', '<' ) ) {
        deactivate_plugins( plugin_basename( __FILE__ ) );
        wp_die(
            esc_html__( 'Deze plugin vereist WordPress 6.0 of hoger.', 'fectionwp-blocks' ),
            esc_html__( 'Plugin Activatie Fout', 'fectionwp-blocks' )
        );
    }
    
    // Check PHP version
    if ( version_compare( PHP_VERSION, '7.4', '<' ) ) {
        deactivate_plugins( plugin_basename( __FILE__ ) );
        wp_die(
            esc_html__( 'Deze plugin vereist PHP 7.4 of hoger.', 'fectionwp-blocks' ),
            esc_html__( 'Plugin Activatie Fout', 'fectionwp-blocks' )
        );
    }
}
register_activation_hook( __FILE__, 'fwp_blocks_activate' );

/**
 * Check theme compatibility
 */
if ( ! fwp_blocks_check_theme() ) {
    // Still load blocks but show warning
}

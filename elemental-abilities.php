<?php
/**
 * Plugin Name: Elemental Abilities
 * Plugin URI: https://webpress.agency/elemental-mcp
 * Description: REST API control plane for Elemental MCP — agent/MCP abilities (customizer, presets, slots, compose front page).
 * Version: 1.0.2
 * Author: WebPress Agency
 * Author URI: https://webpress.agency
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: elemental-abilities
 * Requires at least: 6.6
 * Requires PHP: 7.4
 *
 * @package Elemental_Abilities
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ELEMENTAL_ABILITIES_VERSION', '1.0.2' );
define( 'ELEMENTAL_ABILITIES_FILE', __FILE__ );
define( 'ELEMENTAL_ABILITIES_PATH', plugin_dir_path( __FILE__ ) );

require_once ELEMENTAL_ABILITIES_PATH . 'includes/class-rest-api.php';
require_once ELEMENTAL_ABILITIES_PATH . 'includes/class-wp-abilities.php';
require_once ELEMENTAL_ABILITIES_PATH . 'includes/class-blocks.php';

/**
 * Whether the active theme exposes the Elemental manifest API.
 *
 * Detect by manifest API capability, not folder slug.
 *
 * @return bool
 */
function elemental_abilities_theme_ready() {
	return function_exists( 'elemental_get_theme_manifest' );
}

/**
 * Bootstrap plugin.
 */
function elemental_abilities_init() {
	Elemental_Abilities_REST_API::init();
	Elemental_Abilities_WP_Abilities::init();
}
add_action( 'plugins_loaded', 'elemental_abilities_init' );

/**
 * Admin notice when an Elemental theme is not active.
 */
function elemental_abilities_theme_notice() {
	if ( elemental_abilities_theme_ready() ) {
		return;
	}

	if ( ! current_user_can( 'activate_plugins' ) ) {
		return;
	}

	echo '<div class="notice notice-warning"><p>';
	echo esc_html__( 'Elemental Abilities requires an Elemental theme with elemental-theme.json (e.g. Elemental MCP) to be active.', 'elemental-abilities' );
	echo '</p></div>';
}
add_action( 'admin_notices', 'elemental_abilities_theme_notice' );

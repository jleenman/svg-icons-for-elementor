<?php
/**
 * Plugin Name: SVG Icons for Elementor
 * Description: The native SVG icon platform for Elementor, starting with Lucide.
 * Version: 0.1.5
 * Requires at least: 6.5
 * Requires PHP: 8.1
 * Author: Jonathan Leenman
 * Author URI: https://www.vassal.nl
 * Plugin URI: https://www.vassal.nl
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: svg-icons-for-elementor
 *
 * @package SvgIconsForElementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SVG_ICONS_FOR_ELEMENTOR_VERSION', '0.1.5' );
define( 'SVG_ICONS_FOR_ELEMENTOR_FILE', __FILE__ );
define( 'SVG_ICONS_FOR_ELEMENTOR_PATH', plugin_dir_path( __FILE__ ) );
define( 'SVG_ICONS_FOR_ELEMENTOR_URL', plugin_dir_url( __FILE__ ) );

spl_autoload_register(
	static function ( string $class_name ): void {
		$prefix = 'SvgIconsForElementor\\';

		if ( 0 !== strpos( $class_name, $prefix ) ) {
			return;
		}

		$relative = substr( $class_name, strlen( $prefix ) );
		$file     = SVG_ICONS_FOR_ELEMENTOR_PATH . 'includes/' . str_replace( '\\', '/', $relative ) . '.php';

		if ( is_readable( $file ) ) {
			require_once $file;
		}
	}
);

add_action(
	'plugins_loaded',
	static function (): void {
		SvgIconsForElementor\Plugin::instance()->boot();
	}
);

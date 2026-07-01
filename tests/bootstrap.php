<?php
/**
 * Minimal WordPress function stubs for CLI tests.
 *
 * @package SvgIconsForElementor
 */

if ( ! function_exists( 'esc_attr' ) ) {
	function esc_attr( $text ) {
		return htmlspecialchars( (string) $text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8' );
	}
}

if ( ! function_exists( 'esc_html' ) ) {
	function esc_html( $text ) {
		return htmlspecialchars( (string) $text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8' );
	}
}

if ( ! function_exists( 'sanitize_key' ) ) {
	function sanitize_key( $key ) {
		$key = strtolower( (string) $key );
		return preg_replace( '/[^a-z0-9_\-]/', '', $key );
	}
}

if ( ! defined( 'SVG_ICONS_FOR_ELEMENTOR_VERSION' ) ) {
	define( 'SVG_ICONS_FOR_ELEMENTOR_VERSION', '0.0.0-test' );
}

if ( ! defined( 'SVG_ICONS_FOR_ELEMENTOR_PATH' ) ) {
	define( 'SVG_ICONS_FOR_ELEMENTOR_PATH', dirname( __DIR__ ) . '/' );
}

if ( ! defined( 'SVG_ICONS_FOR_ELEMENTOR_URL' ) ) {
	define( 'SVG_ICONS_FOR_ELEMENTOR_URL', 'https://example.test/wp-content/plugins/svg-icons-for-elementor/' );
}

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', dirname( __DIR__ ) . '/' );
}

if ( ! function_exists( '__' ) ) {
	function __( $text, $domain = 'default' ) {
		unset( $domain );
		return $text;
	}
}

if ( ! function_exists( 'wp_json_encode' ) ) {
	function wp_json_encode( $value, $flags = 0, $depth = 512 ) {
		return json_encode( $value, $flags, $depth );
	}
}

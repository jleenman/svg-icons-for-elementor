<?php
/**
 * SVG icon renderer contract.
 *
 * @package SvgIconsForElementor
 */

namespace SvgIconsForElementor\Contracts;

if ( ! defined( 'ABSPATH' ) && ! defined( 'SVG_ICONS_FOR_ELEMENTOR_VERSION' ) ) {
	exit;
}

interface IconRendererInterface {
	/**
	 * @param array<string,mixed> $attributes Render attributes.
	 */
	public function render( string $key, array $attributes = array() ): string;

	public function has_icon( string $key ): bool;

	public function count(): int;

	/**
	 * @return array<string,mixed>
	 */
	public function get_last_diagnostics(): array;
}

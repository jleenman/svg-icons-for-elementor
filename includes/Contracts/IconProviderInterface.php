<?php
/**
 * SVG icon provider contract.
 *
 * @package SvgIconsForElementor
 */

namespace SvgIconsForElementor\Contracts;

if ( ! defined( 'ABSPATH' ) && ! defined( 'SVG_ICONS_FOR_ELEMENTOR_VERSION' ) ) {
	exit;
}

interface IconProviderInterface {
	public function get_key(): string;

	public function get_label(): string;

	public function get_version(): string;

	public function get_icon_count(): int;

	public function get_renderer(): IconRendererInterface;

	/**
	 * @return array<string,mixed>
	 */
	public function get_elementor_tab(): array;

	public function supports_style_controls(): bool;
}

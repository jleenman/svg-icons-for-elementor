<?php
/**
 * Heroicons outline provider.
 *
 * @package SvgIconsForElementor
 */

namespace SvgIconsForElementor\Providers\Heroicons;

if ( ! defined( 'ABSPATH' ) && ! defined( 'SVG_ICONS_FOR_ELEMENTOR_VERSION' ) ) {
	exit;
}

final class HeroiconsOutlineProvider extends HeroiconsProvider {
	protected function get_variant(): string {
		return 'outline';
	}
}

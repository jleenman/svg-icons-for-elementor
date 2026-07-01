<?php
/**
 * Lucide SVG renderer.
 *
 * @package SvgIconsForElementor
 */

namespace SvgIconsForElementor\Providers\Lucide;

use SvgIconsForElementor\Svg\SvgRenderer;

if ( ! defined( 'ABSPATH' ) && ! defined( 'SVG_ICONS_FOR_ELEMENTOR_VERSION' ) ) {
	exit;
}

final class LucideRenderer extends SvgRenderer {
	/**
	 * @param array{icons?:array<string,array{name:string,svg:string}>} $manifest Icon manifest.
	 */
	public function __construct( array $manifest ) {
		parent::__construct( $manifest, 'lucide', 'lucide-', 'svg-icons-lucide' );
	}

	/**
	 * @return array<int,string>
	 */
	protected function get_legacy_classes( string $key ): array {
		return array(
			'elementor-lucide-icon',
			'elementor-lucide-icon-' . $key,
		);
	}
}

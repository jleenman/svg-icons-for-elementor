<?php
/**
 * Tabler SVG renderer.
 *
 * @package SvgIconsForElementor
 */

namespace SvgIconsForElementor\Providers\Tabler;

use SvgIconsForElementor\Svg\SvgRenderer;

if ( ! defined( 'ABSPATH' ) && ! defined( 'SVG_ICONS_FOR_ELEMENTOR_VERSION' ) ) {
	exit;
}

final class TablerRenderer extends SvgRenderer {
	/**
	 * @param array{icons?:array<string,array{name:string,svg:string}>} $manifest Icon manifest.
	 */
	public function __construct( array $manifest ) {
		parent::__construct( $manifest, 'tabler', 'tabler-', 'svg-icons-tabler' );
	}
}

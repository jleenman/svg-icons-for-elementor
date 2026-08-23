<?php
/**
 * Heroicons SVG renderer.
 *
 * @package SvgIconsForElementor
 */

namespace SvgIconsForElementor\Providers\Heroicons;

use SvgIconsForElementor\Svg\SvgRenderer;

if ( ! defined( 'ABSPATH' ) && ! defined( 'SVG_ICONS_FOR_ELEMENTOR_VERSION' ) ) {
	exit;
}

final class HeroiconsRenderer extends SvgRenderer {
	/**
	 * @param array{icons?:array<string,array{name:string,svg:string}>} $manifest Icon manifest.
	 */
	public function __construct( array $manifest, string $variant ) {
		$variant = 'solid' === $variant ? 'solid' : 'outline';
		parent::__construct(
			$manifest,
			'heroicons-' . $variant,
			'heroicons-' . $variant . '-',
			'svg-icons-heroicons-' . $variant,
			null,
			$variant,
			'outline' === $variant ? 1.5 : 2.0
		);
	}
}

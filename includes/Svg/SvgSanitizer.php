<?php
/**
 * Sanitizes bundled SVG markup before rendering.
 *
 * @package SvgIconsForElementor
 */

namespace SvgIconsForElementor\Svg;

if ( ! defined( 'ABSPATH' ) && ! defined( 'SVG_ICONS_FOR_ELEMENTOR_VERSION' ) ) {
	exit;
}

final class SvgSanitizer {
	/**
	 * @var array<string,mixed>
	 */
	private array $last_diagnostics = array();

	public function sanitize_manifest_svg( string $svg, string $rendering_mode = 'outline' ): string {
		$before = $this->summarize_svg_attributes( $svg );

		if ( ! preg_match( '/^<svg\b[^>]*viewBox="0 0 (?:24 24|32 32|256 256)"[^>]*>.*<\/svg>$/s', $svg ) ) {
			$this->last_diagnostics = array(
				'sanitize_before' => $before,
				'sanitize_after'  => array(),
				'removed_attrs'   => array(),
				'reason'          => 'invalid_svg_shape',
			);
			return '';
		}

		$svg = preg_replace( '/<script\b[^>]*>.*?<\/script>/is', '', $svg ) ?? '';
		$svg = preg_replace( '/\sclass="[^"]*"/', '', $svg ) ?? $svg;
		$svg = preg_replace( '/\son[a-z]+\s*=\s*"[^"]*"/i', '', $svg ) ?? '';
		$svg = preg_replace( "/\son[a-z]+\s*=\s*'[^']*'/i", '', $svg ) ?? '';
		$svg = preg_replace( '/\s(?:href|xlink:href)\s*=\s*"[^"]*"/i', '', $svg ) ?? '';
		$svg = preg_replace( '/\s(?:href|xlink:href)\s*=\s*\'[^\']*\'/i', '', $svg ) ?? '';

		$svg = strip_tags( $svg, '<svg><path><circle><rect><line><polyline><polygon><ellipse>' );

		$required_current_color = 'solid' === $rendering_mode ? 'fill="currentColor"' : 'stroke="currentColor"';

		if ( ! str_contains( $svg, $required_current_color ) ) {
			$after                  = $this->summarize_svg_attributes( $svg );
			$this->last_diagnostics = array(
				'sanitize_before' => $before,
				'sanitize_after'  => $after,
				'removed_attrs'   => $this->diff_attribute_summary( $before, $after ),
				'reason'          => 'missing_current_color_after_sanitize',
			);
			return '';
		}

		$after                  = $this->summarize_svg_attributes( $svg );
		$this->last_diagnostics = array(
			'sanitize_before' => $before,
			'sanitize_after'  => $after,
			'removed_attrs'   => $this->diff_attribute_summary( $before, $after ),
		);

		return $svg;
	}

	/**
	 * @return array<string,mixed>
	 */
	public function get_last_diagnostics(): array {
		return $this->last_diagnostics;
	}

	/**
	 * @return array<string,bool>
	 */
	private function summarize_svg_attributes( string $svg ): array {
		return array(
			'fill_none'      => str_contains( $svg, 'fill="none"' ) || str_contains( $svg, 'fill: none' ),
			'current_color'  => str_contains( $svg, 'stroke="currentColor"' ) || str_contains( $svg, 'stroke: currentColor' ) || str_contains( $svg, 'fill="currentColor"' ) || str_contains( $svg, 'fill: currentColor' ),
			'linecap_round'  => str_contains( $svg, 'stroke-linecap="round"' ) || str_contains( $svg, 'stroke-linecap: round' ),
			'linejoin_round' => str_contains( $svg, 'stroke-linejoin="round"' ) || str_contains( $svg, 'stroke-linejoin: round' ),
		);
	}

	/**
	 * @param array<string,bool> $before Attribute summary before sanitizing.
	 * @param array<string,bool> $after Attribute summary after sanitizing.
	 * @return array<int,string>
	 */
	private function diff_attribute_summary( array $before, array $after ): array {
		$removed = array();

		foreach ( $before as $key => $value ) {
			if ( $value && empty( $after[ $key ] ) ) {
				$removed[] = $key;
			}
		}

		return $removed;
	}
}

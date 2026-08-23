<?php
/**
 * Generic local SVG renderer for bundled icon providers.
 *
 * @package SvgIconsForElementor
 */

namespace SvgIconsForElementor\Svg;

use SvgIconsForElementor\Contracts\IconRendererInterface;

if ( ! defined( 'ABSPATH' ) && ! defined( 'SVG_ICONS_FOR_ELEMENTOR_VERSION' ) ) {
	exit;
}

class SvgRenderer implements IconRendererInterface {
	/**
	 * @var array<string,array{name:string,svg:string}>
	 */
	private array $icons;

	private string $provider_key;

	private string $icon_prefix;

	private string $css_class_prefix;

	private string $rendering_mode;

	private float $default_stroke_width;

	private SvgSanitizer $sanitizer;

	/**
	 * @var array<string,mixed>
	 */
	private array $last_diagnostics = array();

	/**
	 * @param array{icons?:array<string,array{name:string,svg:string}>} $manifest Icon manifest.
	 */
	public function __construct( array $manifest, string $provider_key, string $icon_prefix, string $css_class_prefix, ?SvgSanitizer $sanitizer = null, string $rendering_mode = 'outline', float $default_stroke_width = 2.0 ) {
		$this->icons                = array();
		$this->provider_key         = sanitize_key( $provider_key );
		$this->icon_prefix          = sanitize_key( $icon_prefix );
		$this->css_class_prefix     = sanitize_key( $css_class_prefix );
		$this->sanitizer            = $sanitizer ?? new SvgSanitizer();
		$this->rendering_mode       = 'solid' === $rendering_mode ? 'solid' : 'outline';
		$this->default_stroke_width = max( 0.25, min( 4.0, $default_stroke_width ) );

		foreach ( $manifest['icons'] ?? array() as $key => $icon ) {
			if ( isset( $icon['svg'] ) && is_string( $icon['svg'] ) ) {
				$this->icons[ sanitize_key( (string) $key ) ] = array(
					'name' => sanitize_key( (string) ( $icon['name'] ?? $key ) ),
					'svg'  => $icon['svg'],
				);
			}
		}
	}

	/**
	 * @param array<string,mixed> $attributes Render attributes.
	 */
	public function render( string $key, array $attributes = array() ): string {
		$original_key = $key;
		$key          = $this->normalize_key( $key );

		if ( '' === $key || ! isset( $this->icons[ $key ] ) ) {
			$this->last_diagnostics = array(
				'original_key' => $original_key,
				'icon_key'     => $key,
				'provider'     => $this->provider_key,
				'result'       => 'skipped',
				'reason'       => 'unknown_icon',
			);
			return '';
		}

		$svg = $this->sanitizer->sanitize_manifest_svg( $this->icons[ $key ]['svg'], $this->rendering_mode );

		if ( '' === $svg ) {
			$this->last_diagnostics = array_merge(
				$this->sanitizer->get_last_diagnostics(),
				array(
					'original_key' => $original_key,
					'icon_key'     => $key,
					'provider'     => $this->provider_key,
					'result'       => 'skipped',
					'reason'       => 'invalid_manifest_svg',
				)
			);
			return '';
		}

		$aria_label = isset( $attributes['aria_label'] ) ? trim( (string) $attributes['aria_label'] ) : '';
		$classes    = array(
			'svg-icons-provider-' . $this->provider_key,
			$this->css_class_prefix . '-icon',
			$this->css_class_prefix . '-icon-' . $key,
		);

		foreach ( $this->get_legacy_classes( $key ) as $legacy_class ) {
			$classes[] = $legacy_class;
		}

		foreach ( $this->normalize_classes( $attributes['class'] ?? array() ) as $class ) {
			$classes[] = $class;
		}

		$extra  = ' class="' . esc_attr( implode( ' ', array_unique( $classes ) ) ) . '"';
		$extra .= ' focusable="false"';

		if ( '' !== $aria_label ) {
			$extra .= ' role="img" aria-label="' . esc_attr( $aria_label ) . '"';
		} else {
			$extra .= ' aria-hidden="true"';
		}

		$stroke_width          = isset( $attributes['stroke_width'] ) ? (float) $attributes['stroke_width'] : $this->default_stroke_width;
		$stroke_width          = max( 0.25, min( 4.0, $stroke_width ) );
		$stroke_width          = $this->format_stroke_width( $stroke_width );
		$absolute_stroke_width = ! empty( $attributes['absolute_stroke_width'] );

		$svg = preg_replace( '/\s(?:width|height)="[^"]*"/', '', $svg ) ?? $svg;
		if ( 'outline' === $this->rendering_mode ) {
			$svg = preg_replace( '/\sfill="[^"]*"/', ' fill="none"', $svg, 1 ) ?? $svg;
			$svg = preg_replace( '/\sstroke="[^"]*"/', ' stroke="currentColor"', $svg, 1 ) ?? $svg;
			$svg = preg_replace( '/\sstroke-width="[^"]*"/', ' stroke-width="' . esc_attr( $stroke_width ) . '"', $svg, 1 ) ?? $svg;
			$svg = preg_replace( '/\sstroke-linecap="[^"]*"/', ' stroke-linecap="round"', $svg, 1 ) ?? $svg;
			$svg = preg_replace( '/\sstroke-linejoin="[^"]*"/', ' stroke-linejoin="round"', $svg, 1 ) ?? $svg;
			$svg = $this->add_outline_safe_styles( $svg, $stroke_width );

			if ( $absolute_stroke_width ) {
				$svg = $this->add_absolute_stroke_width( $svg );
			}
		} else {
			$svg = preg_replace( '/\sfill="[^"]*"/', ' fill="currentColor"', $svg, 1 ) ?? $svg;
			$svg = $this->add_solid_safe_styles( $svg );
		}

		$output = preg_replace( '/^<svg\b/', '<svg' . $extra, $svg, 1 ) ?? '';

		$this->last_diagnostics = array_merge(
			$this->sanitizer->get_last_diagnostics(),
			array(
				'original_key'             => $original_key,
				'icon_key'                 => $key,
				'provider'                 => $this->provider_key,
				'result'                   => '' === $output ? 'skipped' : 'rendered',
				'stroke_width'             => $stroke_width,
				'absolute_stroke_width'    => $absolute_stroke_width,
				'output_has_fill_none'     => str_contains( $output, 'fill="none"' ) || str_contains( $output, 'fill: none' ),
				'output_has_current_color' => str_contains( $output, 'stroke="currentColor"' ) || str_contains( $output, 'stroke: currentColor' ) || str_contains( $output, 'fill="currentColor"' ) || str_contains( $output, 'fill: currentColor' ),
				'output_has_linecap'       => str_contains( $output, 'stroke-linecap="round"' ) || str_contains( $output, 'stroke-linecap: round' ),
				'output_has_linejoin'      => str_contains( $output, 'stroke-linejoin="round"' ) || str_contains( $output, 'stroke-linejoin: round' ),
			)
		);

		return $output;
	}

	public function has_icon( string $key ): bool {
		$key = $this->normalize_key( $key );

		return '' !== $key && isset( $this->icons[ $key ] );
	}

	public function count(): int {
		return count( $this->icons );
	}

	/**
	 * @return array<string,mixed>
	 */
	public function get_last_diagnostics(): array {
		return $this->last_diagnostics;
	}

	/**
	 * @return array<int,string>
	 */
	protected function get_legacy_classes( string $key ): array {
		unset( $key );

		return array();
	}

	private function normalize_key( string $key ): string {
		$parts = preg_split( '/\s+/', trim( $key ) );
		if ( false === $parts ) {
			$parts = array();
		}

		foreach ( array_reverse( $parts ) as $part ) {
			$part = sanitize_key( $part );

			if ( '' !== $this->icon_prefix && str_starts_with( $part, $this->icon_prefix ) ) {
				return substr( $part, strlen( $this->icon_prefix ) );
			}

			if ( isset( $this->icons[ $part ] ) ) {
				return $part;
			}
		}

		$key = sanitize_key( $key );

		if ( '' !== $this->icon_prefix && str_starts_with( $key, $this->icon_prefix ) ) {
			$key = substr( $key, strlen( $this->icon_prefix ) );
		}

		return $key;
	}

	/**
	 * @param mixed $classes Requested classes.
	 * @return array<int,string>
	 */
	private function normalize_classes( $classes ): array {
		if ( is_string( $classes ) ) {
			$classes = preg_split( '/\s+/', $classes );
			if ( false === $classes ) {
				$classes = array();
			}
		}

		if ( ! is_array( $classes ) ) {
			return array();
		}

		$normalized = array();

		foreach ( $classes as $class ) {
			$class = sanitize_key( (string) $class );

			if ( '' !== $class ) {
				$normalized[] = $class;
			}
		}

		return $normalized;
	}

	private function format_stroke_width( float $stroke_width ): string {
		return rtrim( rtrim( number_format( $stroke_width, 2, '.', '' ), '0' ), '.' );
	}

	private function add_outline_safe_styles( string $svg, string $stroke_width ): string {
		$custom_property = '--svg-icons-' . $this->provider_key . '-stroke-width';
		$stroke_fallback = 'lucide' === $this->provider_key
			? 'var(--lucide-stroke-width, ' . $stroke_width . ')'
			: $stroke_width;
		$svg_style       = 'fill: none; stroke: currentColor; stroke-width: var(' . $custom_property . ', ' . $stroke_fallback . '); stroke-linecap: round; stroke-linejoin: round;';
		$child_style     = 'fill: none; stroke: currentColor; stroke-width: inherit; stroke-linecap: round; stroke-linejoin: round;';

		$svg = preg_replace( '/^<svg\b(?![^>]*\sstyle=)/', '<svg style="' . esc_attr( $svg_style ) . '"', $svg, 1 ) ?? $svg;

		foreach ( array( 'path', 'circle', 'rect', 'line', 'polyline', 'polygon', 'ellipse' ) as $tag ) {
			$filled_child_style = 'fill: currentColor; stroke: currentColor; stroke-width: inherit; stroke-linecap: round; stroke-linejoin: round;';
			$svg                = preg_replace( '/<' . $tag . '\b(?![^>]*\sstyle=)(?=[^>]*\sfill="currentColor")/', '<' . $tag . ' style="' . esc_attr( $filled_child_style ) . '"', $svg ) ?? $svg;
			$svg                = preg_replace( '/<' . $tag . '\b(?![^>]*\sstyle=)(?![^>]*\sfill="currentColor")/', '<' . $tag . ' style="' . esc_attr( $child_style ) . '"', $svg ) ?? $svg;
		}

		return $svg;
	}

	private function add_absolute_stroke_width( string $svg ): string {
		$svg = preg_replace( '/^<svg\b(?![^>]*\svector-effect=)/', '<svg vector-effect="non-scaling-stroke"', $svg, 1 ) ?? $svg;

		foreach ( array( 'path', 'circle', 'rect', 'line', 'polyline', 'polygon', 'ellipse' ) as $tag ) {
			$svg = preg_replace( '/<' . $tag . '\b(?![^>]*\svector-effect=)/', '<' . $tag . ' vector-effect="non-scaling-stroke"', $svg ) ?? $svg;
		}

		return $svg;
	}

	private function add_solid_safe_styles( string $svg ): string {
		return preg_replace( '/^<svg\b(?![^>]*\sstyle=)/', '<svg style="fill: currentColor;"', $svg, 1 ) ?? $svg;
	}
}

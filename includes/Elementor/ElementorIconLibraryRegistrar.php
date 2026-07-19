<?php
/**
 * Elementor icon library integration.
 *
 * @package SvgIconsForElementor
 */

namespace SvgIconsForElementor\Elementor;

use SvgIconsForElementor\Contracts\IconProviderInterface;
use SvgIconsForElementor\Registry\ProviderRegistry;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class ElementorIconLibraryRegistrar {
	private ProviderRegistry $providers;

	public function __construct( ProviderRegistry $providers ) {
		$this->providers = $providers;
	}

	public function register_hooks(): void {
		add_filter( 'elementor/icons_manager/native', array( $this, 'register_native_icon_tabs' ) );
		add_filter( 'elementor/icons_manager/additional_tabs', array( $this, 'register_icon_tabs' ) );
		add_action( 'elementor/editor/after_enqueue_styles', array( $this, 'enqueue_editor_assets' ) );
		add_action( 'elementor/frontend/after_enqueue_styles', array( $this, 'enqueue_frontend_assets' ) );
		add_action( 'elementor/element/icon/section_style_icon/before_section_end', array( $this, 'register_icon_widget_style_controls' ) );
		add_filter( 'elementor/icons_manager/render_icon', array( $this, 'filter_render_icon' ), 10, 4 );
	}

	/**
	 * @param array<string,array<string,mixed>> $tabs Existing Elementor native icon tabs.
	 * @return array<string,array<string,mixed>>
	 */
	public function register_native_icon_tabs( array $tabs ): array {
		$tabs = $this->add_provider_tabs( $tabs );
		$this->debug_log( 'Registered SVG icon provider tabs through native filter', array( 'tab_keys' => array_keys( $tabs ) ) );

		return $tabs;
	}

	/**
	 * @param array<string,array<string,mixed>> $tabs Existing Elementor additional icon tabs.
	 * @return array<string,array<string,mixed>>
	 */
	public function register_icon_tabs( array $tabs ): array {
		$tabs = $this->add_provider_tabs( $tabs );
		$this->debug_log( 'Registered SVG icon provider tabs through additional_tabs filter', array( 'tab_keys' => array_keys( $tabs ) ) );

		return $tabs;
	}

	/**
	 * @param array<string,array<string,mixed>> $tabs Existing Elementor icon tabs.
	 * @return array<string,array<string,mixed>>
	 */
	private function add_provider_tabs( array $tabs ): array {
		foreach ( $this->providers->all() as $provider ) {
			try {
				$tab                          = $provider->get_elementor_tab();
				$tab['render_callback']       = array( $this, 'render_elementor_icon' );
				$tabs[ $provider->get_key() ] = $tab;
			} catch ( \Throwable $throwable ) {
				$this->debug_log(
					'SVG icon provider registration failed',
					array(
						'provider' => $provider->get_key(),
						'error'    => $throwable->getMessage(),
					)
				);
			}
		}

		return $tabs;
	}

	/**
	 * @param array{library?:string,value?:string} $icon Elementor selected icon value.
	 * @param array<string,string>                 $attributes Render attributes.
	 */
	public function render_elementor_icon( array $icon, array $attributes = array(), string $tag = 'i' ): string {
		unset( $tag );

		$library  = isset( $icon['library'] ) ? sanitize_key( (string) $icon['library'] ) : '';
		$provider = $this->providers->get( $library );
		$key      = isset( $icon['value'] ) ? (string) $icon['value'] : '';

		$this->debug_log(
			'SVG icon render callback invoked',
			array(
				'value'      => $key,
				'library'    => $library,
				'icon_key'   => $this->extract_debug_icon_key( $key, $provider ),
				'attributes' => $this->summarize_attributes( $attributes ),
				'context'    => 'editor_or_frontend_icons_manager_callback',
			)
		);

		if ( null === $provider ) {
			$this->debug_log(
				'SVG icon render callback skipped output',
				array(
					'value'   => $key,
					'library' => $library,
					'reason'  => 'unknown_provider',
				)
			);
			return '';
		}

		$output = $provider->get_renderer()->render( $key, $this->normalize_render_attributes( $attributes ) );
		$this->debug_render_result( 'SVG icon attributes after render callback', $provider, $icon, $key, $output );

		if ( '' === $output ) {
			$this->debug_log(
				'SVG icon render callback skipped output',
				array(
					'value'    => $key,
					'library'  => $library,
					'icon_key' => $this->extract_debug_icon_key( $key, $provider ),
					'reason'   => 'unknown_icon_or_invalid_manifest_svg',
				)
			);
		}

		return $output;
	}

	/**
	 * Fallback for Elementor versions exposing a render filter.
	 *
	 * @param mixed                $rendered Current rendered value.
	 * @param array<string,mixed>  $icon Elementor selected icon value.
	 * @param array<string,string> $attributes Render attributes.
	 * @param string               $tag HTML tag requested by Elementor.
	 * @return mixed
	 */
	public function filter_render_icon( $rendered, array $icon, array $attributes = array(), string $tag = 'i' ) {
		unset( $tag );

		$library  = isset( $icon['library'] ) ? sanitize_key( (string) $icon['library'] ) : '';
		$provider = $this->providers->get( $library );

		if ( null === $provider ) {
			$this->debug_log(
				'SVG icon render filter skipped unmanaged icon',
				array(
					'value'   => $icon['value'] ?? '',
					'library' => $library,
					'context' => 'render_filter',
				)
			);
			return $rendered;
		}

		$key = isset( $icon['value'] ) ? (string) $icon['value'] : '';

		$this->debug_log(
			'SVG icon render filter invoked',
			array(
				'value'      => $key,
				'library'    => $library,
				'icon_key'   => $this->extract_debug_icon_key( $key, $provider ),
				'attributes' => $this->summarize_attributes( $attributes ),
				'context'    => 'render_filter',
			)
		);

		$output = $provider->get_renderer()->render( $key, $this->normalize_render_attributes( $attributes ) );
		$this->debug_render_result( 'SVG icon attributes after render filter', $provider, $icon, $key, $output );

		if ( '' === $output ) {
			$this->debug_log(
				'SVG icon render filter skipped output',
				array(
					'value'    => $key,
					'library'  => $library,
					'icon_key' => $this->extract_debug_icon_key( $key, $provider ),
					'reason'   => 'unknown_icon_or_invalid_manifest_svg',
				)
			);
			return $rendered;
		}

		return $output;
	}

	public function enqueue_editor_assets(): void {
		$this->debug_log( 'SVG icon provider preview assets enqueued', array( 'context' => 'elementor_editor' ) );

		wp_enqueue_style(
			'svg-icons-for-elementor',
			SVG_ICONS_FOR_ELEMENTOR_URL . 'assets/css/svg-icons.css',
			array(),
			SVG_ICONS_FOR_ELEMENTOR_VERSION
		);
	}

	public function enqueue_frontend_assets(): void {
		$this->debug_log( 'SVG icon provider frontend assets enqueued', array( 'context' => 'elementor_frontend' ) );

		wp_enqueue_style(
			'svg-icons-for-elementor',
			SVG_ICONS_FOR_ELEMENTOR_URL . 'assets/css/svg-icons.css',
			array(),
			SVG_ICONS_FOR_ELEMENTOR_VERSION
		);
	}

	/**
	 * Adds provider-aware style controls to Elementor's standard Icon widget.
	 *
	 * @param mixed $element Elementor widget instance.
	 */
	public function register_icon_widget_style_controls( $element ): void {
		if ( ! is_object( $element ) || ! method_exists( $element, 'add_control' ) || ! class_exists( '\Elementor\Controls_Manager' ) ) {
			$this->debug_log( 'SVG icon provider style controls skipped', array( 'reason' => 'elementor_control_api_unavailable' ) );
			return;
		}

		$this->debug_log(
			'SVG icon provider style controls registered',
			array(
				'widget'  => 'icon',
				'section' => 'section_style_icon',
			)
		);

		if ( $this->providers->supports_style_controls( 'lucide' ) ) {
			$this->register_outline_style_controls( $element, 'lucide', 'svg_icons_lucide', 2.0, true );
		}

		if ( $this->providers->supports_style_controls( 'heroicons-outline' ) ) {
			$this->register_outline_style_controls( $element, 'heroicons-outline', 'svg_icons_heroicons_outline', 1.5 );
		}

		if ( $this->providers->supports_style_controls( 'tabler' ) ) {
			$this->register_outline_style_controls( $element, 'tabler', 'svg_icons_tabler', 2.0 );
		}
	}

	/**
	 * Registers style controls for a bundled outline SVG provider.
	 *
	 * @param object $element               Elementor widget instance.
	 * @param string $provider_key          Provider library key.
	 * @param string $control_prefix        Unique Elementor control prefix.
	 * @param float  $default_stroke_width  Provider's upstream default stroke width.
	 * @param bool   $use_lucide_legacy_var Whether to retain Lucide's legacy CSS property.
	 */
	private function register_outline_style_controls( object $element, string $provider_key, string $control_prefix, float $default_stroke_width, bool $use_lucide_legacy_var = false ): void {
		$provider_selector = '{{WRAPPER}} .svg-icons-provider-' . $provider_key;
		$stroke_property   = '--svg-icons-' . $provider_key . '-stroke-width: {{SIZE}}{{UNIT}};';

		if ( $use_lucide_legacy_var ) {
			$stroke_property .= ' --lucide-stroke-width: {{SIZE}}{{UNIT}};';
		}

		$this->add_control_once(
			$element,
			$control_prefix . '_stroke_width',
			array(
				'label'      => __( 'Stroke width', 'svg-icons-for-elementor' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'default'    => array(
					'unit' => 'px',
					'size' => $default_stroke_width,
				),
				'range'      => array(
					'px' => array(
						'min'  => 0.25,
						'max'  => 4,
						'step' => 0.25,
					),
				),
				'condition'  => array(
					'selected_icon[library]' => $provider_key,
				),
				'selectors'  => array(
					$provider_selector => $stroke_property,
				),
				'separator'  => 'before',
			)
		);

		$this->add_control_once(
			$element,
			$control_prefix . '_absolute_stroke_width',
			array(
				'label'        => __( 'Absolute stroke width', 'svg-icons-for-elementor' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_off'    => __( 'Uit', 'svg-icons-for-elementor' ),
				'label_on'     => __( 'Aan', 'svg-icons-for-elementor' ),
				'return_value' => 'yes',
				'default'      => '',
				'condition'    => array(
					'selected_icon[library]' => $provider_key,
				),
				'selectors'    => array(
					$provider_selector . ', ' . $provider_selector . ' *' => 'vector-effect: non-scaling-stroke;',
				),
			)
		);
	}

	/**
	 * Adds an Elementor control once, even when a third-party plugin invokes the hook repeatedly.
	 *
	 * @param object              $element    Elementor widget instance.
	 * @param string              $control_id Elementor control identifier.
	 * @param array<string,mixed> $arguments  Elementor control arguments.
	 */
	private function add_control_once( object $element, string $control_id, array $arguments ): void {
		if ( method_exists( $element, 'get_controls' ) ) {
			$controls = $element->get_controls();

			if ( is_array( $controls ) && array_key_exists( $control_id, $controls ) ) {
				return;
			}
		}

		$element->add_control( $control_id, $arguments );
	}

	/**
	 * @param array<string,string> $attributes Elementor attributes.
	 * @return array<string,mixed>
	 */
	private function normalize_render_attributes( array $attributes ): array {
		$normalized = array();

		if ( isset( $attributes['aria-label'] ) ) {
			$normalized['aria_label'] = (string) $attributes['aria-label'];
		}

		if ( isset( $attributes['stroke-width'] ) ) {
			$normalized['stroke_width'] = (float) $attributes['stroke-width'];
		}

		if ( isset( $attributes['vector-effect'] ) && 'non-scaling-stroke' === $attributes['vector-effect'] ) {
			$normalized['absolute_stroke_width'] = true;
		}

		if ( isset( $attributes['class'] ) ) {
			$normalized['class'] = $attributes['class'];
		}

		return $normalized;
	}

	/**
	 * @param array<string,string|array<int,string>> $attributes Elementor attributes.
	 * @return array<string,mixed>
	 */
	private function summarize_attributes( array $attributes ): array {
		$summary = array();

		foreach ( array( 'class', 'aria-label', 'stroke-width' ) as $key ) {
			if ( isset( $attributes[ $key ] ) ) {
				$summary[ $key ] = $attributes[ $key ];
			}
		}

		return $summary;
	}

	/**
	 * @param array<string,mixed> $icon Elementor selected icon value.
	 */
	private function debug_render_result( string $message, IconProviderInterface $provider, array $icon, string $key, string $output ): void {
		$this->debug_log(
			$message,
			array(
				'value'                => $icon['value'] ?? '',
				'library'              => $icon['library'] ?? '',
				'provider'             => $provider->get_key(),
				'icon_key'             => $this->extract_debug_icon_key( $key, $provider ),
				'render_context'       => $this->get_render_context(),
				'has_output'           => '' !== $output,
				'fill_none'            => str_contains( $output, 'fill="none"' ) || str_contains( $output, 'fill: none' ),
				'stroke_current_color' => str_contains( $output, 'stroke="currentColor"' ) || str_contains( $output, 'stroke: currentColor' ),
				'linecap_round'        => str_contains( $output, 'stroke-linecap="round"' ) || str_contains( $output, 'stroke-linecap: round' ),
				'linejoin_round'       => str_contains( $output, 'stroke-linejoin="round"' ) || str_contains( $output, 'stroke-linejoin: round' ),
				'diagnostics'          => $provider->get_renderer()->get_last_diagnostics(),
			)
		);
	}

	private function get_render_context(): string {
		if ( function_exists( 'wp_doing_ajax' ) && wp_doing_ajax() ) {
			return 'editor_preview_ajax';
		}

		if ( function_exists( 'is_admin' ) && is_admin() ) {
			return 'editor_or_admin_initial_render';
		}

		return 'frontend_initial_render';
	}

	private function extract_debug_icon_key( string $value, ?IconProviderInterface $provider ): string {
		$prefix = null === $provider ? '' : sanitize_key( $provider->get_key() ) . '-';
		$parts  = preg_split( '/\s+/', trim( $value ) );
		if ( false === $parts ) {
			$parts = array();
		}

		foreach ( array_reverse( $parts ) as $part ) {
			$part = sanitize_key( $part );

			if ( '' !== $prefix && str_starts_with( $part, $prefix ) ) {
				return substr( $part, strlen( $prefix ) );
			}
		}

		$value = sanitize_key( $value );

		return '' !== $prefix && str_starts_with( $value, $prefix ) ? substr( $value, strlen( $prefix ) ) : $value;
	}

	/**
	 * @param array<string,mixed> $context Debug context.
	 */
	private function debug_log( string $message, array $context = array() ): void {
		if ( ! defined( 'WP_DEBUG' ) || ! WP_DEBUG ) {
			return;
		}

		$encoded_context = '';

		if ( $context ) {
			$encoded_context = ' ' . wp_json_encode( $context );
		}

		error_log( '[SVG Icons for Elementor] ' . $message . $encoded_context );
	}
}

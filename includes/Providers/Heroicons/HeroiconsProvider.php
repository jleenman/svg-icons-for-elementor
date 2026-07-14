<?php
/**
 * Shared Heroicons provider behavior.
 *
 * @package SvgIconsForElementor
 */

namespace SvgIconsForElementor\Providers\Heroicons;

use SvgIconsForElementor\Contracts\IconProviderInterface;
use SvgIconsForElementor\Contracts\IconRendererInterface;

if ( ! defined( 'ABSPATH' ) && ! defined( 'SVG_ICONS_FOR_ELEMENTOR_VERSION' ) ) {
	exit;
}

abstract class HeroiconsProvider implements IconProviderInterface {
	private ?array $manifest = null;

	private ?HeroiconsRenderer $renderer = null;

	abstract protected function get_variant(): string;

	public function get_key(): string {
		return 'heroicons-' . $this->get_variant();
	}

	public function get_label(): string {
		return sprintf(
			/* translators: %s is the Heroicons variant. */
			__( 'Heroicons %s', 'svg-icons-for-elementor' ),
			ucfirst( $this->get_variant() )
		);
	}

	public function get_version(): string {
		$manifest = $this->get_manifest();

		return isset( $manifest['version'] ) ? (string) $manifest['version'] : 'unknown';
	}

	public function get_icon_count(): int {
		return $this->get_renderer()->count();
	}

	public function get_renderer(): IconRendererInterface {
		if ( null === $this->renderer ) {
			$this->renderer = new HeroiconsRenderer( $this->get_manifest(), $this->get_variant() );
		}

		return $this->renderer;
	}

	/**
	 * @return array<string,mixed>
	 */
	public function get_elementor_tab(): array {
		$variant = $this->get_variant();
		$key     = $this->get_key();

		return array(
			'name'          => $key,
			'label'         => $this->get_label(),
			'url'           => SVG_ICONS_FOR_ELEMENTOR_URL . 'build/' . $key . '-icons.css',
			'prefix'        => $key . '-',
			'displayPrefix' => $key,
			'labelIcon'     => $key . ' heroicons-' . $variant . '-sparkles',
			'ver'           => $this->get_version(),
			'fetchJson'     => SVG_ICONS_FOR_ELEMENTOR_URL . 'build/' . $key . '-icons.json',
			'native'        => true,
		);
	}

	public function supports_style_controls(): bool {
		return 'outline' === $this->get_variant();
	}

	/**
	 * @return array<string,mixed>
	 */
	private function get_manifest(): array {
		if ( null !== $this->manifest ) {
			return $this->manifest;
		}

		$file = SVG_ICONS_FOR_ELEMENTOR_PATH . 'build/' . $this->get_key() . '-icons.php';

		if ( is_readable( $file ) ) {
			$manifest = require $file;
			if ( is_array( $manifest ) ) {
				$this->manifest = $manifest;
				return $this->manifest;
			}
		}

		$this->manifest = array(
			'version' => 'unknown',
			'icons'   => array(),
		);

		return $this->manifest;
	}
}

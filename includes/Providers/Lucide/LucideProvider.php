<?php
/**
 * Lucide icon provider.
 *
 * @package SvgIconsForElementor
 */

namespace SvgIconsForElementor\Providers\Lucide;

use SvgIconsForElementor\Contracts\IconProviderInterface;
use SvgIconsForElementor\Contracts\IconRendererInterface;

if ( ! defined( 'ABSPATH' ) && ! defined( 'SVG_ICONS_FOR_ELEMENTOR_VERSION' ) ) {
	exit;
}

final class LucideProvider implements IconProviderInterface {
	private ?array $manifest = null;

	private ?LucideRenderer $renderer = null;

	public function get_key(): string {
		return 'lucide';
	}

	public function get_label(): string {
		return 'Lucide';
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
			$this->renderer = new LucideRenderer( $this->get_manifest() );
		}

		return $this->renderer;
	}

	/**
	 * @return array<string,mixed>
	 */
	public function get_elementor_tab(): array {
		return array(
			'name'          => 'lucide',
			'label'         => __( 'Lucide', 'svg-icons-for-elementor' ),
			'url'           => SVG_ICONS_FOR_ELEMENTOR_URL . 'build/lucide-icons.css',
			'prefix'        => 'lucide-',
			'displayPrefix' => 'lucide',
			'labelIcon'     => 'lucide lucide-sparkles',
			'ver'           => $this->get_version(),
			'fetchJson'     => SVG_ICONS_FOR_ELEMENTOR_URL . 'build/lucide-icons.json',
			'native'        => true,
		);
	}

	public function supports_style_controls(): bool {
		return true;
	}

	/**
	 * @return array<string,mixed>
	 */
	private function get_manifest(): array {
		if ( null !== $this->manifest ) {
			return $this->manifest;
		}

		$file = SVG_ICONS_FOR_ELEMENTOR_PATH . 'build/lucide-icons.php';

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

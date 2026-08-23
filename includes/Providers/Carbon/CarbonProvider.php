<?php
/**
 * Carbon icon provider.
 *
 * @package SvgIconsForElementor
 */

namespace SvgIconsForElementor\Providers\Carbon;

use SvgIconsForElementor\Contracts\IconProviderInterface;
use SvgIconsForElementor\Contracts\IconRendererInterface;

if ( ! defined( 'ABSPATH' ) && ! defined( 'SVG_ICONS_FOR_ELEMENTOR_VERSION' ) ) {
	exit;
}

final class CarbonProvider implements IconProviderInterface {
	private ?array $manifest = null;

	private ?CarbonRenderer $renderer = null;

	public function get_key(): string {
		return 'carbon';
	}

	public function get_label(): string {
		return 'Carbon';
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
			$this->renderer = new CarbonRenderer( $this->get_manifest() );
		}

		return $this->renderer;
	}

	/**
	 * @return array<string,mixed>
	 */
	public function get_elementor_tab(): array {
		return array(
			'name'          => 'carbon',
			'label'         => __( 'Carbon', 'svg-icons-for-elementor' ),
			'url'           => SVG_ICONS_FOR_ELEMENTOR_URL . 'build/carbon-icons.css',
			'prefix'        => 'carbon-',
			'displayPrefix' => 'carbon',
			'labelIcon'     => 'carbon carbon-star',
			'ver'           => $this->get_version(),
			'fetchJson'     => SVG_ICONS_FOR_ELEMENTOR_URL . 'build/carbon-icons.json',
			'native'        => true,
		);
	}

	public function supports_style_controls(): bool {
		return false;
	}

	/**
	 * @return array<string,mixed>
	 */
	private function get_manifest(): array {
		if ( null !== $this->manifest ) {
			return $this->manifest;
		}

		$file = SVG_ICONS_FOR_ELEMENTOR_PATH . 'build/carbon-icons.php';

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

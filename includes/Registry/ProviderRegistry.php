<?php
/**
 * Provider registry.
 *
 * @package SvgIconsForElementor
 */

namespace SvgIconsForElementor\Registry;

use SvgIconsForElementor\Contracts\IconProviderInterface;

if ( ! defined( 'ABSPATH' ) && ! defined( 'SVG_ICONS_FOR_ELEMENTOR_VERSION' ) ) {
	exit;
}

final class ProviderRegistry {
	/**
	 * @var array<string,IconProviderInterface>
	 */
	private array $providers = array();

	public function register( IconProviderInterface $provider ): void {
		$key = sanitize_key( $provider->get_key() );

		if ( '' !== $key ) {
			$this->providers[ $key ] = $provider;
		}
	}

	public function get( string $key ): ?IconProviderInterface {
		$key = sanitize_key( $key );

		return $this->providers[ $key ] ?? null;
	}

	/**
	 * @return array<string,IconProviderInterface>
	 */
	public function all(): array {
		return $this->providers;
	}

	public function supports_style_controls( string $key ): bool {
		$provider = $this->get( $key );

		return null !== $provider && $provider->supports_style_controls();
	}
}

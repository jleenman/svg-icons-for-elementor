<?php
/**
 * Main plugin coordinator.
 *
 * @package SvgIconsForElementor
 */

namespace SvgIconsForElementor;

use SvgIconsForElementor\Admin\Admin_Page;
use SvgIconsForElementor\Elementor\ElementorIconLibraryRegistrar;
use SvgIconsForElementor\Providers\Carbon\CarbonProvider;
use SvgIconsForElementor\Providers\Heroicons\HeroiconsOutlineProvider;
use SvgIconsForElementor\Providers\Heroicons\HeroiconsSolidProvider;
use SvgIconsForElementor\Providers\Lucide\LucideProvider;
use SvgIconsForElementor\Providers\Phosphor\PhosphorProvider;
use SvgIconsForElementor\Providers\Tabler\TablerProvider;
use SvgIconsForElementor\Registry\ProviderRegistry;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Plugin {
	private static ?Plugin $instance = null;

	private ProviderRegistry $providers;

	private ElementorIconLibraryRegistrar $icons;

	private Admin_Page $admin_page;

	public static function instance(): Plugin {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	public function boot(): void {
		$this->providers = new ProviderRegistry();
		$this->providers->register( new LucideProvider() );
		$this->providers->register( new HeroiconsOutlineProvider() );
		$this->providers->register( new HeroiconsSolidProvider() );
		$this->providers->register( new TablerProvider() );
		$this->providers->register( new PhosphorProvider() );
		$this->providers->register( new CarbonProvider() );

		$this->icons      = new ElementorIconLibraryRegistrar( $this->providers );
		$this->admin_page = new Admin_Page( $this->providers );

		add_action( 'admin_notices', array( $this, 'maybe_show_elementor_notice' ) );
		add_action( 'admin_menu', array( $this->admin_page, 'register' ) );

		if ( $this->is_elementor_active() ) {
			$this->icons->register_hooks();
		}
	}

	public function is_elementor_active(): bool {
		return did_action( 'elementor/loaded' ) || defined( 'ELEMENTOR_VERSION' );
	}

	public function maybe_show_elementor_notice(): void {
		if ( $this->is_elementor_active() || ! current_user_can( 'activate_plugins' ) ) {
			return;
		}

		printf(
			'<div class="notice notice-warning"><p>%s</p></div>',
			esc_html__( 'SVG Icons for Elementor is active, but Elementor is not active. Activate Elementor to use SVG icon providers in the Icon Picker.', 'svg-icons-for-elementor' )
		);
	}
}

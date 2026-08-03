<?php
/**
 * Admin settings/status page.
 *
 * @package SvgIconsForElementor
 */

namespace SvgIconsForElementor\Admin;

use SvgIconsForElementor\Registry\ProviderRegistry;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Admin_Page {
	private ProviderRegistry $providers;

	public function __construct( ProviderRegistry $providers ) {
		$this->providers = $providers;
	}

	public function register(): void {
		add_options_page(
			__( 'SVG Icons for Elementor', 'svg-icons-for-elementor' ),
			__( 'SVG Icons', 'svg-icons-for-elementor' ),
			'manage_options',
			'svg-icons-for-elementor',
			array( $this, 'render' )
		);
	}

	public function render(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to access this page.', 'svg-icons-for-elementor' ) );
		}

		$elementor_active  = did_action( 'elementor/loaded' ) || defined( 'ELEMENTOR_VERSION' );
		$lucide            = $this->providers->get( 'lucide' );
		$heroicons_outline = $this->providers->get( 'heroicons-outline' );
		$heroicons_solid   = $this->providers->get( 'heroicons-solid' );
		$tabler            = $this->providers->get( 'tabler' );
		$phosphor          = $this->providers->get( 'phosphor' );
		?>
		<div class="wrap">
			<h1><?php echo esc_html__( 'SVG Icons for Elementor', 'svg-icons-for-elementor' ); ?></h1>
			<p><?php echo esc_html__( 'The native SVG icon toolkit for Elementor. Lucide, Heroicons, Tabler, and Phosphor are bundled locally.', 'svg-icons-for-elementor' ); ?></p>

			<table class="widefat striped" style="max-width: 760px;">
				<tbody>
					<tr>
						<th scope="row"><?php echo esc_html__( 'Plugin status', 'svg-icons-for-elementor' ); ?></th>
						<td><?php echo esc_html__( 'Active', 'svg-icons-for-elementor' ); ?></td>
					</tr>
					<tr>
						<th scope="row"><?php echo esc_html__( 'Providers', 'svg-icons-for-elementor' ); ?></th>
						<td><?php echo esc_html( (string) count( $this->providers->all() ) ); ?></td>
					</tr>
					<tr>
						<th scope="row"><?php echo esc_html__( 'Lucide icons', 'svg-icons-for-elementor' ); ?></th>
						<td><?php echo esc_html( null === $lucide ? '0' : (string) $lucide->get_icon_count() ); ?></td>
					</tr>
					<tr>
						<th scope="row"><?php echo esc_html__( 'Lucide version', 'svg-icons-for-elementor' ); ?></th>
						<td><?php echo esc_html( null === $lucide ? 'unknown' : $lucide->get_version() ); ?></td>
					</tr>
					<tr>
						<th scope="row"><?php echo esc_html__( 'Heroicons Outline icons', 'svg-icons-for-elementor' ); ?></th>
						<td><?php echo esc_html( null === $heroicons_outline ? '0' : (string) $heroicons_outline->get_icon_count() ); ?></td>
					</tr>
					<tr>
						<th scope="row"><?php echo esc_html__( 'Heroicons Solid icons', 'svg-icons-for-elementor' ); ?></th>
						<td><?php echo esc_html( null === $heroicons_solid ? '0' : (string) $heroicons_solid->get_icon_count() ); ?></td>
					</tr>
					<tr>
						<th scope="row"><?php echo esc_html__( 'Heroicons version', 'svg-icons-for-elementor' ); ?></th>
						<td><?php echo esc_html( null === $heroicons_outline ? 'unknown' : $heroicons_outline->get_version() ); ?></td>
					</tr>
					<tr>
						<th scope="row"><?php echo esc_html__( 'Tabler icons', 'svg-icons-for-elementor' ); ?></th>
						<td><?php echo esc_html( null === $tabler ? '0' : (string) $tabler->get_icon_count() ); ?></td>
					</tr>
					<tr>
						<th scope="row"><?php echo esc_html__( 'Tabler version', 'svg-icons-for-elementor' ); ?></th>
						<td><?php echo esc_html( null === $tabler ? 'unknown' : $tabler->get_version() ); ?></td>
					</tr>
					<tr>
						<th scope="row"><?php echo esc_html__( 'Phosphor icons', 'svg-icons-for-elementor' ); ?></th>
						<td><?php echo esc_html( null === $phosphor ? '0' : (string) $phosphor->get_icon_count() ); ?></td>
					</tr>
					<tr>
						<th scope="row"><?php echo esc_html__( 'Phosphor version', 'svg-icons-for-elementor' ); ?></th>
						<td><?php echo esc_html( null === $phosphor ? 'unknown' : $phosphor->get_version() ); ?></td>
					</tr>
					<tr>
						<th scope="row"><?php echo esc_html__( 'Elementor status', 'svg-icons-for-elementor' ); ?></th>
						<td>
							<?php
							echo esc_html(
								$elementor_active
									? sprintf(
										/* translators: %s is the Elementor version. */
										__( 'Active%s', 'svg-icons-for-elementor' ),
										defined( 'ELEMENTOR_VERSION' ) ? ' (' . ELEMENTOR_VERSION . ')' : ''
									)
									: __( 'Not active', 'svg-icons-for-elementor' )
							);
							?>
						</td>
					</tr>
				</tbody>
			</table>

			<h2><?php echo esc_html__( 'Usage', 'svg-icons-for-elementor' ); ?></h2>
			<ol>
				<li><?php echo esc_html__( 'Open an Elementor page in the editor.', 'svg-icons-for-elementor' ); ?></li>
				<li><?php echo esc_html__( 'Use a widget with an Icon control, such as Icon, Button, or Icon Box.', 'svg-icons-for-elementor' ); ?></li>
				<li><?php echo esc_html__( 'Open the Icon Library and choose the Lucide, Heroicons Outline, Heroicons Solid, Tabler, or Phosphor tab.', 'svg-icons-for-elementor' ); ?></li>
				<li><?php echo esc_html__( 'Search for an icon name such as arrow-right, academic-cap, accessible, airplane, database, or sparkles.', 'svg-icons-for-elementor' ); ?></li>
			</ol>
		</div>
		<?php
	}
}

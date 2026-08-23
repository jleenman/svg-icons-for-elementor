<?php
/**
 * Renderer behavior tests.
 *
 * @package SvgIconsForElementor
 */

require __DIR__ . '/bootstrap.php';
require dirname( __DIR__ ) . '/includes/Contracts/IconRendererInterface.php';
require dirname( __DIR__ ) . '/includes/Contracts/IconProviderInterface.php';
require dirname( __DIR__ ) . '/includes/Svg/SvgSanitizer.php';
require dirname( __DIR__ ) . '/includes/Svg/SvgRenderer.php';
require dirname( __DIR__ ) . '/includes/Providers/Lucide/LucideRenderer.php';
require dirname( __DIR__ ) . '/includes/Providers/Lucide/LucideProvider.php';
require dirname( __DIR__ ) . '/includes/Providers/Heroicons/HeroiconsRenderer.php';
require dirname( __DIR__ ) . '/includes/Providers/Heroicons/HeroiconsProvider.php';
require dirname( __DIR__ ) . '/includes/Providers/Heroicons/HeroiconsOutlineProvider.php';
require dirname( __DIR__ ) . '/includes/Providers/Heroicons/HeroiconsSolidProvider.php';
require dirname( __DIR__ ) . '/includes/Providers/Tabler/TablerRenderer.php';
require dirname( __DIR__ ) . '/includes/Providers/Tabler/TablerProvider.php';
require dirname( __DIR__ ) . '/includes/Providers/Phosphor/PhosphorRenderer.php';
require dirname( __DIR__ ) . '/includes/Providers/Phosphor/PhosphorProvider.php';
require dirname( __DIR__ ) . '/includes/Providers/Carbon/CarbonRenderer.php';
require dirname( __DIR__ ) . '/includes/Providers/Carbon/CarbonProvider.php';
require dirname( __DIR__ ) . '/includes/Registry/ProviderRegistry.php';
require dirname( __DIR__ ) . '/includes/Elementor/ElementorIconLibraryRegistrar.php';

use SvgIconsForElementor\Elementor\ElementorIconLibraryRegistrar;
use SvgIconsForElementor\Providers\Heroicons\HeroiconsOutlineProvider;
use SvgIconsForElementor\Providers\Heroicons\HeroiconsRenderer;
use SvgIconsForElementor\Providers\Heroicons\HeroiconsSolidProvider;
use SvgIconsForElementor\Providers\Lucide\LucideProvider;
use SvgIconsForElementor\Providers\Lucide\LucideRenderer;
use SvgIconsForElementor\Providers\Tabler\TablerProvider;
use SvgIconsForElementor\Providers\Tabler\TablerRenderer;
use SvgIconsForElementor\Providers\Phosphor\PhosphorProvider;
use SvgIconsForElementor\Providers\Phosphor\PhosphorRenderer;
use SvgIconsForElementor\Providers\Carbon\CarbonProvider;
use SvgIconsForElementor\Providers\Carbon\CarbonRenderer;
use SvgIconsForElementor\Registry\ProviderRegistry;

class SvgIconsForElementorTestControlsManager {
	public const SLIDER = 'slider';

	public const SWITCHER = 'switcher';
}

class SvgIconsForElementorTestIconWidget {
	/**
	 * @var array<string,array<string,mixed>>
	 */
	private array $controls = array();

	/**
	 * @param array<string,mixed> $arguments Control arguments.
	 */
	public function add_control( string $control_id, array $arguments ): void {
		$this->controls[ $control_id ] = $arguments;
	}

	/**
	 * @return array<string,array<string,mixed>>
	 */
	public function get_controls(): array {
		return $this->controls;
	}
}

if ( ! class_exists( '\\Elementor\\Controls_Manager' ) ) {
	class_alias( 'SvgIconsForElementorTestControlsManager', 'Elementor\\Controls_Manager' );
}

$manifest = array(
	'version' => '0.0.0-test',
	'icons'   => array(
		'arrow-right' => array(
			'name' => 'arrow-right',
			'svg'  => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>',
		),
	),
);

$renderer = new LucideRenderer( $manifest );

$rendered = $renderer->render( 'arrow-right', array( 'class' => 'elementor-icon' ) );
assert_true( str_contains( $rendered, 'stroke="currentColor"' ), 'Known icon preserves currentColor.' );
assert_true( str_contains( $rendered, 'fill="none"' ), 'Known icon keeps fill none attribute.' );
assert_true( str_contains( $rendered, 'stroke-linecap="round"' ), 'Known icon keeps round line caps.' );
assert_true( str_contains( $rendered, 'stroke-linejoin="round"' ), 'Known icon keeps round line joins.' );
assert_true( str_contains( $rendered, 'stroke-width: var(--svg-icons-lucide-stroke-width, var(--lucide-stroke-width, 2));' ), 'SVG has inline outline-safe styles.' );
assert_true( str_contains( $rendered, 'aria-hidden="true"' ), 'Decorative icons are hidden from assistive tech by default.' );
assert_true( ! str_contains( $rendered, '<script' ), 'Renderer does not introduce script tags.' );
assert_true( str_contains( $rendered, 'svg-icons-provider-lucide' ), 'Renderer includes the provider class.' );
assert_true( str_contains( $rendered, 'svg-icons-lucide-icon-arrow-right' ), 'Renderer includes the provider icon class.' );
assert_true( str_contains( $rendered, 'elementor-lucide-icon-arrow-right' ), 'Renderer keeps the legacy Lucide class for compatibility.' );
assert_true( str_contains( $rendered, 'elementor-icon' ), 'Renderer merges trusted Elementor classes.' );

$stroke_rendered = $renderer->render( 'arrow-right', array( 'stroke_width' => 0.25 ) );
assert_true( str_contains( $stroke_rendered, 'stroke-width="0.25"' ), 'Renderer accepts minimum stroke width.' );
assert_true( str_contains( $stroke_rendered, 'stroke-width: var(--svg-icons-lucide-stroke-width, var(--lucide-stroke-width, 0.25));' ), 'Renderer exposes minimum stroke width through a CSS custom property fallback.' );

$stroke_rendered = $renderer->render( 'arrow-right', array( 'stroke_width' => 3.75 ) );
assert_true( str_contains( $stroke_rendered, 'stroke-width="3.75"' ), 'Renderer accepts quarter-step stroke width attributes.' );
assert_true( str_contains( $stroke_rendered, 'stroke-width: var(--svg-icons-lucide-stroke-width, var(--lucide-stroke-width, 3.75));' ), 'Renderer exposes quarter-step stroke width through a CSS custom property fallback.' );

$stroke_rendered = $renderer->render( 'arrow-right', array( 'stroke_width' => 3 ) );
assert_true( str_contains( $stroke_rendered, 'stroke-width="3"' ), 'Renderer accepts explicit stroke width attributes.' );
assert_true( str_contains( $stroke_rendered, 'stroke-width: var(--svg-icons-lucide-stroke-width, var(--lucide-stroke-width, 3));' ), 'Renderer exposes stroke width through a CSS custom property fallback.' );

$absolute_stroke_rendered = $renderer->render(
	'arrow-right',
	array(
		'stroke_width'          => 2,
		'absolute_stroke_width' => true,
	)
);
assert_true( str_contains( $absolute_stroke_rendered, 'vector-effect="non-scaling-stroke"' ), 'Renderer supports absolute stroke width vector effect.' );

$labelled = $renderer->render( 'arrow-right', array( 'aria_label' => 'Next <step>' ) );
assert_true( str_contains( $labelled, 'role="img"' ), 'Labelled icons get img role.' );
assert_true( str_contains( $labelled, 'aria-label="Next &lt;step&gt;"' ), 'Labels are escaped.' );
assert_true( ! str_contains( $labelled, 'aria-hidden' ), 'Labelled icons are not hidden.' );

assert_same( '', $renderer->render( 'unknown-icon' ), 'Unknown icons do not render.' );
assert_same( '', $renderer->render( '<svg onload=alert(1)>' ), 'User supplied SVG keys do not render.' );

$generated_manifest  = require dirname( __DIR__ ) . '/build/lucide-icons.php';
$generated_renderer  = new LucideRenderer( $generated_manifest );
$value_variants      = array(
	'droplet',
	'lucide-droplet',
	'lucide lucide-droplet',
);

foreach ( $value_variants as $value_variant ) {
	$variant_output = $generated_renderer->render( $value_variant );
	assert_true( str_contains( $variant_output, 'svg-icons-lucide-icon-droplet' ), 'Renderer accepts Elementor value variant: ' . $value_variant );
	assert_true( str_contains( $variant_output, 'stroke="currentColor"' ), 'Renderer keeps currentColor for variant: ' . $value_variant );
}

$registry = new ProviderRegistry();
$registry->register( new LucideProvider() );
assert_true( null !== $registry->get( 'lucide' ), 'Registry resolves the Lucide provider.' );
assert_true( $registry->supports_style_controls( 'lucide' ), 'Registry exposes Lucide style-control support.' );
assert_true( ! $registry->supports_style_controls( 'unknown' ), 'Registry rejects unknown provider style controls.' );

$manager = new ElementorIconLibraryRegistrar( $registry );
$callback_output = $manager->render_elementor_icon(
	array(
		'value'   => 'lucide-droplet',
		'library' => 'lucide',
	),
	array(
		'class' => 'elementor-icon',
	)
);
assert_true( is_string( $callback_output ), 'Elementor render callback returns a string.' );
assert_true( str_contains( $callback_output, '<svg' ), 'Elementor render callback returns inline SVG.' );
assert_true( str_contains( $callback_output, 'svg-icons-lucide-icon-droplet' ), 'Elementor prefixed values resolve to known Lucide keys.' );
assert_same( '1', (string) substr_count( $callback_output, ' class=' ), 'Elementor render callback returns a single class attribute.' );

$preview_css = file_get_contents( dirname( __DIR__ ) . '/build/lucide-icons.css' );
assert_true( false !== $preview_css, 'Generated preview CSS is readable.' );
assert_true( str_contains( $preview_css, 'i.lucide-droplet {' ), 'Preview CSS targets icon picker i elements.' );
assert_true( ! str_contains( $preview_css, "\n.lucide-droplet {" ), 'Preview CSS does not globally mask SVG elements.' );

$heroicons_outline_manifest = array(
	'version' => '0.0.0-test',
	'icons'   => array(
		'academic-cap' => array(
			'name' => 'academic-cap',
			'svg'  => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4 12h16"/></svg>',
		),
	),
);
$heroicons_solid_manifest   = array(
	'version' => '0.0.0-test',
	'icons'   => array(
		'academic-cap' => array(
			'name' => 'academic-cap',
			'svg'  => '<svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24"><path d="M4 12h16"/></svg>',
		),
	),
);
$heroicons_outline_renderer = new HeroiconsRenderer( $heroicons_outline_manifest, 'outline' );
$heroicons_solid_renderer   = new HeroiconsRenderer( $heroicons_solid_manifest, 'solid' );

$heroicons_outline_output = $heroicons_outline_renderer->render( 'heroicons-outline-academic-cap' );
assert_true( str_contains( $heroicons_outline_output, 'svg-icons-provider-heroicons-outline' ), 'Heroicons outline output includes its provider class.' );
assert_true( str_contains( $heroicons_outline_output, 'stroke="currentColor"' ), 'Heroicons outline output keeps currentColor stroke.' );
assert_true( str_contains( $heroicons_outline_output, 'fill="none"' ), 'Heroicons outline output keeps no fill.' );
assert_true( str_contains( $heroicons_outline_output, 'stroke-width="1.5"' ), 'Heroicons outline output preserves its 1.5 default stroke width.' );
assert_true( str_contains( $heroicons_outline_output, 'stroke-width: var(--svg-icons-heroicons-outline-stroke-width, 1.5);' ), 'Heroicons outline output has a provider-specific stroke-width property.' );

$heroicons_solid_output = $heroicons_solid_renderer->render( 'heroicons-solid-academic-cap' );
assert_true( str_contains( $heroicons_solid_output, 'svg-icons-provider-heroicons-solid' ), 'Heroicons solid output includes its provider class.' );
assert_true( str_contains( $heroicons_solid_output, 'fill="currentColor"' ), 'Heroicons solid output keeps currentColor fill.' );
assert_true( str_contains( $heroicons_solid_output, 'style="fill: currentColor;"' ), 'Heroicons solid output has fill-safe inline styles.' );
assert_true( ! str_contains( $heroicons_solid_output, 'stroke-width: var(' ), 'Heroicons solid output does not apply outline stroke styles.' );
assert_same( '', $heroicons_solid_renderer->render( '<svg onload=alert(1)>' ), 'Heroicons does not render user supplied SVG keys.' );

$generated_heroicons_outline_manifest = require dirname( __DIR__ ) . '/build/heroicons-outline-icons.php';
$generated_heroicons_solid_manifest   = require dirname( __DIR__ ) . '/build/heroicons-solid-icons.php';
assert_true( isset( $generated_heroicons_outline_manifest['icons']['academic-cap'] ), 'Heroicons outline manifest includes academic-cap.' );
assert_true( isset( $generated_heroicons_solid_manifest['icons']['academic-cap'] ), 'Heroicons solid manifest includes academic-cap.' );
assert_true( str_contains( $generated_heroicons_outline_manifest['icons']['academic-cap']['svg'], 'stroke="currentColor"' ), 'Heroicons outline manifest uses currentColor stroke.' );
assert_true( str_contains( $generated_heroicons_solid_manifest['icons']['academic-cap']['svg'], 'fill="currentColor"' ), 'Heroicons solid manifest uses currentColor fill.' );

$registry->register( new HeroiconsOutlineProvider() );
$registry->register( new HeroiconsSolidProvider() );
assert_true( null !== $registry->get( 'heroicons-outline' ), 'Registry resolves the Heroicons outline provider.' );
assert_true( null !== $registry->get( 'heroicons-solid' ), 'Registry resolves the Heroicons solid provider.' );
assert_true( $registry->supports_style_controls( 'heroicons-outline' ), 'Registry exposes Heroicons Outline style-control support.' );
assert_true( ! $registry->supports_style_controls( 'heroicons-solid' ), 'Registry omits irrelevant Heroicons Solid stroke controls.' );

$style_control_widget = new SvgIconsForElementorTestIconWidget();
$manager->register_icon_widget_style_controls( $style_control_widget );
$manager->register_icon_widget_style_controls( $style_control_widget );
$style_controls = $style_control_widget->get_controls();
assert_same( '4', (string) count( $style_controls ), 'Repeated Elementor hooks do not duplicate provider style controls.' );
assert_true( isset( $style_controls['svg_icons_lucide_stroke_width'] ), 'Lucide stroke-width control is registered.' );
assert_true( isset( $style_controls['svg_icons_lucide_absolute_stroke_width'] ), 'Lucide absolute-stroke control is registered.' );
assert_true( isset( $style_controls['svg_icons_heroicons_outline_stroke_width'] ), 'Heroicons Outline stroke-width control is registered.' );
assert_true( isset( $style_controls['svg_icons_heroicons_outline_absolute_stroke_width'] ), 'Heroicons Outline absolute-stroke control is registered.' );
assert_same( '1.5', (string) $style_controls['svg_icons_heroicons_outline_stroke_width']['default']['size'], 'Heroicons Outline control uses the upstream 1.5 default.' );
assert_same( 'heroicons-outline', $style_controls['svg_icons_heroicons_outline_stroke_width']['condition']['selected_icon[library]'], 'Heroicons Outline controls are scoped to the Outline picker tab.' );
assert_true( ! isset( $style_controls['svg_icons_heroicons_solid_stroke_width'] ), 'Heroicons Solid has no irrelevant stroke-width control.' );

$heroicons_callback_output = $manager->render_elementor_icon(
	array(
		'value'   => 'heroicons-solid-academic-cap',
		'library' => 'heroicons-solid',
	)
);
assert_true( str_contains( $heroicons_callback_output, 'svg-icons-provider-heroicons-solid' ), 'Elementor value format resolves Heroicons solid icons.' );

$heroicons_preview_css = file_get_contents( dirname( __DIR__ ) . '/build/heroicons-solid-icons.css' );
assert_true( false !== $heroicons_preview_css, 'Heroicons preview CSS is readable.' );
assert_true( str_contains( $heroicons_preview_css, 'i.heroicons-solid-academic-cap {' ), 'Heroicons preview CSS targets known picker classes.' );
assert_true( ! str_contains( $heroicons_preview_css, "\n.heroicons-solid-academic-cap {" ), 'Heroicons preview CSS does not globally mask SVG elements.' );

$tabler_manifest = array(
	'version' => '0.0.0-test',
	'icons'   => array(
		'accessible' => array(
			'name' => 'accessible',
			'svg'  => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 1 0 18 0"/><path d="M11.5 7.5a.5 .5 0 1 0 1 0" fill="currentColor"/></svg>',
		),
	),
);
$tabler_renderer = new TablerRenderer( $tabler_manifest );
$tabler_output   = $tabler_renderer->render( 'tabler-accessible' );
assert_true( str_contains( $tabler_output, 'svg-icons-provider-tabler' ), 'Tabler output includes its provider class.' );
assert_true( str_contains( $tabler_output, 'stroke="currentColor"' ), 'Tabler output keeps currentColor stroke.' );
assert_true( str_contains( $tabler_output, 'fill: currentColor;' ), 'Tabler output preserves intentional filled outline details.' );
assert_true( str_contains( $tabler_output, 'stroke-width: var(--svg-icons-tabler-stroke-width, 2);' ), 'Tabler output has a provider-specific stroke-width property.' );
assert_same( '', $tabler_renderer->render( '<svg onload=alert(1)>' ), 'Tabler does not render user supplied SVG keys.' );

$generated_tabler_manifest = require dirname( __DIR__ ) . '/build/tabler-icons.php';
assert_true( isset( $generated_tabler_manifest['icons']['accessible'] ), 'Tabler manifest includes accessible.' );
assert_true( str_contains( $generated_tabler_manifest['icons']['accessible']['svg'], 'stroke="currentColor"' ), 'Tabler manifest uses currentColor stroke.' );

$registry->register( new TablerProvider() );
assert_true( null !== $registry->get( 'tabler' ), 'Registry resolves the Tabler provider.' );
assert_true( $registry->supports_style_controls( 'tabler' ), 'Registry exposes Tabler style-control support.' );

$tabler_style_control_widget = new SvgIconsForElementorTestIconWidget();
$manager = new ElementorIconLibraryRegistrar( $registry );
$manager->register_icon_widget_style_controls( $tabler_style_control_widget );
$tabler_style_controls = $tabler_style_control_widget->get_controls();
assert_true( isset( $tabler_style_controls['svg_icons_tabler_stroke_width'] ), 'Tabler stroke-width control is registered.' );
assert_true( isset( $tabler_style_controls['svg_icons_tabler_absolute_stroke_width'] ), 'Tabler absolute-stroke control is registered.' );
assert_same( 'tabler', $tabler_style_controls['svg_icons_tabler_stroke_width']['condition']['selected_icon[library]'], 'Tabler controls are scoped to the Tabler picker tab.' );

$tabler_callback_output = $manager->render_elementor_icon(
	array(
		'value'   => 'tabler-accessible',
		'library' => 'tabler',
	)
);
assert_true( str_contains( $tabler_callback_output, 'svg-icons-provider-tabler' ), 'Elementor value format resolves Tabler icons.' );

$tabler_preview_css = file_get_contents( dirname( __DIR__ ) . '/build/tabler-icons.css' );
assert_true( false !== $tabler_preview_css, 'Tabler preview CSS is readable.' );
assert_true( str_contains( $tabler_preview_css, 'i.tabler-accessible {' ), 'Tabler preview CSS targets known picker classes.' );
assert_true( ! str_contains( $tabler_preview_css, "\n.tabler-accessible {" ), 'Tabler preview CSS does not globally mask SVG elements.' );

$phosphor_manifest = array(
	'version' => '0.0.0-test',
	'icons'   => array(
		'airplane' => array(
			'name' => 'airplane',
			'svg'  => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256" fill="currentColor"><path d="M16 16h224v224H16z"/></svg>',
		),
	),
);
$phosphor_renderer = new PhosphorRenderer( $phosphor_manifest );
$phosphor_output   = $phosphor_renderer->render( 'phosphor-airplane' );
assert_true( str_contains( $phosphor_output, 'svg-icons-provider-phosphor' ), 'Phosphor output includes its provider class.' );
assert_true( str_contains( $phosphor_output, 'fill="currentColor"' ), 'Phosphor output keeps currentColor fill.' );
assert_true( str_contains( $phosphor_output, 'style="fill: currentColor;"' ), 'Phosphor output applies solid-fill-safe styles.' );
assert_true( ! str_contains( $phosphor_output, 'stroke-width: var(' ), 'Phosphor output does not apply outline stroke styles.' );
assert_same( '', $phosphor_renderer->render( '<svg onload=alert(1)>' ), 'Phosphor does not render user supplied SVG keys.' );

$generated_phosphor_manifest = require dirname( __DIR__ ) . '/build/phosphor-icons.php';
assert_true( isset( $generated_phosphor_manifest['icons']['airplane'] ), 'Phosphor manifest includes airplane.' );
assert_true( str_contains( $generated_phosphor_manifest['icons']['airplane']['svg'], 'viewBox="0 0 256 256"' ), 'Phosphor manifest preserves its upstream 256px viewBox.' );
assert_true( str_contains( $generated_phosphor_manifest['icons']['airplane']['svg'], 'fill="currentColor"' ), 'Phosphor manifest uses currentColor fill.' );

$registry->register( new PhosphorProvider() );
assert_true( null !== $registry->get( 'phosphor' ), 'Registry resolves the Phosphor provider.' );
assert_true( ! $registry->supports_style_controls( 'phosphor' ), 'Phosphor does not expose inappropriate outline style controls.' );

$phosphor_callback_output = $manager->render_elementor_icon(
	array(
		'value'   => 'phosphor-airplane',
		'library' => 'phosphor',
	)
);
assert_true( str_contains( $phosphor_callback_output, 'svg-icons-provider-phosphor' ), 'Elementor value format resolves Phosphor icons.' );

$phosphor_preview_css = file_get_contents( dirname( __DIR__ ) . '/build/phosphor-icons.css' );
assert_true( false !== $phosphor_preview_css, 'Phosphor preview CSS is readable.' );
assert_true( str_contains( $phosphor_preview_css, 'i.phosphor-airplane {' ), 'Phosphor preview CSS targets known picker classes.' );
assert_true( ! str_contains( $phosphor_preview_css, "\n.phosphor-airplane {" ), 'Phosphor preview CSS does not globally mask SVG elements.' );

$carbon_manifest = array(
	'version' => '0.0.0-test',
	'icons'   => array(
		'add' => array(
			'name' => 'add',
			'svg'  => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" fill="currentColor"><path d="M17 15V8h-2v7H8v2h7v7h2v-7h7v-2z"/></svg>',
		),
	),
);
$carbon_renderer = new CarbonRenderer( $carbon_manifest );
$carbon_output   = $carbon_renderer->render( 'carbon-add' );
assert_true( str_contains( $carbon_output, 'svg-icons-provider-carbon' ), 'Carbon output includes its provider class.' );
assert_true( str_contains( $carbon_output, 'viewBox="0 0 32 32"' ), 'Carbon output preserves its upstream 32px viewBox.' );
assert_true( str_contains( $carbon_output, 'fill="currentColor"' ), 'Carbon output keeps currentColor fill.' );
assert_true( str_contains( $carbon_output, 'style="fill: currentColor;"' ), 'Carbon output applies solid-fill-safe styles.' );
assert_same( '', $carbon_renderer->render( '<svg onload=alert(1)>' ), 'Carbon does not render user supplied SVG keys.' );

$generated_carbon_manifest = require dirname( __DIR__ ) . '/build/carbon-icons.php';
assert_true( isset( $generated_carbon_manifest['icons']['add'] ), 'Carbon manifest includes add.' );
assert_true( str_contains( $generated_carbon_manifest['icons']['add']['svg'], 'viewBox="0 0 32 32"' ), 'Carbon manifest uses the 32px viewBox.' );
assert_true( str_contains( $generated_carbon_manifest['icons']['add']['svg'], 'fill="currentColor"' ), 'Carbon manifest uses currentColor fill.' );

$registry->register( new CarbonProvider() );
assert_true( null !== $registry->get( 'carbon' ), 'Registry resolves the Carbon provider.' );
assert_true( ! $registry->supports_style_controls( 'carbon' ), 'Carbon does not expose inappropriate outline style controls.' );

$carbon_callback_output = $manager->render_elementor_icon(
	array(
		'value'   => 'carbon-add',
		'library' => 'carbon',
	)
);
assert_true( str_contains( $carbon_callback_output, 'svg-icons-provider-carbon' ), 'Elementor value format resolves Carbon icons.' );

$carbon_preview_css = file_get_contents( dirname( __DIR__ ) . '/build/carbon-icons.css' );
assert_true( false !== $carbon_preview_css, 'Carbon preview CSS is readable.' );
assert_true( str_contains( $carbon_preview_css, 'i.carbon-add {' ), 'Carbon preview CSS targets known picker classes.' );
assert_true( ! str_contains( $carbon_preview_css, "\n.carbon-add {" ), 'Carbon preview CSS does not globally mask SVG elements.' );

function assert_true( bool $condition, string $message ): void {
	if ( ! $condition ) {
		fwrite( STDERR, "FAIL: {$message}\n" );
		exit( 1 );
	}
}

function assert_same( string $expected, string $actual, string $message ): void {
	if ( $expected !== $actual ) {
		fwrite( STDERR, "FAIL: {$message}\nExpected: {$expected}\nActual: {$actual}\n" );
		exit( 1 );
	}
}

echo "Renderer tests passed.\n";

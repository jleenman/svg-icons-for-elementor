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
require dirname( __DIR__ ) . '/includes/Registry/ProviderRegistry.php';
require dirname( __DIR__ ) . '/includes/Elementor/ElementorIconLibraryRegistrar.php';

use SvgIconsForElementor\Elementor\ElementorIconLibraryRegistrar;
use SvgIconsForElementor\Providers\Lucide\LucideProvider;
use SvgIconsForElementor\Providers\Lucide\LucideRenderer;
use SvgIconsForElementor\Registry\ProviderRegistry;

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

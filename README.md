# SVG Icons for Elementor

The native SVG icon toolkit for Elementor.

SVG Icons for Elementor brings modern SVG icon libraries into Elementor's native Icon Picker. Bundled libraries are **Lucide**, **Heroicons**, **Tabler**, **Phosphor**, and **Carbon**, generated from their official npm packages and rendered as safe inline SVG.

Plugin by [Jonathan Leenman](https://www.linkedin.com/in/jonathan-leenman-9616116/) at [Vassal](https://www.vassal.nl).

## Positioning

This is not another icon pack or icon-font wrapper. It is a native SVG icon toolkit for Elementor:

- native Elementor Icon Picker integration;
- inline SVG rendering;
- no icon fonts;
- no CDN runtime;
- `currentColor` support;
- Elementor color and size compatibility;
- Lucide stroke width controls;
- absolute stroke width support;
- provider engine under the hood for future icon libraries.

## Requirements

- PHP 8.1 or newer
- WordPress 6.5 or newer
- Elementor 3.20 or newer
- Elementor Pro is supported but not required
- Node.js 20 or newer for development/builds

The plugin makes no remote runtime requests and does not load icons from a CDN.

## Installation

```bash
npm install
npm run build
npm run zip
```

Upload `dist/svg-icons-for-elementor.zip` through **Plugins > Add New > Upload Plugin** and activate **SVG Icons for Elementor**.

Open **Settings > SVG Icons** to verify plugin status, available libraries, icon versions, icon counts, and Elementor status.

## Usage In Elementor

1. Open a page in the Elementor editor.
2. Add or edit a widget that uses Elementor's Icon control, such as Icon, Button, or Icon Box.
3. Open the Icon Library.
4. Select the **Lucide**, **Heroicons Outline**, **Heroicons Solid**, **Tabler**, **Phosphor**, or **Carbon** tab.
5. Search for names such as `arrow-right`, `database`, `academic-cap`, `accessible`, `airplane`, or `sparkles`.

Selected Lucide icons use Elementor's normal icon-control value format:

```json
{
  "value": "lucide-arrow-right",
  "library": "lucide"
}
```

Heroicons uses separate outline and solid tabs so visual styles are unambiguous:

```json
{
  "value": "heroicons-outline-academic-cap",
  "library": "heroicons-outline"
}
```

Tabler uses its own outline tab and Elementor value format:

```json
{
  "value": "tabler-accessible",
  "library": "tabler"
}
```

Phosphor uses its regular icon set and Elementor value format:

```json
{
  "value": "phosphor-airplane",
  "library": "phosphor"
}
```

Carbon uses its filled icon set and Elementor value format:

```json
{
  "value": "carbon-add",
  "library": "carbon"
}
```

## Architecture

Users see SVG icon libraries in Elementor. Internally, the plugin uses a provider engine so future icon libraries can be added without rewriting the Elementor integration:

- `IconProviderInterface` describes an icon provider.
- `IconRendererInterface` describes renderer behavior.
- `ProviderRegistry` stores available providers.
- `ElementorIconLibraryRegistrar` registers provider tabs and render callbacks with Elementor.
- `SvgRenderer` provides shared safe SVG rendering behavior.
- `SvgSanitizer` sanitizes bundled SVG markup.
- `LucideProvider` and `LucideRenderer` implement the Lucide library.
- `HeroiconsOutlineProvider`, `HeroiconsSolidProvider`, and `HeroiconsRenderer` implement Heroicons' two bundled variants.
- `TablerProvider` and `TablerRenderer` implement the Tabler outline library.
- `PhosphorProvider` and `PhosphorRenderer` implement the Phosphor regular library.
- `CarbonProvider` and `CarbonRenderer` implement the Carbon library.

Future libraries can be added without changing Elementor rendering code. See [docs/provider-development.md](docs/provider-development.md).

## Rendering Model

Security and output rules:

- only keys present in a generated provider manifest can render;
- arbitrary SVG or HTML from user input is never rendered;
- manifest SVG is sanitized before output;
- Lucide, Heroicons Outline, and Tabler SVG use `stroke="currentColor"`; Heroicons Solid, Phosphor, and Carbon SVG use `fill="currentColor"`;
- Lucide SVG keeps `fill="none"`, `stroke-linecap="round"`, and `stroke-linejoin="round"`;
- width and height attributes are removed so Elementor/CSS sizing can control size;
- inline outline-safe styles protect first render from theme CSS that fills generic `svg` or `path` elements;
- Lucide and Tabler stroke width default to `2`; Heroicons Outline defaults to its upstream `1.5`;
- outline stroke width can be controlled through a provider-specific CSS custom property, with `--lucide-stroke-width` kept as a Lucide compatibility fallback;
- icons default to `aria-hidden="true"`;
- explicit labels are escaped and rendered as `role="img" aria-label="..."`.

## Outline Style Controls

For Elementor's standard Icon widget, stroke controls are added under **Style > Icon** when a Lucide, Heroicons Outline, or Tabler icon is selected. The controls are registered once even when another plugin invokes Elementor's controls hook again.

### Stroke width

Native Elementor slider with numeric input:

- Lucide default: `2px`
- Heroicons Outline default: `1.5px`
- Tabler default: `2px`
- Minimum: `0.25px`
- Maximum: `4px`
- Step: `0.25px`

The control writes:

```css
--svg-icons-lucide-stroke-width: 3px;
```

Heroicons Outline and Tabler use the equivalent provider-specific properties: `--svg-icons-heroicons-outline-stroke-width` and `--svg-icons-tabler-stroke-width`.

### Absolute stroke width

Native Elementor switcher with `Uit` and `Aan` labels. When enabled, it applies:

```css
vector-effect: non-scaling-stroke;
```

to the selected outline SVG and its child shapes.

Heroicons Solid uses filled paths, so it intentionally has no stroke-width or absolute-stroke-width controls. Its native Elementor color, size, rotation, and hover controls remain available. Tabler follows the compatible outline controls and preserves intentional upstream filled details, such as dots or badges, inside otherwise outline icons.

Elementor conditional controls target the matching `selected_icon[library]`. If a future Elementor release changes nested icon-control conditions, the CSS selectors remain scoped to the selected SVG provider and do not affect Font Awesome or other libraries.

## Development

```bash
npm install
composer install
npm run build
npm run lint:php
npm run test
composer test
```

Optional standards checks after `composer install`:

```bash
composer phpcs
composer phpcompat
```

## Build

```bash
npm run build
npm run zip
```

The ZIP contains only production files in a `svg-icons-for-elementor/` folder. It excludes `node_modules`, `vendor`, tests, tools, workflows, docs, and local build caches.

Generated Lucide files:

- `build/lucide-icons.php` for secure PHP rendering;
- `build/lucide-icons.json` for Elementor Icon Picker search data;
- `build/lucide-icons.css` for editor icon previews using local CSS masks.

Generated Heroicons files use the equivalent `build/heroicons-outline-icons.*` and `build/heroicons-solid-icons.*` names.

Generated Tabler files use `build/tabler-icons.*` names. Generated Phosphor files use `build/phosphor-icons.*` names. Generated Carbon files use `build/carbon-icons.*` names.

## Debugging SVG Icon Rendering

Enable WordPress debug logging:

```php
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', true );
```

Then select an icon in Elementor, save, and check `wp-content/debug.log` for lines starting with:

```text
[SVG Icons for Elementor]
```

The log context includes Elementor's stored icon `value`, `library`, normalized `icon_key`, selected render attributes, provider key, render context, sanitizer diagnostics, and the skip reason when output is empty.

## Release

Release builds are tag-based. WordPress.org publication is intentionally manual and review-based.

## License

GPL-2.0-or-later.

Lucide icon assets are provided by the Lucide project through `lucide-static`, Heroicons assets are generated from `@heroicons/react`, Tabler assets are generated from `@tabler/icons`, Phosphor assets are generated from `@phosphor-icons/core`, and Carbon assets are generated from `@carbon/icons`; all remain subject to their upstream licenses. See [THIRD-PARTY-NOTICES.md](THIRD-PARTY-NOTICES.md).

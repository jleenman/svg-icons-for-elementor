# Changelog

## Unreleased

- Adds Carbon v11.86.0 as a local **Carbon** Elementor Icon Picker tab with versioned PHP manifest, picker JSON, and scoped local preview CSS generated from the official `@carbon/icons` package.
- Adds safe Carbon solid-fill rendering and Elementor value support for supported upstream `32 × 32` SVGs. Icons without a 32px asset or with unsupported SVG elements are excluded from the manifest rather than rendered unsafely.
- Adds Phosphor regular v2.1.1 as a local **Phosphor** Elementor Icon Picker tab with versioned PHP manifest, picker JSON, and scoped local preview CSS generated from the official `@phosphor-icons/core` package.
- Adds safe Phosphor renderer normalization and Elementor value support for its upstream `256 × 256` `currentColor` SVGs; Phosphor intentionally remains without outline-only stroke controls.
- Adds Tabler v3.45.0 as a local **Tabler** Elementor Icon Picker tab with versioned PHP manifest, picker JSON, and scoped local preview CSS generated from the official `@tabler/icons` package.
- Adds safe Tabler renderer normalization, Elementor value support, and compatible Stroke width and Absolute stroke width controls with the upstream `2px` default.
- Preserves intentional filled detail paths inside outline SVG providers while retaining the safe `currentColor` outline rendering model.
- Adds Heroicons v2.2.0 as local **Heroicons Outline** and **Heroicons Solid** Elementor Icon Picker tabs.
- Generates versioned Heroicons PHP manifests, picker JSON, and scoped local preview CSS from the official `@heroicons/react` package.
- Extends the shared SVG renderer and sanitizer with safe solid-fill rendering while preserving outline rendering behavior for Lucide and Heroicons Outline.
- Adds idempotent Elementor control registration so repeated hooks cannot duplicate outline controls.
- Adds scoped Stroke width and Absolute stroke width controls for Heroicons Outline, preserving its `1.5px` upstream default; Heroicons Solid intentionally remains fill-only.

## 0.1.5

- Rebrands the plugin to **SVG Icons for Elementor** with slug `svg-icons-for-elementor`.
- Adds provider-based architecture with `IconProviderInterface`, `IconRendererInterface`, `ProviderRegistry`, `ElementorIconLibraryRegistrar`, `SvgRenderer`, `SvgSanitizer`, `LucideProvider`, and `LucideRenderer`.
- Keeps Lucide as the first bundled provider while preserving Elementor's `library: lucide` icon values.
- Moves Lucide style controls into the standard Icon widget's **Style > Icon** section.
- Replaces the previous stroke-width select with a native Elementor slider and numeric input.
- Supports stroke width values from `0.25px` to `4px` in `0.25px` steps.
- Adds an **Absolute stroke width** switcher that applies `vector-effect: non-scaling-stroke` to Lucide SVG output.

## 0.1.4

- Fixes initial server/frontend Lucide SVG rendering being affected by preview CSS masks.
- Scopes generated preview masks to `<i class="lucide-*">` elements so inline SVG never becomes a filled silhouette.
- Adds outline-safe inline SVG styles for `fill: none`, `stroke: currentColor`, round caps, round joins, and CSS-variable stroke width.
- Adds `Icon_Renderer_Interface` as a renderer boundary for future SVG icon providers.
- Adds a Stroke Width control for Elementor's standard Icon widget using `--lucide-stroke-width`.
- Expands WP_DEBUG diagnostics with SVG attribute summaries and sanitizer before/after data.

## 0.1.2

- Fixes Lucide picker previews showing solid blocks by moving mask/background styles to specific known icon classes only.
- Expands Elementor icon value normalization for `droplet`, `lucide-droplet`, and `lucide lucide-droplet`.
- Updates plugin metadata to Jonathan Leenman / Vassal.
- Adds clearer WP_DEBUG render diagnostics for stored values, library keys, icon keys, preview assets, and frontend rendering.

## 0.1.1

- Fixes Elementor render callback output by returning SVG instead of echoing inside the callback.
- Registers Lucide through Elementor's native icon library filter for better placement, with additional tab fallback.
- Adds WP_DEBUG guarded diagnostics for tab registration and SVG render decisions.
- Adds generated editor CSS masks for library navigation and picker previews.
- Adds lightweight frontend/editor CSS for inline SVG sizing.

## 0.1.0

- Initial release.
- Adds a local Lucide icon library tab for Elementor.
- Generates PHP and JSON manifests from `lucide-static`.
- Adds a safe SVG renderer for known Lucide icon keys.

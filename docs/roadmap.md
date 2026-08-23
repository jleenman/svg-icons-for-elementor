# Roadmap

SVG Icons for Elementor is the native SVG icon toolkit for Elementor. This public roadmap focuses on user-facing improvements planned for the open plugin.

## v1.0 - Lucide

- Ship Lucide as the first bundled SVG icon library.
- Keep native Elementor Icon Picker integration.
- Render safe inline SVG with `currentColor`.
- Support stroke width and absolute stroke width for compatible outline icons.
- Keep runtime assets local with no CDN dependency.

## v1.1 - Heroicons

- Heroicons is bundled as separate Outline and Solid Elementor tabs.
- Keep both variants local and render them as safe inline SVG.

## v1.2 - Tabler

- Tabler is bundled as a local Elementor Icon Picker tab.
- It reuses compatible outline styling controls and preserves intentional filled details.
- Monitor editor preview and manifest size as the provider set grows.

## v1.3 - Phosphor

- Phosphor regular icons are bundled as a local Elementor Icon Picker tab.
- Evaluate additional style and weight variants separately.

## v1.4 - Carbon

- Carbon icons are bundled as a local Elementor Icon Picker tab.
- Filled icon behavior and normalized search names are reviewed through the generated manifest.

## v1.5 - Fluent

- Add Fluent icons.
- Evaluate regular and filled variants.
- Add lazy-loading safeguards if package size requires it.

## Later

- Icon aliases.
- Icon categories.
- Recent icons.
- Favorites.
- Additional performance optimizations.
- Safer provider update automation.

Roadmap order may change based on Elementor compatibility, provider licensing, package size, and maintenance cost.

# Provider Development Guide

## Goal

SVG Icons for Elementor is marketed as a native SVG icon toolkit for Elementor. Internally, it uses providers so new icon libraries can plug into the same registry, Elementor tab registration, and safe SVG rendering pipeline.

This document is for contributors and maintainers. User-facing copy should talk about SVG icon libraries and styling controls, not a technical provider specification.

## Current Provider Architecture

- `IconProviderInterface`: provider metadata and Elementor tab config.
- `IconRendererInterface`: safe render contract.
- `ProviderRegistry`: runtime provider lookup.
- `ElementorIconLibraryRegistrar`: Elementor hooks, tab registration, render callback, style controls.
- `SvgRenderer`: generic safe inline SVG rendering for local manifests.
- `SvgSanitizer`: strips unsafe SVG markup and rejects invalid manifest SVG.
- `LucideProvider`: Lucide provider metadata.
- `LucideRenderer`: Lucide-specific renderer config and compatibility classes.
- `HeroiconsOutlineProvider` and `HeroiconsSolidProvider`: Heroicons tabs with explicit visual variants.
- `HeroiconsRenderer`: Heroicons rendering config that preserves outline strokes or solid fills.
- `TablerProvider` and `TablerRenderer`: Tabler outline metadata and rendering config.
- `PhosphorProvider` and `PhosphorRenderer`: Phosphor regular metadata and solid-fill rendering config.
- `CarbonProvider` and `CarbonRenderer`: Carbon metadata and solid-fill rendering config for the supported 32px source assets.

## Provider Manifest Contract

Each provider should generate a PHP manifest:

```php
return array(
    'version' => '1.2.3',
    'icons' => array(
        'icon-name' => array(
            'name' => 'icon-name',
            'svg' => '<svg viewBox="0 0 24 24" ...>...</svg>',
        ),
    ),
);
```

And an Elementor search JSON file:

```json
{
  "icons": ["icon-name"]
}
```

## Adding A Provider

1. Add the npm package or source dataset.
2. Add or extend a generator in `tools/`.
3. Generate:
   - `build/{provider}-icons.php`
   - `build/{provider}-icons.json`
   - `build/{provider}-icons.css`
4. Create `includes/Providers/{Provider}/{Provider}Provider.php`.
5. Create `includes/Providers/{Provider}/{Provider}Renderer.php`.
6. Register the provider in `Plugin::boot()`.
7. Add renderer tests.
8. Update `THIRD-PARTY-NOTICES.md`.
9. Update public documentation and screenshots where needed.

## Provider Evaluation Matrix

| Provider | License | SVG model | Elementor fit | Notes |
| --- | --- | --- | --- | --- |
| Lucide | ISC | Stroke outline, currentColor | Excellent | Current provider. Stroke width controls map cleanly. |
| Heroicons | MIT | Outline and solid variants | Excellent | Needs variant handling. |
| Tabler | MIT | Stroke outline | Excellent | Similar to Lucide; large set. |
| Phosphor | MIT | Regular filled SVGs | Excellent | Current provider; regular tab first, other weights remain future work. |
| Remix | Apache-2.0 | Line and fill variants | Good | Needs variant tabs or filters. |
| Carbon | Apache-2.0 | Mostly filled UI symbols | Good | Current provider; supported 32px filled source assets use a local manifest. |
| Fluent | MIT | Filled/regular variants | Good | Large package; needs lazy loading strategy. |
| Feather | MIT | Stroke outline | Good | Smaller, overlaps with Lucide heritage. |
| Radix | MIT | UI-focused SVG icons | Good | Smaller set, good for interface use. |

## Style Controls

Provider-specific style controls should be registered in or below Elementor's **Style > Icon** section.

Rules:

- Only show controls when the selected `library` matches the provider when Elementor conditions support it.
- Keep control registration idempotent: another plugin or repeated Elementor hook invocation must not add the same control twice.
- If conditions are unreliable, show controls more broadly but scope selectors to `.svg-icons-provider-{provider}`.
- Never affect Font Awesome or non-provider libraries.
- Never render arbitrary user SVG.

Lucide, Heroicons Outline, and Tabler support stroke width and absolute stroke width. Preserve each provider's upstream stroke default (Lucide `2`, Heroicons Outline `1.5`, Tabler `2`). Heroicons Solid uses filled paths and should retain native Elementor color, size, rotation, and hover controls without stroke-specific settings. An outline provider may include intentional filled details; preserve these after sanitization rather than flattening them with generic CSS.

## License Requirements

Before bundling a provider:

- confirm GPL compatibility;
- add the provider license to `THIRD-PARTY-NOTICES.md`;
- include source package/version in docs;
- verify no trademark language implies official endorsement.

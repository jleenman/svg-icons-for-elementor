=== SVG Icons for Elementor ===
Contributors: jonathanleenman
Tags: elementor, icons, svg, lucide, icon picker
Requires at least: 6.5
Tested up to: 7.0
Requires PHP: 8.1
Stable tag: 0.1.5
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

The native SVG icon toolkit for Elementor. Adds modern inline SVG icon libraries to Elementor's Icon Picker, including Lucide, Heroicons, Tabler, Phosphor, and Carbon.

== Description ==

SVG Icons for Elementor adds modern SVG icon libraries to Elementor's native Icon Picker.

This is not another icon font pack. The plugin renders known bundled icons as safe inline SVG, with no CDN runtime and no arbitrary SVG output from user input.

Current provider:

* Lucide, generated locally from lucide-static.
* Heroicons Outline and Heroicons Solid, generated locally from @heroicons/react.
* Tabler, generated locally from @tabler/icons.
* Phosphor regular, generated locally from @phosphor-icons/core.
* Carbon, generated locally from @carbon/icons.

Features:

* Native Elementor Icon Picker integration.
* Inline SVG rendering.
* No icon fonts.
* No CDN runtime requests.
* currentColor support for Elementor color controls.
* Elementor size compatibility.
* Stroke width and absolute stroke width support for compatible Lucide, Heroicons Outline, and Tabler icons.
* Provider engine under the hood for future icon libraries.
* Safe fallback when Elementor is inactive.

This plugin is not affiliated with or endorsed by Elementor or the Lucide project.

== Installation ==

1. Upload the plugin ZIP through Plugins > Add New > Upload Plugin.
2. Activate SVG Icons for Elementor.
3. Open an Elementor page.
4. Use a widget with an Icon control.
5. Open the Icon Library and select the Lucide tab.

== Frequently Asked Questions ==

= Does this require Elementor Pro? =

No. Elementor Pro may be installed, but the plugin does not require it.

= Does this load icons from a CDN? =

No. The icon picker data and SVG manifests are bundled locally.

= Are arbitrary SVGs rendered from user input? =

No. Renderers only render keys that exist in generated provider manifests.

= Which icon providers are included? =

Bundled providers are Lucide, Heroicons Outline, Heroicons Solid, Tabler, Phosphor, and Carbon. The architecture is designed for future providers such as Remix, Fluent, Feather, and Radix.

= How do I change outline icon stroke width? =

For Elementor's standard Icon widget, choose a Lucide, Heroicons Outline, or Tabler icon, then open Style > Icon. Use the Stroke width slider. Lucide and Tabler default to 2px; Heroicons Outline defaults to 1.5px.

= What does Absolute stroke width do? =

It applies non-scaling stroke behavior to Lucide, Heroicons Outline, and Tabler SVGs so line weight remains more visually consistent when an icon is scaled. Heroicons Solid icons do not use stroke controls because they are filled shapes.

== Screenshots ==

1. SVG Icons for Elementor in the Elementor Icon Library.
2. Lucide provider tab and searchable icons.
3. Lucide icon selected in Elementor's Icon widget.
4. Stroke width control under Style > Icon.
5. Absolute stroke width toggle under Style > Icon.
6. Inline SVG icon rendered on the frontend.

== Changelog ==

= 0.1.5 =

* Rebrands the plugin to SVG Icons for Elementor.
* Adds provider registry architecture.
* Keeps Lucide as the first bundled provider.
* Adds Style > Icon stroke width slider.
* Adds Absolute stroke width toggle.
* Keeps rendering local and inline SVG based.

= 0.1.4 =

* Fixes initial render being affected by preview CSS masks.
* Adds outline-safe inline SVG styles.

= 0.1.0 =

* Initial development release.

== Upgrade Notice ==

= 0.1.5 =

Development release preparing for public submission under the svg-icons-for-elementor slug.

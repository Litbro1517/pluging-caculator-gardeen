=== GL Soil Calculator ===
Contributors: gardenlabellect
Tags: soil calculator, raised beds, gardening
Requires at least: 6.3
Tested up to: 6.8
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A lightweight, standalone raised-bed soil volume and cost calculator for US, Canadian, and UK visitors.

== Description ==

Add the calculator to any page or post with [gl_soil_calculator]. The calculation runs in the visitor's browser. The plugin does not set cookies, send visitor data, or make visitor-side API requests. CSS and JavaScript load only on pages containing the shortcode.

The calculator estimates volume, bag counts, weight (when configured), and editable bagged-versus-bulk costs for compost/topsoil blend, premium potting mix, and Mel's Mix. It supports US, Canada, and UK markets, ft/in and m/cm dimensions, settling allowance, a peat-free coir variation, configurable warnings, and shareable URL fragments.

Prices and weights are blank by default. Prices are labelled “Sample prices” until an administrator supplies a date, a source, and confirms that the prices were checked. Bag-size defaults and the 1:1:1 Mel's Mix ratio are examples and should be confirmed for your market and recipe.

== Installation ==

1. In WordPress, open Plugins > Add New Plugin > Upload Plugin.
2. Select gl-soil-calculator.zip, install it, and activate it.
3. Open Settings > Soil Calculator to enter locally checked prices, sources, dates, optional weights, alert links, and thresholds.
4. Add [gl_soil_calculator] to a page or post.

Optional shortcode attributes: [gl_soil_calculator market="us" units="ft"]. Market values are us, ca, uk; units values are ft, in, m, cm.

== Frequently Asked Questions ==

= Does the calculator save visitor information? =
No. Values stay in the browser and can be included in the share link fragment. No visitor record is written to WordPress.

= Are the default prices current? =
No prices are provided by default. They remain blank and are labelled as sample/unverified until an administrator adds and verifies them.

= Why is a weight unavailable? =
Weights depend on the material and moisture. Add an approximate pounds-per-cubic-foot value in the settings if you have a suitable source; otherwise the calculator shows a dash.

= How do I remove plugin settings? =
Uninstalling the plugin removes only the gl_soil_settings option.

== Changelog ==

= 1.0.0 =
* Initial release: calculator shortcode, local calculation engine, US/CA/UK settings, share links, estimates, warnings, and accessible responsive interface.

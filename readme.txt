=== Elemental Abilities ===
Contributors: webpressagency
Tags: rest-api, mcp, agent, theme, customizer
Requires at least: 6.6
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Plugin URI: https://webpress.agency/elemental-mcp

REST API for Elemental manifest themes. Pair with Elemental MCP; MCP clients use application passwords and the optional Node bridge.

== Description ==

Elemental Abilities exposes a secured REST surface (`elemental/v1`) for the Elemental manifest in themes like **Elemental MCP**. Use it from WP-CLI, custom scripts, or an MCP client to drive customizer state, import starter kits, apply vibes, and compose front pages.

The WordPress.org plugin zip includes PHP REST and the optional **Testimonials** block (`elemental-mcp/testimonials`) for Elemental themes. A Node MCP bridge for Cursor and similar tools lives in `mcp-server/` in the full source repository; clone or download that project to install the bridge. It is not required for normal WordPress use.

Requires an active Elemental theme that ships `elemental-theme.json` and the Elemental manifest API (for example, [Elemental MCP](https://wordpress.org/themes/elemental-mcp/)).

== Installation ==

1. Upload the plugin files to `/wp-content/plugins/elemental-abilities`, or install through the WordPress plugins screen.
2. Activate Elemental MCP (or another Elemental manifest theme) before or after activating this plugin.
3. Activate Elemental Abilities through the Plugins screen.
4. For agents: create a WordPress application password and point your client at `elemental/v1`.
5. For MCP in Cursor or similar: install the `mcp-server` package from the plugin source repository (not included in the wordpress.org zip).

== Frequently Asked Questions ==

= Does this work without Elemental MCP? =

No. The plugin detects the theme via `elemental_get_theme_manifest()`. Without an Elemental manifest theme, REST abilities stay unavailable and an admin notice is shown.

= Where is the MCP server? =

REST runs in WordPress when this plugin is active with an Elemental theme. The Model Context Protocol bridge is a Node package in `mcp-server/` in source control only. The wordpress.org download does not bundle Node dependencies; use the vendor GitHub or full plugin tree for MCP server files and see `package.json` there for build and run steps.

= Does activating this plugin start MCP automatically? =

No. PHP exposes REST endpoints. You configure an external MCP host or HTTP client with an application password. No Node runtime is required on the WordPress server unless you choose to run the bridge on your own machine.

== Changelog ==

= 1.0.0 =
* Initial release — REST control plane for Elemental MCP abilities.

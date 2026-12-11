=== Elemental Abilities ===
Contributors: webpressagency
Tags: rest-api, mcp, agent, theme, customizer
Requires at least: 6.6
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Plugin URI: https://webpress.agency/elemental-mcp

REST control plane for Elemental manifest themes. Pair with Elemental MCP; agents use application passwords and the WordPress MCP Adapter (recommended).

== Description ==

Elemental Abilities exposes a secured REST surface (`elemental/v1`) for the Elemental manifest in themes like **Elemental MCP**. Use it from WP-CLI, custom scripts, or AI clients to drive customizer state, import starter kits, apply vibes, and compose front pages.

**Connecting AI agents (standard, 2026):** Install the official [MCP Adapter](https://wordpress.org/plugins/mcp-adapter/) plugin on your site. It exposes the WordPress **Abilities API** over the Model Context Protocol at your site's `/wp-json/mcp/mcp-adapter-default-server` endpoint. Authenticate with a WordPress user and an application password. Elemental Abilities ships the Elemental-specific REST layer; as abilities are registered for MCP, they work alongside core and third-party tools on the same server.

**Direct REST:** You can also call `elemental/v1` over HTTPS with an application password without MCP.

The WordPress.org plugin zip includes PHP REST and the **Testimonials** block (`elemental-mcp/testimonials`) for Elemental themes. A legacy Node MCP bridge for local development lives in `mcp-server/` in the full source repository only. It is not bundled here and is not required when using MCP Adapter on the site.

Requires an active Elemental theme that ships `elemental-theme.json` and the Elemental manifest API (for example, [Elemental MCP](https://wordpress.org/themes/elemental-mcp/)).

== External services ==

This plugin does not call third-party services by default. Site administrators configure all integration via their own hosting and client tools.

== Installation ==

1. Install and activate an Elemental manifest theme (for example Elemental MCP when available).
2. Install **Elemental Abilities** from the Plugins screen.
3. For **MCP clients** (Cursor, Claude Desktop, etc.): install [MCP Adapter](https://wordpress.org/plugins/mcp-adapter/), create a WordPress **application password**, and point the client at `https://yoursite.example/wp-json/mcp/mcp-adapter-default-server` (use your real site URL from Settings → General).
4. For **direct HTTP/REST**: use the same application password against `https://yoursite.example/wp-json/elemental/v1/` routes documented in your theme manifest.

== Frequently Asked Questions ==

= Does this work without Elemental MCP? =

No. The plugin detects the theme via `elemental_get_theme_manifest()`. Without an Elemental manifest theme, Elemental REST stays unavailable and an admin notice is shown.

= Where is the MCP server? =

On self-hosted WordPress, use the official **MCP Adapter** plugin. It is the supported MCP server and transport for WordPress abilities. Elemental Abilities adds Elemental manifest operations via `elemental/v1` REST; it does not replace MCP Adapter.

= Do I need the Node mcp-server package? =

No for production. MCP Adapter on your site is the standard path. The Node package in the developer repository is optional for older local experiments and is not included in the wordpress.org download.

= Does activating this plugin start MCP automatically? =

You must install and activate **MCP Adapter** separately for MCP. Elemental Abilities activates the Elemental REST API when an Elemental theme is active.

== Changelog ==

= 1.0.1 =
* Readme: MCP Adapter as the standard agent connection path; Tested up to 7.2; clarify REST vs legacy Node bridge.

= 1.0.0 =
* Initial release — REST control plane for Elemental MCP abilities.
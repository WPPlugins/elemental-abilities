=== Elemental Abilities ===
Contributors: webpressagency
Tags: rest-api, mcp, agent, theme, customizer
Requires at least: 6.6
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Plugin URI: https://webpress.agency/elemental-mcp

REST and MCP tools for Elemental manifest themes. Pair with MCP Adapter and the Elemental MCP theme.

== Description ==

Elemental Abilities exposes a secured REST surface (`elemental/v1`) for the Elemental manifest in themes like **Elemental MCP**. Use it from WP-CLI, custom scripts, or AI clients to drive customizer state, import starter kits, apply vibes, and compose front pages.

**Connecting AI agents (standard, 2026):** Install the official [MCP Adapter](https://wordpress.org/plugins/mcp-adapter/) plugin on your site (requires WordPress 6.9+). It exposes the WordPress **Abilities API** over the Model Context Protocol at your site's `/wp-json/mcp/mcp-adapter-default-server` endpoint. Authenticate with a WordPress user and an application password. Elemental Abilities registers Elemental manifest tools with `meta.mcp.public` so they appear on MCP Adapter alongside core abilities. Direct `elemental/v1` REST remains available on WordPress 6.6+.

**Direct REST:** You can also call `elemental/v1` over HTTPS with an application password without MCP.

Requires an active Elemental theme that ships `elemental-theme.json` and the Elemental manifest API (for example, [Elemental MCP](https://wordpress.org/themes/elemental-mcp/)).

== Registered abilities ==

With **MCP Adapter** on WordPress 6.9+, the IDs below are registered on the Abilities API (`meta.mcp.public`) and appear as MCP tools. The same operations are available over `elemental/v1` REST with an application password.

= Read (discover and audit) =

* `elemental/get-theme-schema`: manifest, slots, and runtime state
* `elemental/list-presets`: design presets and active preset
* `elemental/list-vibes`: built-in and agent vibes
* `elemental/list-starter-kits`: importable kits
* `elemental/list-recipes`: front-page composition recipes
* `elemental/list-patterns`: block patterns (optional category, role, or search)
* `elemental/list-template-parts`: header, footer, and hero parts
* `elemental/site-readiness`: pre-launch checklist
* `elemental/get-site-identity`: title, tagline, logo, favicon
* `elemental/list-page-images`: images referenced in page content
* `elemental/list-featured-images`: missing thumbnails (posts, products, terms)
* `elemental/list-products`: WooCommerce catalog
* `elemental/list-posts`: blog posts
* `elemental/list-categories`: post or product categories

= Write (build and ship) =

* `elemental/apply-preset`: apply a preset
* `elemental/spawn-preset`: save an agent preset
* `elemental/spawn-vibe` / `elemental/apply-vibe`: fork or apply a vibe
* `elemental/set-customizer`: whitelisted theme_mod fields
* `elemental/set-site-identity`: branding and logo or favicon
* `elemental/sideload-media`: upload from URL or base64
* `elemental/generate-image`: prompt to media (requires `elemental_generate_image()` or `elemental_abilities_generate_image` hook)
* `elemental/replace-page-images`: swap images in page content
* `elemental/replace-featured-images`: batch featured images
* `elemental/create-products` / `elemental/create-posts` / `elemental/create-categories`: demo content
* `elemental/set-template-part`: activate a part in a slot
* `elemental/import-starter-kit`: pages, menus, and demo content
* `elemental/compose-front-page`: recipe or pattern stack on home
* `elemental/compose-page`: any page from patterns
* `elemental/create-site`: one-shot niche or brief plus vibe
* `elemental/seed-kit-footer`: footer widgets after kit import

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

= Does activating this plugin start MCP automatically? =

You must install and activate **MCP Adapter** separately for MCP. Elemental Abilities activates the Elemental REST API when an Elemental theme is active.

== Changelog ==

= 1.0.2 =
* Readme: catalog of registered MCP / REST ability IDs.
* Plugin directory short description trimmed to the 150-character limit.
* Register full Elemental product sheet on the WordPress Abilities API for MCP Adapter (`meta.mcp.public`): 14 read + 19 write tools matching the Elemental MCP pattern catalog, plus `elemental/seed-kit-footer` and `POST elemental/v1/media/generate` (hook `elemental_abilities_generate_image` or theme `elemental_generate_image()`). Vault Pro abilities (child theme, Elementor kit, Brandify) remain theme or extension hooks when those ship server-side.

= 1.0.1 =
* Readme: MCP Adapter as the standard agent connection path; Tested up to 7.2; clarify REST vs legacy Node bridge.

= 1.0.0 =
* Initial release: REST control plane for Elemental MCP abilities.
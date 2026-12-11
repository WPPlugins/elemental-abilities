<?php
/**
 * WordPress Abilities API registrations for MCP Adapter.
 *
 * @package Elemental_Abilities
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers Elemental manifest operations as wp_register_ability() tools.
 */
class Elemental_Abilities_WP_Abilities {

	/**
	 * Hook category + ability registration.
	 */
	public static function init() {
		if ( ! function_exists( 'wp_register_ability' ) ) {
			return;
		}

		add_action( 'wp_abilities_api_categories_init', array( __CLASS__, 'register_category' ) );
		add_action( 'wp_abilities_api_init', array( __CLASS__, 'register_abilities' ) );
	}

	/**
	 * Register the elemental ability category.
	 */
	public static function register_category() {
		if ( ! function_exists( 'wp_register_ability_category' ) ) {
			return;
		}

		wp_register_ability_category(
			'elemental',
			array(
				'label'       => __( 'Elemental', 'elemental-abilities' ),
				'description' => __( 'Elemental manifest theme operations (presets, vibes, kits, slots).', 'elemental-abilities' ),
			)
		);
	}

	/**
	 * Register MCP-visible abilities (parity with elemental/v1 REST + product sheet).
	 */
	public static function register_abilities() {
		self::register_read(
			'elemental/get-theme-schema',
			__( 'Get theme schema', 'elemental-abilities' ),
			__( 'Return the Elemental manifest plus active slot and runtime state.', 'elemental-abilities' ),
			array( __CLASS__, 'execute_get_theme_schema' )
		);

		self::register_read(
			'elemental/list-presets',
			__( 'List presets', 'elemental-abilities' ),
			__( 'List design presets and the active preset.', 'elemental-abilities' ),
			array( 'Elemental_Abilities_REST_API', 'list_presets' )
		);

		self::register_read(
			'elemental/list-vibes',
			__( 'List vibes', 'elemental-abilities' ),
			__( 'List built-in and agent vibes with token fields.', 'elemental-abilities' ),
			array( 'Elemental_Abilities_REST_API', 'list_vibes' )
		);

		self::register_read(
			'elemental/list-starter-kits',
			__( 'List starter kits', 'elemental-abilities' ),
			__( 'List importable starter kits for the active Elemental theme.', 'elemental-abilities' ),
			array( 'Elemental_Abilities_REST_API', 'list_starter_kits' )
		);

		self::register_read(
			'elemental/list-recipes',
			__( 'List front-page recipes', 'elemental-abilities' ),
			__( 'List front-page composition recipes.', 'elemental-abilities' ),
			array( 'Elemental_Abilities_REST_API', 'list_recipes' )
		);

		self::register_read(
			'elemental/list-template-parts',
			__( 'List template parts', 'elemental-abilities' ),
			__( 'List swappable header, footer, and hero template parts and slot state.', 'elemental-abilities' ),
			array( 'Elemental_Abilities_REST_API', 'list_template_parts' )
		);

		self::register_read(
			'elemental/site-readiness',
			__( 'Site readiness', 'elemental-abilities' ),
			__( 'Pre-launch checklist report for the current site.', 'elemental-abilities' ),
			array( 'Elemental_Abilities_REST_API', 'site_readiness' )
		);

		self::register_read(
			'elemental/get-site-identity',
			__( 'Get site identity', 'elemental-abilities' ),
			__( 'Return site title, tagline, logo, and favicon state.', 'elemental-abilities' ),
			array( 'Elemental_Abilities_REST_API', 'get_site_identity' )
		);

		self::register_read(
			'elemental/list-page-images',
			__( 'List page images', 'elemental-abilities' ),
			__( 'List demo or external images referenced in page block content.', 'elemental-abilities' ),
			array( 'Elemental_Abilities_REST_API', 'list_page_images' ),
			array(
				'type'       => 'object',
				'properties' => array(
					'page_id'       => array(
						'type'        => 'integer',
						'description' => __( 'Page ID (0 for front page).', 'elemental-abilities' ),
					),
					'external_only' => array(
						'type'        => 'boolean',
						'description' => __( 'Only list non-library URLs.', 'elemental-abilities' ),
					),
				),
			),
			array( 'Elemental_Abilities_REST_API', 'can_manage_page_images' )
		);

		self::register_read(
			'elemental/list-featured-images',
			__( 'List featured images', 'elemental-abilities' ),
			__( 'List posts, products, or categories missing featured thumbnails.', 'elemental-abilities' ),
			array( 'Elemental_Abilities_REST_API', 'list_featured_images' ),
			array(
				'type'       => 'object',
				'properties' => array(
					'entity_type'  => array(
						'type'        => 'string',
						'description' => __( 'product, post, category, or product_cat.', 'elemental-abilities' ),
					),
					'missing_only' => array( 'type' => 'boolean' ),
					'demo_only'    => array( 'type' => 'boolean' ),
				),
			),
			static function ( $input ) {
				return Elemental_Abilities_REST_API::ability_permission_from_input(
					array( 'Elemental_Abilities_REST_API', 'can_manage_featured_images' ),
					$input
				);
			}
		);

		self::register_read(
			'elemental/list-products',
			__( 'List products', 'elemental-abilities' ),
			__( 'List WooCommerce products (demo catalog when configured).', 'elemental-abilities' ),
			array( 'Elemental_Abilities_REST_API', 'list_products' ),
			array(
				'type'       => 'object',
				'properties' => array(
					'demo_only' => array( 'type' => 'boolean' ),
					'limit'     => array( 'type' => 'integer' ),
					'search'    => array( 'type' => 'string' ),
				),
			),
			array( 'Elemental_Abilities_REST_API', 'can_manage_products' )
		);

		self::register_read(
			'elemental/list-posts',
			__( 'List posts', 'elemental-abilities' ),
			__( 'List blog posts.', 'elemental-abilities' ),
			array( 'Elemental_Abilities_REST_API', 'list_posts' ),
			array(
				'type'       => 'object',
				'properties' => array(
					'demo_only' => array( 'type' => 'boolean' ),
					'limit'     => array( 'type' => 'integer' ),
					'search'    => array( 'type' => 'string' ),
				),
			),
			array( 'Elemental_Abilities_REST_API', 'can_manage_posts' )
		);

		self::register_read(
			'elemental/list-categories',
			__( 'List categories', 'elemental-abilities' ),
			__( 'List post or product categories.', 'elemental-abilities' ),
			array( 'Elemental_Abilities_REST_API', 'list_categories' ),
			array(
				'type'       => 'object',
				'properties' => array(
					'taxonomy'     => array(
						'type'        => 'string',
						'description' => __( 'category or product_cat.', 'elemental-abilities' ),
					),
					'missing_only' => array( 'type' => 'boolean' ),
					'search'       => array( 'type' => 'string' ),
				),
			),
			static function ( $input ) {
				return Elemental_Abilities_REST_API::ability_permission_from_input(
					array( 'Elemental_Abilities_REST_API', 'can_manage_categories' ),
					$input
				);
			}
		);

		wp_register_ability(
			'elemental/list-patterns',
			array(
				'label'               => __( 'List block patterns', 'elemental-abilities' ),
				'description'         => __( 'List block patterns with optional category, role, or search filters.', 'elemental-abilities' ),
				'category'            => 'elemental',
				'permission_callback' => array( 'Elemental_Abilities_REST_API', 'can_manage_theme' ),
				'input_schema'        => array(
					'type'       => 'object',
					'properties' => array(
						'category' => array(
							'type'        => 'string',
							'description' => __( 'Pattern category slug.', 'elemental-abilities' ),
						),
						'role'     => array(
							'type'        => 'string',
							'description' => __( 'Pattern role slug.', 'elemental-abilities' ),
						),
						'search'   => array(
							'type'        => 'string',
							'description' => __( 'Search string.', 'elemental-abilities' ),
						),
					),
				),
				'execute_callback'    => static function ( $input ) {
					return Elemental_Abilities_REST_API::invoke_rest_callback(
						array( 'Elemental_Abilities_REST_API', 'list_patterns' ),
						is_array( $input ) ? $input : array()
					);
				},
				'meta'                => self::mcp_meta( true ),
			)
		);

		self::register_write(
			'elemental/apply-preset',
			__( 'Apply preset', 'elemental-abilities' ),
			__( 'Apply a design preset token map and slot defaults.', 'elemental-abilities' ),
			array(
				'type'       => 'object',
				'properties' => array(
					'preset' => array(
						'type'        => 'string',
						'description' => __( 'Preset id to apply.', 'elemental-abilities' ),
					),
				),
				'required'   => array( 'preset' ),
			),
			array( 'Elemental_Abilities_REST_API', 'apply_preset' )
		);

		self::register_write(
			'elemental/apply-vibe',
			__( 'Apply vibe', 'elemental-abilities' ),
			__( 'Apply a vibe id to the active Elemental theme.', 'elemental-abilities' ),
			array(
				'type'       => 'object',
				'properties' => array(
					'vibe' => array(
						'type'        => 'string',
						'description' => __( 'Vibe id to apply.', 'elemental-abilities' ),
					),
				),
				'required'   => array( 'vibe' ),
			),
			array( 'Elemental_Abilities_REST_API', 'apply_vibe' )
		);

		self::register_write(
			'elemental/spawn-vibe',
			__( 'Spawn vibe', 'elemental-abilities' ),
			__( 'Fork a base vibe, optionally save as agent vibe and apply.', 'elemental-abilities' ),
			array(
				'type'       => 'object',
				'properties' => array(
					'label'       => array( 'type' => 'string' ),
					'id'          => array( 'type' => 'string' ),
					'description' => array( 'type' => 'string' ),
					'mood'        => array( 'type' => 'string' ),
					'base'        => array( 'type' => 'string' ),
					'tokens'      => array( 'type' => 'object' ),
					'slots'       => array( 'type' => 'object' ),
					'apply'       => array( 'type' => 'boolean' ),
				),
				'required'   => array( 'label' ),
			),
			array( 'Elemental_Abilities_REST_API', 'spawn_vibe' )
		);

		self::register_write(
			'elemental/spawn-preset',
			__( 'Spawn preset', 'elemental-abilities' ),
			__( 'Save an agent design preset from tokens and optional vibe.', 'elemental-abilities' ),
			array(
				'type'       => 'object',
				'properties' => array(
					'label'       => array( 'type' => 'string' ),
					'id'          => array( 'type' => 'string' ),
					'description' => array( 'type' => 'string' ),
					'base'        => array( 'type' => 'string' ),
					'vibe'        => array( 'type' => 'string' ),
					'tokens'      => array( 'type' => 'object' ),
					'slots'       => array( 'type' => 'object' ),
					'apply'       => array( 'type' => 'boolean' ),
				),
				'required'   => array( 'label' ),
			),
			array( 'Elemental_Abilities_REST_API', 'spawn_preset' )
		);

		self::register_write(
			'elemental/set-customizer',
			__( 'Set customizer', 'elemental-abilities' ),
			__( 'Set whitelisted Elemental theme_mod fields.', 'elemental-abilities' ),
			array(
				'type'       => 'object',
				'properties' => array(
					'fields' => array(
						'type'        => 'object',
						'description' => __( 'Map of theme_mod keys to values.', 'elemental-abilities' ),
					),
				),
				'required'   => array( 'fields' ),
			),
			array( 'Elemental_Abilities_REST_API', 'set_customizer' )
		);

		self::register_write(
			'elemental/set-site-identity',
			__( 'Set site identity', 'elemental-abilities' ),
			__( 'Update site title, tagline, custom logo, and site icon (attachment id or media payload).', 'elemental-abilities' ),
			array(
				'type'       => 'object',
				'properties' => array(
					'title'       => array( 'type' => 'string' ),
					'tagline'     => array( 'type' => 'string' ),
					'custom_logo' => array(
						'description' => __( 'Attachment id or { url, base64, filename, attachment_id, alt, title }.', 'elemental-abilities' ),
					),
					'site_icon'   => array(
						'description' => __( 'Attachment id or media payload object.', 'elemental-abilities' ),
					),
				),
			),
			array( 'Elemental_Abilities_REST_API', 'set_site_identity' )
		);

		self::register_write(
			'elemental/sideload-media',
			__( 'Sideload media', 'elemental-abilities' ),
			__( 'Upload an image to the Media Library from url or base64.', 'elemental-abilities' ),
			array(
				'type'       => 'object',
				'properties' => array(
					'url'           => array( 'type' => 'string' ),
					'base64'        => array( 'type' => 'string' ),
					'filename'      => array( 'type' => 'string' ),
					'title'         => array( 'type' => 'string' ),
					'alt'           => array( 'type' => 'string' ),
					'attachment_id' => array( 'type' => 'integer' ),
				),
			),
			array( 'Elemental_Abilities_REST_API', 'sideload_media' ),
			array( 'Elemental_Abilities_REST_API', 'can_sideload_media' )
		);

		self::register_write(
			'elemental/generate-image',
			__( 'Generate image', 'elemental-abilities' ),
			__( 'Generate an image from a prompt and optionally upload to the Media Library (requires server hook or theme support).', 'elemental-abilities' ),
			array(
				'type'       => 'object',
				'properties' => array(
					'prompt'        => array( 'type' => 'string' ),
					'model'         => array( 'type' => 'string' ),
					'aspect_ratio'  => array( 'type' => 'string' ),
					'title'         => array( 'type' => 'string' ),
					'alt'           => array( 'type' => 'string' ),
					'filename'      => array( 'type' => 'string' ),
					'upload'        => array( 'type' => 'boolean' ),
				),
				'required'   => array( 'prompt' ),
			),
			array( 'Elemental_Abilities_REST_API', 'generate_image' ),
			array( 'Elemental_Abilities_REST_API', 'can_sideload_media' )
		);

		self::register_write(
			'elemental/replace-page-images',
			__( 'Replace page images', 'elemental-abilities' ),
			__( 'Replace demo images in page block content with library attachments or sideloaded media.', 'elemental-abilities' ),
			array(
				'type'       => 'object',
				'properties' => array(
					'page_id'       => array( 'type' => 'integer' ),
					'external_only' => array( 'type' => 'boolean' ),
					'images'        => array( 'type' => 'array' ),
					'slots'         => array( 'type' => 'object' ),
				),
			),
			array( 'Elemental_Abilities_REST_API', 'replace_page_images' ),
			array( 'Elemental_Abilities_REST_API', 'can_manage_page_images' )
		);

		self::register_write(
			'elemental/replace-featured-images',
			__( 'Replace featured images', 'elemental-abilities' ),
			__( 'Batch assign featured images for products, posts, or categories.', 'elemental-abilities' ),
			array(
				'type'       => 'object',
				'properties' => array(
					'entity_type'  => array( 'type' => 'string' ),
					'missing_only' => array( 'type' => 'boolean' ),
					'demo_only'    => array( 'type' => 'boolean' ),
					'images'       => array( 'type' => 'array' ),
					'slots'        => array( 'type' => 'object' ),
					'assignments'  => array( 'type' => 'array' ),
				),
			),
			array( 'Elemental_Abilities_REST_API', 'replace_featured_images' ),
			static function ( $input ) {
				return Elemental_Abilities_REST_API::ability_permission_from_input(
					array( 'Elemental_Abilities_REST_API', 'can_manage_featured_images' ),
					$input
				);
			}
		);

		self::register_write(
			'elemental/create-products',
			__( 'Create products', 'elemental-abilities' ),
			__( 'Create one or more WooCommerce simple products.', 'elemental-abilities' ),
			array(
				'type'       => 'object',
				'properties' => array(
					'products' => array(
						'type'        => 'array',
						'description' => __( 'Product objects (name, price, etc.).', 'elemental-abilities' ),
					),
					'demo'     => array( 'type' => 'boolean' ),
				),
				'required'   => array( 'products' ),
			),
			array( 'Elemental_Abilities_REST_API', 'create_products' ),
			array( 'Elemental_Abilities_REST_API', 'can_manage_products' )
		);

		self::register_write(
			'elemental/create-posts',
			__( 'Create posts', 'elemental-abilities' ),
			__( 'Create blog posts (optionally demo-flagged).', 'elemental-abilities' ),
			array(
				'type'       => 'object',
				'properties' => array(
					'posts' => array( 'type' => 'array' ),
					'demo'  => array( 'type' => 'boolean' ),
				),
				'required'   => array( 'posts' ),
			),
			array( 'Elemental_Abilities_REST_API', 'create_posts' ),
			array( 'Elemental_Abilities_REST_API', 'can_manage_posts' )
		);

		self::register_write(
			'elemental/create-categories',
			__( 'Create categories', 'elemental-abilities' ),
			__( 'Create post or product categories with optional thumbnails.', 'elemental-abilities' ),
			array(
				'type'       => 'object',
				'properties' => array(
					'taxonomy'   => array( 'type' => 'string' ),
					'categories' => array( 'type' => 'array' ),
				),
				'required'   => array( 'categories' ),
			),
			array( 'Elemental_Abilities_REST_API', 'create_categories' ),
			static function ( $input ) {
				return Elemental_Abilities_REST_API::ability_permission_from_input(
					array( 'Elemental_Abilities_REST_API', 'can_manage_categories' ),
					$input
				);
			}
		);

		self::register_write(
			'elemental/set-template-part',
			__( 'Set template part', 'elemental-abilities' ),
			__( 'Activate a template part in a manifest slot (header, footer, etc.).', 'elemental-abilities' ),
			array(
				'type'       => 'object',
				'properties' => array(
					'slot' => array(
						'type'        => 'string',
						'description' => __( 'Slot id, e.g. header.', 'elemental-abilities' ),
					),
					'part' => array(
						'type'        => 'string',
						'description' => __( 'Template part id.', 'elemental-abilities' ),
					),
				),
				'required'   => array( 'slot', 'part' ),
			),
			array( 'Elemental_Abilities_REST_API', 'set_slot' )
		);

		self::register_write(
			'elemental/import-starter-kit',
			__( 'Import starter kit', 'elemental-abilities' ),
			__( 'Import pages, menus, and demo content from a starter kit.', 'elemental-abilities' ),
			array(
				'type'       => 'object',
				'properties' => array(
					'kit'       => array(
						'type'        => 'string',
						'description' => __( 'Starter kit id.', 'elemental-abilities' ),
					),
					'force'     => array(
						'type'        => 'boolean',
						'description' => __( 'Overwrite existing kit content.', 'elemental-abilities' ),
					),
					'set_front' => array(
						'type'        => 'boolean',
						'description' => __( 'Set imported front page as site front page.', 'elemental-abilities' ),
					),
				),
				'required'   => array( 'kit' ),
			),
			array( 'Elemental_Abilities_REST_API', 'import_starter_kit' ),
			array( 'Elemental_Abilities_REST_API', 'can_manage_theme' )
		);

		self::register_write(
			'elemental/compose-front-page',
			__( 'Compose front page', 'elemental-abilities' ),
			__( 'Apply a front-page recipe or pattern stack.', 'elemental-abilities' ),
			array(
				'type'       => 'object',
				'properties' => array(
					'recipe'    => array(
						'type'        => 'string',
						'description' => __( 'Recipe id.', 'elemental-abilities' ),
					),
					'patterns'  => array(
						'type'        => 'array',
						'items'       => array( 'type' => 'string' ),
						'description' => __( 'Pattern slugs in order.', 'elemental-abilities' ),
					),
					'page_id'   => array(
						'type'        => 'integer',
						'description' => __( 'Target page ID (0 for new).', 'elemental-abilities' ),
					),
					'set_front' => array(
						'type'        => 'boolean',
						'description' => __( 'Set this page as the site front page.', 'elemental-abilities' ),
					),
				),
			),
			array( 'Elemental_Abilities_REST_API', 'compose_front_page' ),
			array( 'Elemental_Abilities_REST_API', 'can_compose_pages' )
		);

		self::register_write(
			'elemental/compose-page',
			__( 'Compose page', 'elemental-abilities' ),
			__( 'Build or update any page from an ordered list of block patterns.', 'elemental-abilities' ),
			array(
				'type'       => 'object',
				'properties' => array(
					'patterns'  => array(
						'type'        => 'array',
						'items'       => array( 'type' => 'string' ),
						'description' => __( 'Pattern slugs in order.', 'elemental-abilities' ),
					),
					'title'     => array( 'type' => 'string' ),
					'slug'      => array( 'type' => 'string' ),
					'page_id'   => array( 'type' => 'integer' ),
					'status'    => array( 'type' => 'string' ),
					'set_front' => array( 'type' => 'boolean' ),
				),
				'required'   => array( 'patterns' ),
			),
			array( 'Elemental_Abilities_REST_API', 'compose_page' ),
			array( 'Elemental_Abilities_REST_API', 'can_compose_pages' )
		);

		self::register_write(
			'elemental/create-site',
			__( 'Create site', 'elemental-abilities' ),
			__( 'One-shot site build from niche id or natural-language brief plus optional vibe.', 'elemental-abilities' ),
			array(
				'type'       => 'object',
				'properties' => array(
					'niche' => array( 'type' => 'string' ),
					'brief' => array( 'type' => 'string' ),
					'vibe'  => array( 'type' => 'string' ),
					'label' => array( 'type' => 'string' ),
					'title' => array( 'type' => 'string' ),
					'force' => array( 'type' => 'boolean' ),
				),
			),
			array( 'Elemental_Abilities_REST_API', 'create_site' )
		);

		self::register_write(
			'elemental/seed-kit-footer',
			__( 'Seed kit footer', 'elemental-abilities' ),
			__( 'Seed footer widgets for an imported starter kit.', 'elemental-abilities' ),
			array(
				'type'       => 'object',
				'properties' => array(
					'kit'   => array( 'type' => 'string' ),
					'force' => array( 'type' => 'boolean' ),
				),
			),
			array( 'Elemental_Abilities_REST_API', 'seed_kit_footer' )
		);
	}

	/**
	 * @param string               $name Ability id.
	 * @param string               $label Label.
	 * @param string               $description Description.
	 * @param callable             $callback REST handler.
	 * @param array<string, mixed>|null $input_schema Optional JSON schema.
	 * @param callable|string|null $permission Permission callback.
	 */
	private static function register_read( $name, $label, $description, $callback, $input_schema = null, $permission = null ) {
		if ( null === $permission ) {
			$permission = array( 'Elemental_Abilities_REST_API', 'can_manage_theme' );
		}

		$args = array(
			'label'               => $label,
			'description'         => $description,
			'category'            => 'elemental',
			'permission_callback' => $permission,
			'meta'                => self::mcp_meta( true ),
		);

		if ( is_array( $input_schema ) ) {
			$args['input_schema']     = $input_schema;
			$args['execute_callback'] = static function ( $input ) use ( $callback ) {
				return Elemental_Abilities_REST_API::invoke_rest_callback(
					$callback,
					is_array( $input ) ? $input : array()
				);
			};
		} else {
			$args['execute_callback'] = static function () use ( $callback ) {
				return Elemental_Abilities_REST_API::invoke_rest_callback( $callback, array() );
			};
		}

		wp_register_ability( $name, $args );
	}

	/**
	 * @param string          $name Ability id.
	 * @param string          $label Label.
	 * @param string          $description Description.
	 * @param array           $input_schema JSON schema object.
	 * @param callable        $callback Callback that accepts WP_REST_Request.
	 * @param callable|string $permission Permission callback.
	 */
	private static function register_write( $name, $label, $description, $input_schema, $callback, $permission = null ) {
		if ( null === $permission ) {
			$permission = array( 'Elemental_Abilities_REST_API', 'can_manage_theme' );
		}

		wp_register_ability(
			$name,
			array(
				'label'               => $label,
				'description'         => $description,
				'category'            => 'elemental',
				'permission_callback' => $permission,
				'input_schema'        => $input_schema,
				'execute_callback'    => static function ( $input ) use ( $callback ) {
					return Elemental_Abilities_REST_API::invoke_rest_callback(
						$callback,
						is_array( $input ) ? $input : array()
					);
				},
				'meta'                => self::mcp_meta( false ),
			)
		);
	}

	/**
	 * MCP exposure defaults for Elemental abilities.
	 *
	 * @param bool $readonly Whether the ability is read-only.
	 * @return array<string, mixed>
	 */
	private static function mcp_meta( $readonly ) {
		return array(
			'mcp'         => array(
				'public' => true,
				'type'   => 'tool',
			),
			'annotations' => array(
				'readonly'    => (bool) $readonly,
				'destructive' => ! $readonly,
			),
		);
	}

	/**
	 * GET theme schema ability (manifest API).
	 *
	 * @return array<string, mixed>|WP_Error
	 */
	public static function execute_get_theme_schema() {
		return Elemental_Abilities_REST_API::invoke_rest_callback(
			array( 'Elemental_Abilities_REST_API', 'get_theme_schema' ),
			array()
		);
	}
}
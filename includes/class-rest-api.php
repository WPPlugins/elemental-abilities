<?php
/**
 * Elemental Abilities REST API.
 *
 * @package Elemental_Abilities
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers elemental/v1 routes declared in elemental-theme.json.
 */
class Elemental_Abilities_REST_API {

	/**
	 * Hook REST registration.
	 */
	public static function init() {
		add_action( 'rest_api_init', array( __CLASS__, 'register_routes' ) );
	}

	/**
	 * Whether Elemental theme APIs are available.
	 *
	 * @return bool
	 */
	public static function theme_ready() {
		return function_exists( 'elemental_abilities_theme_ready' )
			? elemental_abilities_theme_ready()
			: function_exists( 'elemental_get_theme_manifest' );
	}

	/**
	 * Permission for write abilities.
	 *
	 * @return bool
	 */
	public static function can_manage_theme() {
		return current_user_can( 'edit_theme_options' );
	}

	/**
	 * Media sideload / generate permission.
	 *
	 * @return bool
	 */
	public static function can_sideload_media() {
		return current_user_can( 'upload_files' ) && current_user_can( 'edit_theme_options' );
	}

	/**
	 * Compose arbitrary pages permission.
	 *
	 * @return bool
	 */
	public static function can_compose_pages() {
		return current_user_can( 'edit_pages' );
	}

	/**
	 * Page image list/replace permission.
	 *
	 * @return bool
	 */
	public static function can_manage_page_images() {
		return current_user_can( 'edit_pages' );
	}

	/**
	 * Permission helper for abilities that mirror request-aware REST checks.
	 *
	 * @param callable        $callback REST permission method.
	 * @param mixed           $input    Ability input.
	 * @return bool
	 */
	public static function ability_permission_from_input( $callback, $input ) {
		$request = new WP_REST_Request();
		if ( is_array( $input ) ) {
			foreach ( $input as $key => $value ) {
				$request->set_param( $key, $value );
			}
		}

		return (bool) call_user_func( $callback, $request );
	}

	/**
	 * Register routes.
	 */
	public static function register_routes() {
		register_rest_route(
			'elemental/v1',
			'/presets',
			array(
				'methods'             => 'GET',
				'callback'            => array( __CLASS__, 'list_presets' ),
				'permission_callback' => array( __CLASS__, 'can_manage_theme' ),
			)
		);

		register_rest_route(
			'elemental/v1',
			'/patterns',
			array(
				'methods'             => 'GET',
				'callback'            => array( __CLASS__, 'list_patterns' ),
				'permission_callback' => array( __CLASS__, 'can_manage_theme' ),
			)
		);

		register_rest_route(
			'elemental/v1',
			'/compose-page',
			array(
				'methods'             => 'POST',
				'callback'            => array( __CLASS__, 'compose_page' ),
				'permission_callback' => static function () {
					return current_user_can( 'edit_pages' );
				},
			)
		);

		register_rest_route(
			'elemental/v1',
			'/customizer',
			array(
				'methods'             => 'POST',
				'callback'            => array( __CLASS__, 'set_customizer' ),
				'permission_callback' => array( __CLASS__, 'can_manage_theme' ),
			)
		);

		register_rest_route(
			'elemental/v1',
			'/preset/spawn',
			array(
				'methods'             => 'POST',
				'callback'            => array( __CLASS__, 'spawn_preset' ),
				'permission_callback' => array( __CLASS__, 'can_manage_theme' ),
			)
		);

		register_rest_route(
			'elemental/v1',
			'/vibes',
			array(
				'methods'             => 'GET',
				'callback'            => array( __CLASS__, 'list_vibes' ),
				'permission_callback' => array( __CLASS__, 'can_manage_theme' ),
			)
		);

		register_rest_route(
			'elemental/v1',
			'/vibe/spawn',
			array(
				'methods'             => 'POST',
				'callback'            => array( __CLASS__, 'spawn_vibe' ),
				'permission_callback' => array( __CLASS__, 'can_manage_theme' ),
			)
		);

		register_rest_route(
			'elemental/v1',
			'/vibe/apply',
			array(
				'methods'             => 'POST',
				'callback'            => array( __CLASS__, 'apply_vibe' ),
				'permission_callback' => array( __CLASS__, 'can_manage_theme' ),
			)
		);

		register_rest_route(
			'elemental/v1',
			'/preset/apply',
			array(
				'methods'             => 'POST',
				'callback'            => array( __CLASS__, 'apply_preset' ),
				'permission_callback' => array( __CLASS__, 'can_manage_theme' ),
			)
		);

		register_rest_route(
			'elemental/v1',
			'/slot',
			array(
				'methods'             => 'POST',
				'callback'            => array( __CLASS__, 'set_slot' ),
				'permission_callback' => array( __CLASS__, 'can_manage_theme' ),
			)
		);

		register_rest_route(
			'elemental/v1',
			'/compose-front-page',
			array(
				'methods'             => 'POST',
				'callback'            => array( __CLASS__, 'compose_front_page' ),
				'permission_callback' => static function () {
					return current_user_can( 'edit_pages' );
				},
			)
		);

		register_rest_route(
			'elemental/v1',
			'/recipes',
			array(
				'methods'             => 'GET',
				'callback'            => array( __CLASS__, 'list_recipes' ),
				'permission_callback' => array( __CLASS__, 'can_manage_theme' ),
			)
		);

		register_rest_route(
			'elemental/v1',
			'/site-readiness',
			array(
				'methods'             => 'GET',
				'callback'            => array( __CLASS__, 'site_readiness' ),
				'permission_callback' => array( __CLASS__, 'can_manage_theme' ),
			)
		);

		register_rest_route(
			'elemental/v1',
			'/starter-kits',
			array(
				'methods'             => 'GET',
				'callback'            => array( __CLASS__, 'list_starter_kits' ),
				'permission_callback' => array( __CLASS__, 'can_manage_theme' ),
			)
		);

		register_rest_route(
			'elemental/v1',
			'/create-site',
			array(
				'methods'             => 'POST',
				'callback'            => array( __CLASS__, 'create_site' ),
				'permission_callback' => array( __CLASS__, 'can_manage_theme' ),
			)
		);

		register_rest_route(
			'elemental/v1',
			'/import-starter-kit',
			array(
				'methods'             => 'POST',
				'callback'            => array( __CLASS__, 'import_starter_kit' ),
				'permission_callback' => array( __CLASS__, 'can_manage_theme' ),
			)
		);

		register_rest_route(
			'elemental/v1',
			'/seed-kit-footer',
			array(
				'methods'             => 'POST',
				'callback'            => array( __CLASS__, 'seed_kit_footer' ),
				'permission_callback' => array( __CLASS__, 'can_manage_theme' ),
			)
		);

		register_rest_route(
			'elemental/v1',
			'/site-identity',
			array(
				array(
					'methods'             => 'GET',
					'callback'            => array( __CLASS__, 'get_site_identity' ),
					'permission_callback' => array( __CLASS__, 'can_manage_theme' ),
				),
				array(
					'methods'             => 'POST',
					'callback'            => array( __CLASS__, 'set_site_identity' ),
					'permission_callback' => array( __CLASS__, 'can_manage_theme' ),
				),
			)
		);

		register_rest_route(
			'elemental/v1',
			'/media/sideload',
			array(
				'methods'             => 'POST',
				'callback'            => array( __CLASS__, 'sideload_media' ),
				'permission_callback' => array( __CLASS__, 'can_sideload_media' ),
			)
		);

		register_rest_route(
			'elemental/v1',
			'/media/generate',
			array(
				'methods'             => 'POST',
				'callback'            => array( __CLASS__, 'generate_image' ),
				'permission_callback' => array( __CLASS__, 'can_sideload_media' ),
			)
		);

		register_rest_route(
			'elemental/v1',
			'/page-images',
			array(
				'methods'             => 'GET',
				'callback'            => array( __CLASS__, 'list_page_images' ),
				'permission_callback' => static function () {
					return current_user_can( 'edit_pages' );
				},
			)
		);

		register_rest_route(
			'elemental/v1',
			'/replace-page-images',
			array(
				'methods'             => 'POST',
				'callback'            => array( __CLASS__, 'replace_page_images' ),
				'permission_callback' => static function () {
					return current_user_can( 'edit_pages' ) && current_user_can( 'upload_files' );
				},
			)
		);

		register_rest_route(
			'elemental/v1',
			'/featured-images',
			array(
				'methods'             => 'GET',
				'callback'            => array( __CLASS__, 'list_featured_images' ),
				'permission_callback' => array( __CLASS__, 'can_manage_featured_images' ),
			)
		);

		register_rest_route(
			'elemental/v1',
			'/replace-featured-images',
			array(
				'methods'             => 'POST',
				'callback'            => array( __CLASS__, 'replace_featured_images' ),
				'permission_callback' => array( __CLASS__, 'can_manage_featured_images' ),
			)
		);

		register_rest_route(
			'elemental/v1',
			'/products',
			array(
				array(
					'methods'             => 'GET',
					'callback'            => array( __CLASS__, 'list_products' ),
					'permission_callback' => array( __CLASS__, 'can_manage_products' ),
				),
				array(
					'methods'             => 'POST',
					'callback'            => array( __CLASS__, 'create_products' ),
					'permission_callback' => array( __CLASS__, 'can_manage_products' ),
				),
			)
		);

		register_rest_route(
			'elemental/v1',
			'/posts',
			array(
				array(
					'methods'             => 'GET',
					'callback'            => array( __CLASS__, 'list_posts' ),
					'permission_callback' => array( __CLASS__, 'can_manage_posts' ),
				),
				array(
					'methods'             => 'POST',
					'callback'            => array( __CLASS__, 'create_posts' ),
					'permission_callback' => array( __CLASS__, 'can_manage_posts' ),
				),
			)
		);

		register_rest_route(
			'elemental/v1',
			'/categories',
			array(
				array(
					'methods'             => 'GET',
					'callback'            => array( __CLASS__, 'list_categories' ),
					'permission_callback' => array( __CLASS__, 'can_manage_categories' ),
				),
				array(
					'methods'             => 'POST',
					'callback'            => array( __CLASS__, 'create_categories' ),
					'permission_callback' => array( __CLASS__, 'can_manage_categories' ),
				),
			)
		);
	}

	/**
	 * Guard theme dependency.
	 *
	 * @return true|WP_Error
	 */
	private static function require_theme() {
		if ( ! self::theme_ready() ) {
			return new WP_Error(
				'elemental_theme_required',
				__( 'An Elemental theme with elemental-theme.json must be active.', 'elemental-abilities' ),
				array( 'status' => 503 )
			);
		}

		return true;
	}

	/**
	 * Invoke a REST handler from the Abilities API (shared logic).
	 *
	 * @param callable        $callback Static method or callable.
	 * @param array           $params   Request parameters for handlers that take WP_REST_Request.
	 * @return array<string, mixed>|WP_Error
	 */
	public static function invoke_rest_callback( $callback, array $params = array() ) {
		if ( is_array( $callback ) && isset( $callback[1] ) ) {
			$ref = new ReflectionMethod( $callback[0], $callback[1] );
			$needs_request = $ref->getNumberOfRequiredParameters() > 0;
		} else {
			$ref           = new ReflectionFunction( $callback );
			$needs_request = $ref->getNumberOfRequiredParameters() > 0;
		}

		if ( $needs_request ) {
			$request = new WP_REST_Request();
			foreach ( $params as $key => $value ) {
				$request->set_param( $key, $value );
			}
			$result = call_user_func( $callback, $request );
		} else {
			$result = call_user_func( $callback );
		}

		if ( is_wp_error( $result ) ) {
			return $result;
		}

		if ( $result instanceof WP_REST_Response ) {
			return $result->get_data();
		}

		return $result;
	}

	/**
	 * GET manifest schema (abilities + REST-aligned).
	 *
	 * @return WP_REST_Response|WP_Error
	 */
	public static function get_theme_schema() {
		$check = self::require_theme();
		if ( is_wp_error( $check ) ) {
			return $check;
		}

		return rest_ensure_response( elemental_get_theme_manifest() );
	}

	/**
	 * GET template parts and slots.
	 *
	 * @return WP_REST_Response|WP_Error
	 */
	public static function list_template_parts() {
		$check = self::require_theme();
		if ( is_wp_error( $check ) ) {
			return $check;
		}

		$manifest = elemental_get_theme_manifest();
		$parts    = $manifest['templateParts'] ?? array();

		if ( class_exists( 'Elemental_Slot_Resolver' ) && method_exists( 'Elemental_Slot_Resolver', 'all_template_parts' ) ) {
			$resolved = Elemental_Slot_Resolver::all_template_parts();
			if ( is_array( $resolved ) && ! empty( $resolved ) ) {
				$parts = $resolved;
			}
		}

		return rest_ensure_response(
			array(
				'templateParts' => $parts,
				'slots'         => $manifest['slots'] ?? array(),
				'runtime'       => $manifest['runtime'] ?? array(),
			)
		);
	}

	/**
	 * GET /presets
	 *
	 * @return WP_REST_Response|WP_Error
	 */
	public static function list_presets() {
		$check = self::require_theme();
		if ( is_wp_error( $check ) ) {
			return $check;
		}

		return rest_ensure_response(
			array(
				'presets'      => Elemental_Preset_Manager::list_available(),
				'active'       => get_theme_mod( 'elemental_active_preset', '' ),
				'agent_count'  => count( Elemental_Preset_Manager::get_agent_presets() ),
			)
		);
	}

	/**
	 * GET /vibes
	 *
	 * @return WP_REST_Response|WP_Error
	 */
	public static function list_vibes() {
		$check = self::require_theme();
		if ( is_wp_error( $check ) ) {
			return $check;
		}

		return rest_ensure_response(
			array(
				'vibes'        => Elemental_Vibe_Engine::list_vibes(),
				'activeVibe'   => get_theme_mod( 'elemental_active_vibe', '' ),
				'agent_count'  => count( Elemental_Vibe_Engine::get_agent_vibes() ),
				'token_fields' => Elemental_Vibe_Engine::token_field_ids(),
			)
		);
	}

	/**
	 * POST /vibe/spawn — body: { "label": "...", "base": "synthwave", "tokens": {}, "slots": {}, "apply": true }
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response|WP_Error
	 */
	public static function spawn_vibe( WP_REST_Request $request ) {
		$check = self::require_theme();
		if ( is_wp_error( $check ) ) {
			return $check;
		}

		$label = $request->get_param( 'label' );

		if ( ! is_string( $label ) || '' === trim( $label ) ) {
			return new WP_Error(
				'elemental_missing_label',
				__( 'Provide a vibe label.', 'elemental-abilities' ),
				array( 'status' => 400 )
			);
		}

		$tokens = $request->get_param( 'tokens' );
		$slots  = $request->get_param( 'slots' );

		if ( null !== $tokens && ! is_array( $tokens ) ) {
			return new WP_Error(
				'elemental_invalid_tokens',
				__( 'tokens must be an object.', 'elemental-abilities' ),
				array( 'status' => 400 )
			);
		}

		if ( null !== $slots && ! is_array( $slots ) ) {
			return new WP_Error(
				'elemental_invalid_slots',
				__( 'slots must be an object.', 'elemental-abilities' ),
				array( 'status' => 400 )
			);
		}

		$result = Elemental_Vibe_Engine::spawn_agent_vibe(
			array(
				'id'          => is_string( $request->get_param( 'id' ) ) ? $request->get_param( 'id' ) : '',
				'label'       => $label,
				'description' => is_string( $request->get_param( 'description' ) ) ? $request->get_param( 'description' ) : '',
				'mood'        => is_string( $request->get_param( 'mood' ) ) ? $request->get_param( 'mood' ) : '',
				'base'        => is_string( $request->get_param( 'base' ) ) ? $request->get_param( 'base' ) : '',
				'tokens'      => is_array( $tokens ) ? $tokens : array(),
				'slots'       => is_array( $slots ) ? $slots : array(),
				'apply'       => (bool) $request->get_param( 'apply' ),
			)
		);

		if ( is_wp_error( $result ) ) {
			return $result;
		}

		return rest_ensure_response( $result );
	}

	/**
	 * POST /vibe/apply — body: { "vibe": "synthwave" }
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response|WP_Error
	 */
	public static function apply_vibe( WP_REST_Request $request ) {
		$check = self::require_theme();
		if ( is_wp_error( $check ) ) {
			return $check;
		}

		$vibe = $request->get_param( 'vibe' );

		if ( ! is_string( $vibe ) || '' === trim( $vibe ) ) {
			return new WP_Error(
				'elemental_missing_vibe',
				__( 'Provide a vibe id.', 'elemental-abilities' ),
				array( 'status' => 400 )
			);
		}

		$result = Elemental_Vibe_Engine::apply( $vibe );

		if ( is_wp_error( $result ) ) {
			return $result;
		}

		return rest_ensure_response(
			array(
				'applied'    => true,
				'vibe'       => $vibe,
				'activeVibe' => get_theme_mod( 'elemental_active_vibe', '' ),
			)
		);
	}

	/**
	 * POST /preset/spawn — body: { "label": "...", "vibe": "synthwave", "tokens": {}, "slots": {}, "base": "", "apply": true }
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response|WP_Error
	 */
	public static function spawn_preset( WP_REST_Request $request ) {
		$check = self::require_theme();
		if ( is_wp_error( $check ) ) {
			return $check;
		}

		$label = $request->get_param( 'label' );

		if ( ! is_string( $label ) || '' === trim( $label ) ) {
			return new WP_Error(
				'elemental_missing_label',
				__( 'Provide a preset label.', 'elemental-abilities' ),
				array( 'status' => 400 )
			);
		}

		$tokens = $request->get_param( 'tokens' );
		$slots  = $request->get_param( 'slots' );

		if ( null !== $tokens && ! is_array( $tokens ) ) {
			return new WP_Error(
				'elemental_invalid_tokens',
				__( 'tokens must be an object.', 'elemental-abilities' ),
				array( 'status' => 400 )
			);
		}

		if ( null !== $slots && ! is_array( $slots ) ) {
			return new WP_Error(
				'elemental_invalid_slots',
				__( 'slots must be an object.', 'elemental-abilities' ),
				array( 'status' => 400 )
			);
		}

		$result = Elemental_Preset_Manager::spawn_agent_preset(
			array(
				'id'          => is_string( $request->get_param( 'id' ) ) ? $request->get_param( 'id' ) : '',
				'label'       => $label,
				'description' => is_string( $request->get_param( 'description' ) ) ? $request->get_param( 'description' ) : '',
				'base'        => is_string( $request->get_param( 'base' ) ) ? $request->get_param( 'base' ) : '',
				'vibe'        => is_string( $request->get_param( 'vibe' ) ) ? $request->get_param( 'vibe' ) : '',
				'tokens'      => is_array( $tokens ) ? $tokens : array(),
				'slots'       => is_array( $slots ) ? $slots : array(),
				'apply'       => rest_sanitize_boolean( $request->get_param( 'apply' ) ),
			)
		);

		if ( is_wp_error( $result ) ) {
			return $result;
		}

		return rest_ensure_response(
			array_merge(
				array( 'success' => true ),
				$result,
				array(
					'runtime' => elemental_get_theme_manifest()['runtime'] ?? array(),
				)
			)
		);
	}

	/**
	 * GET /patterns
	 *
	 * @return WP_REST_Response|WP_Error
	 */
	public static function list_patterns( WP_REST_Request $request ) {
		$check = self::require_theme();
		if ( is_wp_error( $check ) ) {
			return $check;
		}

		if ( ! function_exists( 'elemental_list_patterns' ) ) {
			return new WP_Error(
				'elemental_patterns_missing',
				__( 'Pattern API is not available.', 'elemental-abilities' ),
				array( 'status' => 500 )
			);
		}

		$args = array();

		$category = $request->get_param( 'category' );
		if ( is_string( $category ) && '' !== $category ) {
			$args['category'] = sanitize_key( $category );
		}

		$role = $request->get_param( 'role' );
		if ( is_string( $role ) && '' !== $role ) {
			$args['role'] = sanitize_key( $role );
		}

		$search = $request->get_param( 'search' );
		if ( is_string( $search ) && '' !== $search ) {
			$args['search'] = $search;
		}

		$result = elemental_list_patterns( $args );

		return rest_ensure_response(
			array_merge(
				array( 'success' => true ),
				$result
			)
		);
	}

	/**
	 * POST /compose-page
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response|WP_Error
	 */
	public static function compose_page( WP_REST_Request $request ) {
		$check = self::require_theme();
		if ( is_wp_error( $check ) ) {
			return $check;
		}

		if ( ! function_exists( 'elemental_compose_page' ) ) {
			return new WP_Error(
				'elemental_compose_page_missing',
				__( 'Page compose API is not available.', 'elemental-abilities' ),
				array( 'status' => 500 )
			);
		}

		$patterns = $request->get_param( 'patterns' );

		if ( ! is_array( $patterns ) || empty( $patterns ) ) {
			return new WP_Error(
				'elemental_missing_patterns',
				__( 'Provide a patterns array with at least one slug.', 'elemental-abilities' ),
				array( 'status' => 400 )
			);
		}

		$args = array(
			'patterns' => $patterns,
		);

		$title = $request->get_param( 'title' );
		if ( is_string( $title ) && '' !== $title ) {
			$args['title'] = $title;
		}

		$slug = $request->get_param( 'slug' );
		if ( is_string( $slug ) && '' !== $slug ) {
			$args['slug'] = $slug;
		}

		$page_id = $request->get_param( 'page_id' );
		if ( null !== $page_id && '' !== $page_id ) {
			$args['page_id'] = (int) $page_id;
		}

		$status = $request->get_param( 'status' );
		if ( is_string( $status ) && '' !== $status ) {
			$args['status'] = sanitize_key( $status );
		}

		$set_front = $request->get_param( 'set_front' );
		if ( null !== $set_front ) {
			$args['set_front'] = rest_sanitize_boolean( $set_front );
		}

		$result = elemental_compose_page( $args );

		if ( is_wp_error( $result ) ) {
			return $result;
		}

		return rest_ensure_response( $result );
	}

	/**
	 * POST /customizer — body: { "fields": { "elemental_primary_color": "#..." } }
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response|WP_Error
	 */
	public static function set_customizer( WP_REST_Request $request ) {
		$check = self::require_theme();
		if ( is_wp_error( $check ) ) {
			return $check;
		}

		$fields = $request->get_param( 'fields' );

		if ( empty( $fields ) || ! is_array( $fields ) ) {
			return new WP_Error(
				'elemental_invalid_fields',
				__( 'Provide a fields object.', 'elemental-abilities' ),
				array( 'status' => 400 )
			);
		}

		$result = elemental_set_customizer_values( $fields );

		if ( is_wp_error( $result ) ) {
			return $result;
		}

		return rest_ensure_response(
			array(
				'success' => true,
				'runtime' => elemental_get_theme_manifest()['runtime'] ?? array(),
			)
		);
	}

	/**
	 * POST /preset/apply — body: { "preset": "tradie-bold" }
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response|WP_Error
	 */
	public static function apply_preset( WP_REST_Request $request ) {
		$check = self::require_theme();
		if ( is_wp_error( $check ) ) {
			return $check;
		}

		$preset_id = sanitize_key( (string) $request->get_param( 'preset' ) );

		if ( '' === $preset_id ) {
			return new WP_Error(
				'elemental_missing_preset',
				__( 'Provide a preset id.', 'elemental-abilities' ),
				array( 'status' => 400 )
			);
		}

		$result = Elemental_Preset_Manager::apply( $preset_id );

		if ( is_wp_error( $result ) ) {
			return $result;
		}

		return rest_ensure_response(
			array(
				'success'   => true,
				'preset'    => $preset_id,
				'runtime'   => elemental_get_theme_manifest()['runtime'] ?? array(),
			)
		);
	}

	/**
	 * POST /slot — body: { "slot": "header", "part": "header-centered" }
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response|WP_Error
	 */
	public static function set_slot( WP_REST_Request $request ) {
		$check = self::require_theme();
		if ( is_wp_error( $check ) ) {
			return $check;
		}

		$slot = sanitize_key( (string) $request->get_param( 'slot' ) );
		$part = sanitize_key( (string) $request->get_param( 'part' ) );

		if ( '' === $slot || '' === $part ) {
			return new WP_Error(
				'elemental_missing_slot',
				__( 'Provide slot and part.', 'elemental-abilities' ),
				array( 'status' => 400 )
			);
		}

		$result = Elemental_Slot_Resolver::set_active_part( $slot, $part );

		if ( is_wp_error( $result ) ) {
			return $result;
		}

		return rest_ensure_response(
			array(
				'success' => true,
				'slot'    => $slot,
				'part'    => $part,
				'runtime' => elemental_get_theme_manifest()['runtime'] ?? array(),
			)
		);
	}

	/**
	 * POST /compose-front-page
	 *
	 * body: { "recipe": "saas", "patterns": ["hero-gradient"], "page_id": 0, "set_front": true }
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response|WP_Error
	 */
	public static function compose_front_page( WP_REST_Request $request ) {
		$check = self::require_theme();
		if ( is_wp_error( $check ) ) {
			return $check;
		}

		$patterns  = $request->get_param( 'patterns' );
		$recipe    = $request->get_param( 'recipe' );
		$page_id   = (int) $request->get_param( 'page_id' );
		$set_front = rest_sanitize_boolean( $request->get_param( 'set_front' ) );

		if ( null !== $patterns && ! is_array( $patterns ) ) {
			return new WP_Error(
				'elemental_invalid_patterns',
				__( 'patterns must be an array of slugs.', 'elemental-abilities' ),
				array( 'status' => 400 )
			);
		}

		if ( null !== $recipe && ! is_string( $recipe ) ) {
			return new WP_Error(
				'elemental_invalid_recipe',
				__( 'recipe must be a string id.', 'elemental-abilities' ),
				array( 'status' => 400 )
			);
		}

		$result = Elemental_Front_Page_Composer::compose(
			array(
				'patterns'  => is_array( $patterns ) ? $patterns : array(),
				'recipe'    => is_string( $recipe ) ? $recipe : '',
				'page_id'   => $page_id,
				'set_front' => $set_front,
			)
		);

		if ( is_wp_error( $result ) ) {
			return $result;
		}

		return rest_ensure_response(
			array_merge(
				array( 'success' => true ),
				$result
			)
		);
	}

	/**
	 * GET /recipes
	 *
	 * @return WP_REST_Response|WP_Error
	 */
	public static function list_recipes() {
		$check = self::require_theme();
		if ( is_wp_error( $check ) ) {
			return $check;
		}

		if ( ! class_exists( 'Elemental_Front_Page_Composer' ) ) {
			return new WP_Error(
				'elemental_composer_missing',
				__( 'Front page composer is not available.', 'elemental-abilities' ),
				array( 'status' => 500 )
			);
		}

		return rest_ensure_response(
			array(
				'recipes' => Elemental_Front_Page_Composer::list_recipes(),
			)
		);
	}

	/**
	 * GET /site-readiness
	 *
	 * @return WP_REST_Response|WP_Error
	 */
	public static function site_readiness() {
		$check = self::require_theme();
		if ( is_wp_error( $check ) ) {
			return $check;
		}

		return rest_ensure_response( Elemental_Site_Readiness::report() );
	}

	/**
	 * GET /starter-kits
	 *
	 * @return WP_REST_Response|WP_Error
	 */
	public static function list_starter_kits() {
		$check = self::require_theme();
		if ( is_wp_error( $check ) ) {
			return $check;
		}

		if ( ! class_exists( 'Elemental_MCP_Kit_Importer' ) ) {
			return new WP_Error(
				'elemental_kits_missing',
				__( 'Starter kit importer is not available.', 'elemental-abilities' ),
				array( 'status' => 500 )
			);
		}

		return rest_ensure_response(
			array(
				'kits'         => Elemental_MCP_Kit_Importer::list_catalog(),
				'activeKit'    => get_option( Elemental_MCP_Kit_Importer::ACTIVE_KIT_OPTION, '' ),
				'hasPro'       => elemental_user_has_pro(),
			)
		);
	}

	/**
	 * POST /create-site — body: { "niche": "agency", "vibe": "synthwave" } or { "brief": "Create an agency website with a synthwave vibe" }
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response|WP_Error
	 */
	public static function create_site( WP_REST_Request $request ) {
		$check = self::require_theme();
		if ( is_wp_error( $check ) ) {
			return $check;
		}

		if ( ! class_exists( 'Elemental_Site_Builder' ) ) {
			return new WP_Error(
				'elemental_site_builder_missing',
				__( 'Site builder is not available.', 'elemental-abilities' ),
				array( 'status' => 500 )
			);
		}

		$force_param = $request->get_param( 'force' );

		$result = Elemental_Site_Builder::create(
			array(
				'niche' => is_string( $request->get_param( 'niche' ) ) ? $request->get_param( 'niche' ) : '',
				'brief' => is_string( $request->get_param( 'brief' ) ) ? $request->get_param( 'brief' ) : '',
				'vibe'  => is_string( $request->get_param( 'vibe' ) ) ? $request->get_param( 'vibe' ) : '',
				'label' => is_string( $request->get_param( 'label' ) ) ? $request->get_param( 'label' ) : '',
				'title' => is_string( $request->get_param( 'title' ) ) ? $request->get_param( 'title' ) : '',
				'force' => null === $force_param ? true : rest_sanitize_boolean( $force_param ),
			)
		);

		if ( is_wp_error( $result ) ) {
			return $result;
		}

		return rest_ensure_response( $result );
	}

	/**
	 * POST /import-starter-kit — body: { "kit": "kit-local-business", "force": true }
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response|WP_Error
	 */
	public static function import_starter_kit( WP_REST_Request $request ) {
		$check = self::require_theme();
		if ( is_wp_error( $check ) ) {
			return $check;
		}

		if ( ! class_exists( 'Elemental_MCP_Kit_Importer' ) ) {
			return new WP_Error(
				'elemental_kits_missing',
				__( 'Starter kit importer is not available.', 'elemental-abilities' ),
				array( 'status' => 500 )
			);
		}

		$kit_id = sanitize_key( (string) $request->get_param( 'kit' ) );

		if ( '' === $kit_id ) {
			return new WP_Error(
				'elemental_missing_kit',
				__( 'Provide a kit id.', 'elemental-abilities' ),
				array( 'status' => 400 )
			);
		}

		$kit_gate = apply_filters( 'elemental_abilities_before_import_kit', true, $kit_id, $request );
		if ( is_wp_error( $kit_gate ) ) {
			return $kit_gate;
		}
		if ( false === $kit_gate ) {
			return new WP_Error(
				'elemental_vault_pro_required',
				__( 'Elemental Vault license required for this starter kit.', 'elemental-abilities' ),
				array( 'status' => 403 )
			);
		}

		$force     = rest_sanitize_boolean( $request->get_param( 'force' ) );
		$set_front = $request->get_param( 'set_front' );
		$set_front = null === $set_front ? true : rest_sanitize_boolean( $set_front );

		$result = Elemental_MCP_Kit_Importer::import(
			$kit_id,
			array(
				'force'     => $force,
				'set_front' => $set_front,
			)
		);

		if ( is_wp_error( $result ) ) {
			return $result;
		}

		return rest_ensure_response(
			array_merge(
				array( 'success' => true ),
				$result,
				array(
					'runtime' => elemental_get_theme_manifest()['runtime'] ?? array(),
				)
			)
		);
	}

	/**
	 * POST /seed-kit-footer — body: { "kit": "kit-shop", "force": true }
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response|WP_Error
	 */
	public static function seed_kit_footer( WP_REST_Request $request ) {
		$check = self::require_theme();
		if ( is_wp_error( $check ) ) {
			return $check;
		}

		if ( ! class_exists( 'Elemental_MCP_Kit_Importer' ) || ! class_exists( 'Elemental_Theme_Setup' ) ) {
			return new WP_Error(
				'elemental_kits_missing',
				__( 'Starter kit importer is not available.', 'elemental-abilities' ),
				array( 'status' => 500 )
			);
		}

		$kit_id = sanitize_key( (string) $request->get_param( 'kit' ) );

		if ( '' === $kit_id ) {
			$kit_id = sanitize_key( (string) get_option( Elemental_MCP_Kit_Importer::ACTIVE_KIT_OPTION, 'kit-shop' ) );
		}

		$kit = Elemental_MCP_Kit_Importer::load_kit( $kit_id );

		if ( is_wp_error( $kit ) ) {
			return $kit;
		}

		$page_ids = array();

		foreach ( array( 'home', 'about', 'contact', 'blog' ) as $slug ) {
			$page = get_page_by_path( $slug );

			if ( $page instanceof WP_Post ) {
				$page_ids[ $slug ] = (int) $page->ID;
			}
		}

		$force = rest_sanitize_boolean( $request->get_param( 'force' ) );
		if ( null === $request->get_param( 'force' ) ) {
			$force = true;
		}

		Elemental_Theme_Setup::seed_kit_footer_widgets( $kit, $page_ids, $force );

		return rest_ensure_response(
			array(
				'success' => true,
				'kit'     => $kit_id,
				'forced'  => $force,
			)
		);
	}

	/**
	 * GET /site-identity
	 *
	 * @return WP_REST_Response|WP_Error
	 */
	public static function get_site_identity() {
		$check = self::require_theme();
		if ( is_wp_error( $check ) ) {
			return $check;
		}

		if ( ! function_exists( 'elemental_get_site_identity' ) ) {
			return new WP_Error(
				'elemental_identity_missing',
				__( 'Site identity API is not available.', 'elemental-abilities' ),
				array( 'status' => 500 )
			);
		}

		return rest_ensure_response(
			array(
				'success'      => true,
				'siteIdentity' => elemental_get_site_identity(),
			)
		);
	}

	/**
	 * POST /site-identity — body: { title, tagline, custom_logo, site_icon }
	 *
	 * Logo/icon accept attachment_id (int) or { url, base64, filename, attachment_id, alt, title }.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response|WP_Error
	 */
	public static function set_site_identity( WP_REST_Request $request ) {
		$check = self::require_theme();
		if ( is_wp_error( $check ) ) {
			return $check;
		}

		if ( ! function_exists( 'elemental_set_site_identity' ) ) {
			return new WP_Error(
				'elemental_identity_missing',
				__( 'Site identity API is not available.', 'elemental-abilities' ),
				array( 'status' => 500 )
			);
		}

		$args = array();

		if ( null !== $request->get_param( 'title' ) ) {
			$args['title'] = $request->get_param( 'title' );
		}

		if ( null !== $request->get_param( 'tagline' ) ) {
			$args['tagline'] = $request->get_param( 'tagline' );
		}

		if ( null !== $request->get_param( 'custom_logo' ) ) {
			$args['custom_logo'] = $request->get_param( 'custom_logo' );
		}

		if ( null !== $request->get_param( 'site_icon' ) ) {
			$args['site_icon'] = $request->get_param( 'site_icon' );
		}

		$result = elemental_set_site_identity( $args );

		if ( is_wp_error( $result ) ) {
			return $result;
		}

		return rest_ensure_response( $result );
	}

	/**
	 * POST /media/sideload — body: { url } or { base64, filename }
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response|WP_Error
	 */
	public static function sideload_media( WP_REST_Request $request ) {
		$check = self::require_theme();
		if ( is_wp_error( $check ) ) {
			return $check;
		}

		if ( ! function_exists( 'elemental_sideload_media' ) ) {
			return new WP_Error(
				'elemental_media_missing',
				__( 'Media sideload API is not available.', 'elemental-abilities' ),
				array( 'status' => 500 )
			);
		}

		$args = array();

		foreach ( array( 'url', 'base64', 'filename', 'title', 'alt' ) as $key ) {
			$value = $request->get_param( $key );
			if ( null !== $value && '' !== $value ) {
				$args[ $key ] = $value;
			}
		}

		$attachment_id = $request->get_param( 'attachment_id' );
		if ( null !== $attachment_id && '' !== $attachment_id ) {
			$args['attachment_id'] = (int) $attachment_id;
		}

		$result = elemental_sideload_media( $args );

		if ( is_wp_error( $result ) ) {
			return $result;
		}

		return rest_ensure_response(
			array_merge(
				array( 'success' => true ),
				$result
			)
		);
	}

	/**
	 * POST /media/generate — body: { prompt, model?, aspect_ratio?, title?, alt?, filename?, upload? }
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response|WP_Error
	 */
	public static function generate_image( WP_REST_Request $request ) {
		$check = self::require_theme();
		if ( is_wp_error( $check ) ) {
			return $check;
		}

		$prompt = $request->get_param( 'prompt' );
		if ( ! is_string( $prompt ) || '' === trim( $prompt ) ) {
			return new WP_Error(
				'elemental_missing_prompt',
				__( 'Provide an image prompt.', 'elemental-abilities' ),
				array( 'status' => 400 )
			);
		}

		$args = array(
			'prompt' => $prompt,
		);

		foreach ( array( 'model', 'aspect_ratio', 'title', 'alt', 'filename' ) as $key ) {
			$value = $request->get_param( $key );
			if ( is_string( $value ) && '' !== $value ) {
				$args[ $key ] = $value;
			}
		}

		$upload = $request->get_param( 'upload' );
		if ( null !== $upload ) {
			$args['upload'] = rest_sanitize_boolean( $upload );
		}

		if ( function_exists( 'elemental_generate_image' ) ) {
			$result = elemental_generate_image( $args );
		} else {
			$result = apply_filters( 'elemental_abilities_generate_image', null, $args, $request );
		}

		if ( null === $result ) {
			return new WP_Error(
				'elemental_generate_image_unavailable',
				__( 'Server-side image generation is not configured. Hook elemental_abilities_generate_image, add elemental_generate_image() in the theme, or sideload media with url/base64.', 'elemental-abilities' ),
				array( 'status' => 501 )
			);
		}

		if ( is_wp_error( $result ) ) {
			return $result;
		}

		return rest_ensure_response(
			array_merge(
				array( 'success' => true ),
				is_array( $result ) ? $result : array( 'result' => $result )
			)
		);
	}

	/**
	 * GET /page-images — query: page_id, external_only
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response|WP_Error
	 */
	public static function list_page_images( WP_REST_Request $request ) {
		$check = self::require_theme();
		if ( is_wp_error( $check ) ) {
			return $check;
		}

		if ( ! function_exists( 'elemental_list_page_images' ) ) {
			return new WP_Error(
				'elemental_page_images_missing',
				__( 'Page image API is not available.', 'elemental-abilities' ),
				array( 'status' => 500 )
			);
		}

		$page_id = (int) $request->get_param( 'page_id' );
		$external_only = $request->get_param( 'external_only' );
		$external_only = null === $external_only ? true : rest_sanitize_boolean( $external_only );

		$result = elemental_list_page_images( $page_id, $external_only );

		if ( is_wp_error( $result ) ) {
			return $result;
		}

		return rest_ensure_response(
			array_merge(
				array( 'success' => true ),
				$result
			)
		);
	}

	/**
	 * POST /replace-page-images — body: { page_id?, images: [], slots?: {}, external_only? }
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response|WP_Error
	 */
	public static function replace_page_images( WP_REST_Request $request ) {
		$check = self::require_theme();
		if ( is_wp_error( $check ) ) {
			return $check;
		}

		if ( ! function_exists( 'elemental_replace_page_images' ) ) {
			return new WP_Error(
				'elemental_page_images_missing',
				__( 'Page image API is not available.', 'elemental-abilities' ),
				array( 'status' => 500 )
			);
		}

		$args = array();

		$page_id = $request->get_param( 'page_id' );
		if ( null !== $page_id && '' !== $page_id ) {
			$args['page_id'] = (int) $page_id;
		}

		$external_only = $request->get_param( 'external_only' );
		if ( null !== $external_only ) {
			$args['external_only'] = rest_sanitize_boolean( $external_only );
		}

		$images = $request->get_param( 'images' );
		if ( is_array( $images ) ) {
			$args['images'] = $images;
		}

		$slots = $request->get_param( 'slots' );
		if ( is_array( $slots ) ) {
			$args['slots'] = $slots;
		}

		$result = elemental_replace_page_images( $args );

		if ( is_wp_error( $result ) ) {
			return $result;
		}

		return rest_ensure_response( $result );
	}

	/**
	 * Permission check for featured-image list/replace.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return bool
	 */
	public static function can_manage_featured_images( WP_REST_Request $request ) {
		if ( ! current_user_can( 'upload_files' ) ) {
			return false;
		}

		$entity_type = sanitize_key( (string) $request->get_param( 'entity_type' ) );

		if ( '' === $entity_type && is_array( $request->get_json_params() ) ) {
			$entity_type = sanitize_key( (string) ( $request->get_json_params()['entity_type'] ?? '' ) );
		}

		$map = array(
			'product'     => 'edit_products',
			'post'        => 'edit_posts',
			'product_cat' => 'manage_product_terms',
			'category'    => 'manage_categories',
		);

		if ( '' === $entity_type ) {
			return current_user_can( 'edit_posts' ) || current_user_can( 'edit_products' );
		}

		return isset( $map[ $entity_type ] ) && current_user_can( $map[ $entity_type ] );
	}

	/**
	 * GET /featured-images — query: entity_type, missing_only?, demo_only?
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response|WP_Error
	 */
	public static function list_featured_images( WP_REST_Request $request ) {
		$check = self::require_theme();
		if ( is_wp_error( $check ) ) {
			return $check;
		}

		if ( ! function_exists( 'elemental_list_featured_images' ) ) {
			return new WP_Error(
				'elemental_featured_images_missing',
				__( 'Featured image API is not available.', 'elemental-abilities' ),
				array( 'status' => 500 )
			);
		}

		$args = self::featured_image_args_from_request( $request );
		$result = elemental_list_featured_images( $args );

		if ( is_wp_error( $result ) ) {
			return $result;
		}

		return rest_ensure_response(
			array_merge(
				array( 'success' => true ),
				$result
			)
		);
	}

	/**
	 * POST /replace-featured-images
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response|WP_Error
	 */
	public static function replace_featured_images( WP_REST_Request $request ) {
		$check = self::require_theme();
		if ( is_wp_error( $check ) ) {
			return $check;
		}

		if ( ! function_exists( 'elemental_replace_featured_images' ) ) {
			return new WP_Error(
				'elemental_featured_images_missing',
				__( 'Featured image API is not available.', 'elemental-abilities' ),
				array( 'status' => 500 )
			);
		}

		$args   = self::featured_image_args_from_request( $request );
		$result = elemental_replace_featured_images( $args );

		if ( is_wp_error( $result ) ) {
			return $result;
		}

		return rest_ensure_response( $result );
	}

	/**
	 * Build featured-image args from REST request.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return array
	 */
	private static function featured_image_args_from_request( WP_REST_Request $request ) {
		$args = array();

		$entity_type = $request->get_param( 'entity_type' );
		if ( is_string( $entity_type ) && '' !== $entity_type ) {
			$args['entity_type'] = sanitize_key( $entity_type );
		}

		$missing_only = $request->get_param( 'missing_only' );
		if ( null !== $missing_only ) {
			$args['missing_only'] = rest_sanitize_boolean( $missing_only );
		}

		$demo_only = $request->get_param( 'demo_only' );
		if ( null !== $demo_only ) {
			$args['demo_only'] = rest_sanitize_boolean( $demo_only );
		}

		$images = $request->get_param( 'images' );
		if ( is_array( $images ) ) {
			$args['images'] = $images;
		}

		$slots = $request->get_param( 'slots' );
		if ( is_array( $slots ) ) {
			$args['slots'] = $slots;
		}

		$assignments = $request->get_param( 'assignments' );
		if ( is_array( $assignments ) ) {
			$args['assignments'] = $assignments;
		}

		return $args;
	}

	/**
	 * Product list/create permission.
	 *
	 * @return bool
	 */
	public static function can_manage_products() {
		return current_user_can( 'edit_products' );
	}

	/**
	 * GET /products
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response|WP_Error
	 */
	public static function list_products( WP_REST_Request $request ) {
		$check = self::require_theme();
		if ( is_wp_error( $check ) ) {
			return $check;
		}

		if ( ! function_exists( 'elemental_list_products' ) ) {
			return new WP_Error(
				'elemental_products_missing',
				__( 'Product API is not available.', 'elemental-abilities' ),
				array( 'status' => 500 )
			);
		}

		$args = array();

		$demo_only = $request->get_param( 'demo_only' );
		if ( null !== $demo_only ) {
			$args['demo_only'] = rest_sanitize_boolean( $demo_only );
		}

		$limit = $request->get_param( 'limit' );
		if ( null !== $limit && '' !== $limit ) {
			$args['limit'] = (int) $limit;
		}

		$search = $request->get_param( 'search' );
		if ( is_string( $search ) && '' !== $search ) {
			$args['search'] = $search;
		}

		$result = elemental_list_products( $args );

		if ( is_wp_error( $result ) ) {
			return $result;
		}

		return rest_ensure_response(
			array_merge(
				array( 'success' => true ),
				$result
			)
		);
	}

	/**
	 * POST /products
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response|WP_Error
	 */
	public static function create_products( WP_REST_Request $request ) {
		$check = self::require_theme();
		if ( is_wp_error( $check ) ) {
			return $check;
		}

		if ( ! function_exists( 'elemental_create_products' ) ) {
			return new WP_Error(
				'elemental_products_missing',
				__( 'Product API is not available.', 'elemental-abilities' ),
				array( 'status' => 500 )
			);
		}

		$products = $request->get_param( 'products' );

		if ( ! is_array( $products ) || empty( $products ) ) {
			return new WP_Error(
				'elemental_missing_products',
				__( 'Provide a products array with at least one item.', 'elemental-abilities' ),
				array( 'status' => 400 )
			);
		}

		$args = array(
			'products' => $products,
		);

		$demo = $request->get_param( 'demo' );
		if ( null !== $demo ) {
			$args['demo'] = rest_sanitize_boolean( $demo );
		}

		$result = elemental_create_products( $args );

		if ( is_wp_error( $result ) ) {
			return $result;
		}

		return rest_ensure_response( $result );
	}

	/**
	 * Blog post permission.
	 *
	 * @return bool
	 */
	public static function can_manage_posts() {
		return current_user_can( 'edit_posts' );
	}

	/**
	 * Category permission — checks taxonomy from request.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return bool
	 */
	public static function can_manage_categories( WP_REST_Request $request ) {
		$taxonomy = sanitize_key( (string) $request->get_param( 'taxonomy' ) );

		if ( '' === $taxonomy && is_array( $request->get_json_params() ) ) {
			$taxonomy = sanitize_key( (string) ( $request->get_json_params()['taxonomy'] ?? 'category' ) );
		}

		if ( '' === $taxonomy ) {
			$taxonomy = 'category';
		}

		if ( 'product_cat' === $taxonomy ) {
			return current_user_can( 'manage_product_terms' );
		}

		return current_user_can( 'manage_categories' );
	}

	/**
	 * GET /posts
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response|WP_Error
	 */
	public static function list_posts( WP_REST_Request $request ) {
		$check = self::require_theme();
		if ( is_wp_error( $check ) ) {
			return $check;
		}

		if ( ! function_exists( 'elemental_list_posts' ) ) {
			return new WP_Error(
				'elemental_posts_missing',
				__( 'Post API is not available.', 'elemental-abilities' ),
				array( 'status' => 500 )
			);
		}

		$args = array();

		$demo_only = $request->get_param( 'demo_only' );
		if ( null !== $demo_only ) {
			$args['demo_only'] = rest_sanitize_boolean( $demo_only );
		}

		$limit = $request->get_param( 'limit' );
		if ( null !== $limit && '' !== $limit ) {
			$args['limit'] = (int) $limit;
		}

		$search = $request->get_param( 'search' );
		if ( is_string( $search ) && '' !== $search ) {
			$args['search'] = $search;
		}

		$result = elemental_list_posts( $args );

		if ( is_wp_error( $result ) ) {
			return $result;
		}

		return rest_ensure_response(
			array_merge(
				array( 'success' => true ),
				$result
			)
		);
	}

	/**
	 * POST /posts
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response|WP_Error
	 */
	public static function create_posts( WP_REST_Request $request ) {
		$check = self::require_theme();
		if ( is_wp_error( $check ) ) {
			return $check;
		}

		if ( ! function_exists( 'elemental_create_posts' ) ) {
			return new WP_Error(
				'elemental_posts_missing',
				__( 'Post API is not available.', 'elemental-abilities' ),
				array( 'status' => 500 )
			);
		}

		$posts = $request->get_param( 'posts' );

		if ( ! is_array( $posts ) || empty( $posts ) ) {
			return new WP_Error(
				'elemental_missing_posts',
				__( 'Provide a posts array with at least one item.', 'elemental-abilities' ),
				array( 'status' => 400 )
			);
		}

		$args = array(
			'posts' => $posts,
		);

		$demo = $request->get_param( 'demo' );
		if ( null !== $demo ) {
			$args['demo'] = rest_sanitize_boolean( $demo );
		}

		$result = elemental_create_posts( $args );

		if ( is_wp_error( $result ) ) {
			return $result;
		}

		return rest_ensure_response( $result );
	}

	/**
	 * GET /categories
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response|WP_Error
	 */
	public static function list_categories( WP_REST_Request $request ) {
		$check = self::require_theme();
		if ( is_wp_error( $check ) ) {
			return $check;
		}

		if ( ! function_exists( 'elemental_list_categories' ) ) {
			return new WP_Error(
				'elemental_categories_missing',
				__( 'Category API is not available.', 'elemental-abilities' ),
				array( 'status' => 500 )
			);
		}

		$args = self::category_args_from_request( $request );
		$result = elemental_list_categories( $args );

		if ( is_wp_error( $result ) ) {
			return $result;
		}

		return rest_ensure_response(
			array_merge(
				array( 'success' => true ),
				$result
			)
		);
	}

	/**
	 * POST /categories
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response|WP_Error
	 */
	public static function create_categories( WP_REST_Request $request ) {
		$check = self::require_theme();
		if ( is_wp_error( $check ) ) {
			return $check;
		}

		if ( ! function_exists( 'elemental_create_categories' ) ) {
			return new WP_Error(
				'elemental_categories_missing',
				__( 'Category API is not available.', 'elemental-abilities' ),
				array( 'status' => 500 )
			);
		}

		$categories = $request->get_param( 'categories' );

		if ( ! is_array( $categories ) || empty( $categories ) ) {
			return new WP_Error(
				'elemental_missing_categories',
				__( 'Provide a categories array with at least one item.', 'elemental-abilities' ),
				array( 'status' => 400 )
			);
		}

		$args = self::category_args_from_request( $request );
		$args['categories'] = $categories;

		$result = elemental_create_categories( $args );

		if ( is_wp_error( $result ) ) {
			return $result;
		}

		return rest_ensure_response( $result );
	}

	/**
	 * Build category args from REST request.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return array
	 */
	private static function category_args_from_request( WP_REST_Request $request ) {
		$args = array();

		$taxonomy = $request->get_param( 'taxonomy' );
		if ( is_string( $taxonomy ) && '' !== $taxonomy ) {
			$args['taxonomy'] = sanitize_key( $taxonomy );
		}

		$missing_only = $request->get_param( 'missing_only' );
		if ( null !== $missing_only ) {
			$args['missing_only'] = rest_sanitize_boolean( $missing_only );
		}

		$search = $request->get_param( 'search' );
		if ( is_string( $search ) && '' !== $search ) {
			$args['search'] = $search;
		}

		return $args;
	}
}

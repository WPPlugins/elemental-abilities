<?php
/**
 * Optional block editor blocks (testimonials).
 *
 * @package Elemental_Abilities
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Elemental block inserter category when theme does not register it.
 *
 * @param array $categories Block categories.
 * @return array
 */
function elemental_abilities_block_categories( $categories ) {
	foreach ( $categories as $category ) {
		if ( isset( $category['slug'] ) && 'elemental-mcp' === $category['slug'] ) {
			return $categories;
		}
	}

	return array_merge(
		$categories,
		array(
			array(
				'slug'  => 'elemental-mcp',
				'title' => esc_html__( 'Elemental MCP', 'elemental-abilities' ),
				'icon'  => null,
			),
		)
	);
}
add_filter( 'block_categories_all', 'elemental_abilities_block_categories', 10, 1 );

/**
 * Register Elemental blocks when an Elemental manifest theme is active.
 */
function elemental_abilities_register_blocks() {
	if ( ! elemental_abilities_theme_ready() ) {
		return;
	}

	$block_dir = ELEMENTAL_ABILITIES_PATH . 'blocks/testimonials';

	if ( ! file_exists( $block_dir . '/block.json' ) ) {
		return;
	}

	wp_register_script(
		'elemental-mcp-testimonials-editor',
		plugins_url( 'blocks/testimonials/editor.js', ELEMENTAL_ABILITIES_FILE ),
		array(
			'wp-blocks',
			'wp-element',
			'wp-block-editor',
			'wp-components',
			'wp-i18n',
		),
		ELEMENTAL_ABILITIES_VERSION,
		true
	);

	register_block_type(
		$block_dir,
		array(
			'editor_script' => 'elemental-mcp-testimonials-editor',
		)
	);
}
add_action( 'init', 'elemental_abilities_register_blocks' );
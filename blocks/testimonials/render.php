<?php
/**
 * Testimonials block — frontend render.
 *
 * @package Elemental_MCP
 *
 * @var array    $attributes Block attributes.
 * @var string   $content    Block content.
 * @var WP_Block $block      Block instance.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$elemental_heading = isset( $attributes['heading'] ) ? (string) $attributes['heading'] : '';
$elemental_items   = isset( $attributes['items'] ) && is_array( $attributes['items'] ) ? $attributes['items'] : array();

$elemental_allowed_accents = array( 'amber', 'indigo', 'mint' );

$elemental_wrapper_attributes = get_block_wrapper_attributes(
	array(
		'class' => 'elemental-testimonials elemental-section',
		'style' => 'padding-top:4rem;padding-bottom:4rem',
	)
);
?>
<section <?php echo $elemental_wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( '' !== trim( $elemental_heading ) ) : ?>
		<h2 class="elemental-testimonials__heading wp-block-heading has-text-align-center"><?php echo esc_html( $elemental_heading ); ?></h2>
	<?php endif; ?>

	<?php if ( ! empty( $elemental_items ) ) : ?>
		<div class="elemental-testimonials__grid">
			<?php foreach ( $elemental_items as $elemental_item ) : ?>
				<?php
				if ( ! is_array( $elemental_item ) ) {
					continue;
				}

				$elemental_quote  = isset( $elemental_item['quote'] ) ? (string) $elemental_item['quote'] : '';
				$elemental_name   = isset( $elemental_item['name'] ) ? (string) $elemental_item['name'] : '';
				$elemental_role   = isset( $elemental_item['role'] ) ? (string) $elemental_item['role'] : '';
				$elemental_accent = isset( $elemental_item['accent'] ) ? sanitize_key( (string) $elemental_item['accent'] ) : 'amber';

				if ( ! in_array( $elemental_accent, $elemental_allowed_accents, true ) ) {
					$elemental_accent = 'amber';
				}

				if ( '' === trim( $elemental_quote ) && '' === trim( $elemental_name ) ) {
					continue;
				}
				?>
				<article class="elemental-quote-card elemental-testimonial-card elemental-testimonial-card--<?php echo esc_attr( $elemental_accent ); ?>">
					<?php if ( '' !== trim( $elemental_quote ) ) : ?>
						<p class="elemental-testimonial-card__quote"><em><?php echo esc_html( $elemental_quote ); ?></em></p>
					<?php endif; ?>

					<?php if ( '' !== trim( $elemental_name ) || '' !== trim( $elemental_role ) ) : ?>
						<p class="elemental-quote-author">
							<?php if ( '' !== trim( $elemental_name ) ) : ?>
								<strong><?php echo esc_html( $elemental_name ); ?></strong>
							<?php endif; ?>
							<?php if ( '' !== trim( $elemental_name ) && '' !== trim( $elemental_role ) ) : ?>
								<span aria-hidden="true"> · </span>
							<?php endif; ?>
							<?php if ( '' !== trim( $elemental_role ) ) : ?>
								<?php echo esc_html( $elemental_role ); ?>
							<?php endif; ?>
						</p>
					<?php endif; ?>
				</article>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</section>
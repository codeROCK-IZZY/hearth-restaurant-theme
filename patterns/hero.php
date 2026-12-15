<?php
/**
 * Title: Hero with order and menu buttons
 * Slug: hearth/hero
 * Categories: banner, featured
 * Description: The restaurant's name, a one-line promise and the two things visitors come for.
 *
 * @package Hearth
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"cobalt","textColor":"paper","className":"hearth-hero","layout":{"type":"constrained","contentSize":"62rem"}} -->
<div class="wp-block-group alignfull hearth-hero has-paper-color has-cobalt-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:paragraph {"className":"hearth-kicker","textColor":"mustard","fontSize":"medium"} -->
	<p class="hearth-kicker has-mustard-color has-text-color has-medium-font-size"><?php esc_html_e( 'Wood-fired kitchen, open late on weekends', 'hearth' ); ?></p>
	<!-- /wp:paragraph -->
	<!-- wp:heading {"level":1,"textColor":"paper"} -->
	<h1 class="wp-block-heading has-paper-color has-text-color"><?php esc_html_e( 'Good food, made by people who live around the corner.', 'hearth' ); ?></h1>
	<!-- /wp:heading -->
	<!-- wp:buttons -->
	<div class="wp-block-buttons">
		<!-- wp:button -->
		<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/menu/#order"><?php esc_html_e( 'Order for pickup', 'hearth' ); ?></a></div>
		<!-- /wp:button -->
		<!-- wp:button {"className":"is-style-outline","textColor":"paper"} -->
		<div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-paper-color has-text-color wp-element-button" href="/menu/"><?php esc_html_e( 'See the menu', 'hearth' ); ?></a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
</div>
<!-- /wp:group -->

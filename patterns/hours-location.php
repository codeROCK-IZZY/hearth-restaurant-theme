<?php
/**
 * Title: Hours and location
 * Slug: hearth/hours-location
 * Categories: footer, text
 * Description: Opening hours, address and phone in three columns. Edit the hours here; the menu plugin's open-now badge reads its own settings.
 *
 * @package Hearth
 */

?>
<!-- wp:columns {"align":"wide"} -->
<div class="wp-block-columns alignwide">
	<!-- wp:column -->
	<div class="wp-block-column">
		<!-- wp:heading {"level":2,"textColor":"mustard","fontSize":"large"} --><h2 class="wp-block-heading has-mustard-color has-text-color has-large-font-size"><?php esc_html_e( 'Hours', 'hearth' ); ?></h2><!-- /wp:heading -->
		<!-- wp:paragraph --><p><?php echo wp_kses_post( __( 'Tue to Thu 11:30 to 22:00<br>Fri and Sat 11:30 to 01:00<br>Sun 12:00 to 21:00<br>Closed Mondays', 'hearth' ) ); ?></p><!-- /wp:paragraph -->
	</div>
	<!-- /wp:column -->
	<!-- wp:column -->
	<div class="wp-block-column">
		<!-- wp:heading {"level":2,"textColor":"mustard","fontSize":"large"} --><h2 class="wp-block-heading has-mustard-color has-text-color has-large-font-size"><?php esc_html_e( 'Find us', 'hearth' ); ?></h2><!-- /wp:heading -->
		<!-- wp:paragraph --><p><?php echo wp_kses_post( __( '1 Main Street<br>Houston, TX 77002', 'hearth' ) ); ?></p><!-- /wp:paragraph -->
	</div>
	<!-- /wp:column -->
	<!-- wp:column -->
	<div class="wp-block-column">
		<!-- wp:heading {"level":2,"textColor":"mustard","fontSize":"large"} --><h2 class="wp-block-heading has-mustard-color has-text-color has-large-font-size"><?php esc_html_e( 'Call', 'hearth' ); ?></h2><!-- /wp:heading -->
		<!-- wp:paragraph --><p><a href="tel:+15550100">(555) 0100</a></p><!-- /wp:paragraph -->
	</div>
	<!-- /wp:column -->
</div>
<!-- /wp:columns -->

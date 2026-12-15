<?php
/**
 * Title: Menu page (Restaurant Menu plugin)
 * Slug: hearth/menu-page
 * Categories: featured
 * Block Types: restaurant-menu/menu
 * Post Types: page
 * Description: The full menu with dietary filters, followed by the pickup order form. Needs the Restaurant Menu & Pickup Orders plugin.
 *
 * @package Hearth
 */

?>
<!-- wp:paragraph {"textColor":"muted"} -->
<p class="has-muted-color has-text-color"><?php esc_html_e( 'Prices include no tax. Tell us about allergies when you order.', 'hearth' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:restaurant-menu/menu /-->
<!-- wp:heading {"level":2,"anchor":"order"} --><h2 class="wp-block-heading" id="order"><?php esc_html_e( 'Order for pickup', 'hearth' ); ?></h2><!-- /wp:heading -->
<!-- wp:restaurant-menu/order /-->

<?php
/**
 * Seeds the content both themes are measured on. Run with `wp eval-file` while Hearth is active
 * (the home page is built from Hearth's own starter pattern and is only measured on Hearth).
 *
 * The shared pages use core blocks and the menu plugin's blocks only, with no theme-specific
 * colour or style names, so neither theme gets content written for it.
 *
 * @package Hearth
 */

update_option(
	'rmo_settings',
	array(
		'name'             => 'Hearth Kitchen',
		'timezone'         => 'America/Chicago',
		'hours'            => "tue: 11:30-22:00\nwed: 11:30-22:00\nthu: 11:30-22:00\nfri: 11:30-23:59\nsat: 11:30-23:59\nsun: 12:00-21:00",
		'exceptions'       => '',
		'capacity'         => 6,
		'slot_minutes'     => 15,
		'lead_minutes'     => 20,
		'ordering_enabled' => true,
		'currency'         => 'USD',
		'symbol'           => '$',
		'tax_rate'         => 0,
	)
);

$menu = array(
	'Starters' => array(
		array( 'Charred broccoli', 'Chilli, garlic, lemon, toasted almonds', 900, array( 'vegan', 'gluten-free' ) ),
		array( 'Burrata', 'Roast tomatoes, basil oil, grilled bread', 1300, array( 'vegetarian' ) ),
		array( 'Smoked chicken wings', 'Honey, black pepper, pickles', 1100, array() ),
	),
	'Wood-fired pizza' => array(
		array( 'Margherita', 'Tomato, fior di latte, basil', 1250, array( 'vegetarian' ) ),
		array( 'Hot honey pepperoni', 'Tomato, mozzarella, pepperoni, hot honey', 1600, array() ),
		array( 'Mushroom and taleggio', 'Roast mushrooms, taleggio, thyme, garlic', 1550, array( 'vegetarian' ) ),
		array( 'Marinara', 'Tomato, garlic, oregano, olive oil', 1050, array( 'vegan' ) ),
	),
	'Mains' => array(
		array( 'Half chicken', 'Brined and fire-roasted, salsa verde, fries', 2200, array( 'gluten-free' ) ),
		array( 'Flank steak', 'Chimichurri, charred onions, potatoes', 2800, array( 'gluten-free' ) ),
	),
	'Desserts' => array(
		array( 'Olive oil cake', 'Orange, mascarpone', 800, array( 'vegetarian' ) ),
		array( 'Dark chocolate pot', 'Sea salt, coconut cream', 750, array( 'vegan', 'gluten-free' ) ),
	),
);
foreach ( $menu as $section => $items ) {
	$term = wp_insert_term( $section, 'rmo_section' );
	$tid  = is_wp_error( $term ) ? (int) $term->get_error_data( 'term_exists' ) : (int) $term['term_id'];
	foreach ( $items as $i => $item ) {
		$id = wp_insert_post(
			array(
				'post_type'    => 'rmo_item',
				'post_status'  => 'publish',
				'post_title'   => $item[0],
				'post_excerpt' => $item[1],
				'menu_order'   => $i,
			)
		);
		update_post_meta( $id, 'rmo_price_cents', $item[2] );
		wp_set_object_terms( $id, array( $tid ), 'rmo_section' );
		wp_set_object_terms( $id, $item[3], 'rmo_diet' );
	}
}

$page = static function ( string $title, string $slug, string $content ): int {
	return (int) wp_insert_post(
		array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => $title,
			'post_name'    => $slug,
			'post_content' => $content,
		)
	);
};

$page(
	'Menu',
	'menu',
	'<!-- wp:paragraph --><p>Prices include no tax. Tell us about allergies when you order.</p><!-- /wp:paragraph -->'
	. '<!-- wp:restaurant-menu/menu /-->'
	. '<!-- wp:heading {"anchor":"order"} --><h2 class="wp-block-heading" id="order">Order for pickup</h2><!-- /wp:heading -->'
	. '<!-- wp:restaurant-menu/order /-->'
);

$page(
	'Our story',
	'our-story',
	'<!-- wp:paragraph --><p>We opened in 2014 with one oven and six tables. The oven is still here; there are a few more tables now.</p><!-- /wp:paragraph -->'
	. '<!-- wp:heading --><h2 class="wp-block-heading">Where the food comes from</h2><!-- /wp:heading -->'
	. '<!-- wp:paragraph --><p>Flour is milled two hours north. Vegetables come from three farms we visit every month, and the menu changes when they tell us something is ready.</p><!-- /wp:paragraph -->'
	. '<!-- wp:list --><ul class="wp-block-list"><!-- wp:list-item --><li>Dough rests for 48 hours</li><!-- /wp:list-item --><!-- wp:list-item --><li>Everything is cooked over oak</li><!-- /wp:list-item --><!-- wp:list-item --><li>Staff meals at four, every day</li><!-- /wp:list-item --></ul><!-- /wp:list -->'
	. '<!-- wp:quote --><blockquote class="wp-block-quote"><!-- wp:paragraph --><p>The only place in the neighbourhood where the pizza tastes the same on a Monday as on a Saturday.</p><!-- /wp:paragraph --><cite>A regular since 2015</cite></blockquote><!-- /wp:quote -->'
	. '<!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/menu/">See the menu</a></div><!-- /wp:button --></div><!-- /wp:buttons -->'
);

$post = wp_insert_post(
	array(
		'post_type'    => 'post',
		'post_status'  => 'publish',
		'post_title'   => 'Truffle season is here',
		'post_name'    => 'truffle-season',
		'post_content' => '<!-- wp:paragraph --><p>For the next six weeks the mushroom pizza comes with shaved black truffle from a grower in Oregon.</p><!-- /wp:paragraph -->'
			. '<!-- wp:heading --><h2 class="wp-block-heading">How to get it</h2><!-- /wp:heading -->'
			. '<!-- wp:paragraph --><p>Ask for it when you order, or add it as an extra in the pickup form. We shave it at the pass, so it travels well for about twenty minutes.</p><!-- /wp:paragraph -->',
	)
);

// A real navigation menu, as a live site would have; without one both themes fall back to
// core's page list, which is not what visitors of a configured site see.
wp_insert_post(
	array(
		'post_type'    => 'wp_navigation',
		'post_status'  => 'publish',
		'post_title'   => 'Main',
		'post_content' => '<!-- wp:navigation-link {"label":"Menu","url":"/menu/","kind":"custom"} /-->'
			. '<!-- wp:navigation-link {"label":"Order for pickup","url":"/menu/#order","kind":"custom"} /-->'
			. '<!-- wp:navigation-link {"label":"Our story","url":"/our-story/","kind":"custom"} /-->'
			. '<!-- wp:navigation-link {"label":"News","url":"/category/uncategorized/","kind":"custom"} /-->',
	)
);

// Hearth's home page: its own starter pattern, nested patterns resolved into plain blocks.
$home = serialize_blocks( resolve_pattern_blocks( parse_blocks( '<!-- wp:pattern {"slug":"hearth/home"} /-->' ) ) );
if ( ! str_contains( $home, 'hearth-hero' ) ) {
	WP_CLI::error( 'hearth/home pattern did not resolve; is Hearth active?' );
}
$home_id = $page( 'Home', 'home', $home );
update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $home_id );

WP_CLI::success( 'seeded' );

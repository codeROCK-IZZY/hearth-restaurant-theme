<?php
/**
 * Title: Our story, with a highlighted quote
 * Slug: hearth/story
 * Categories: text, about
 * Description: Two columns: the story of the place, and a quote set in the slab face.
 *
 * @package Hearth
 */

?>
<!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained","contentSize":"74rem"}} -->
<div class="wp-block-group alignwide" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)">
	<!-- wp:columns {"verticalAlignment":"center"} -->
	<div class="wp-block-columns are-vertically-aligned-center">
		<!-- wp:column {"verticalAlignment":"center","width":"55%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:55%">
			<!-- wp:heading {"level":2} --><h2 class="wp-block-heading"><?php esc_html_e( 'Since 2014, on the same corner', 'hearth' ); ?></h2><!-- /wp:heading -->
			<!-- wp:paragraph --><p><?php esc_html_e( 'Tell your story here: who cooks, where the flour comes from, and what keeps people coming back.', 'hearth' ); ?></p><!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"verticalAlignment":"center","width":"45%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:45%">
			<!-- wp:quote {"className":"is-style-hearth-sign"} -->
			<blockquote class="wp-block-quote is-style-hearth-sign"><!-- wp:paragraph --><p><?php esc_html_e( 'Replace this with something a regular actually said.', 'hearth' ); ?></p><!-- /wp:paragraph --></blockquote>
			<!-- /wp:quote -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->

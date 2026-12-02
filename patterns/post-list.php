<?php
/**
 * Title: Posts and search results
 * Slug: tadl/post-list
 * Inserter: no
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:query {"queryId":0,"query":{"inherit":true}} -->
<div class="wp-block-query">
	<!-- wp:post-template {"className":"tadl-post-list"} -->
		<!-- wp:post-title {"level":2,"isLink":true} /-->
		<!-- wp:post-date /-->
		<!-- wp:post-excerpt {"excerptLength":36} /-->
	<!-- /wp:post-template -->
	<!-- wp:query-pagination {"layout":{"type":"flex","justifyContent":"space-between","flexWrap":"wrap"}} -->
		<!-- wp:query-pagination-previous /-->
		<!-- wp:query-pagination-numbers /-->
		<!-- wp:query-pagination-next /-->
	<!-- /wp:query-pagination -->
	<!-- wp:query-no-results -->
		<!-- wp:paragraph -->
		<p><?php esc_html_e( 'No results found. Try another search or choose a page from the menu.', 'tadl' ); ?></p>
		<!-- /wp:paragraph -->
	<!-- /wp:query-no-results -->
</div>
<!-- /wp:query -->

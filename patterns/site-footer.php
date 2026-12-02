<?php
/**
 * Title: Library footer
 * Slug: tadl/site-footer
 * Categories: footer
 * Inserter: no
 *
 * @package TADL
 */
?>

<!-- wp:group {"align":"full","className":"tadl-footer","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull tadl-footer">
	<!-- wp:group {"className":"tadl-shell tadl-footer-grid","layout":{"type":"default"}} -->
	<div class="wp-block-group tadl-shell tadl-footer-grid">
		<!-- wp:group {"layout":{"type":"default"}} -->
		<div class="wp-block-group">
			<!-- wp:heading {"level":2} -->
			<h2 class="wp-block-heading"><?php esc_html_e( 'Contact Us', 'tadl' ); ?></h2>
			<!-- /wp:heading -->
			<!-- wp:paragraph -->
			<p><a href="https://www.tadl.org/about/locations-hours"><?php esc_html_e( 'Hours & Locations', 'tadl' ); ?></a><br><a href="https://www.tadl.org/services/contact-us"><?php esc_html_e( 'Contact the Library', 'tadl' ); ?></a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"layout":{"type":"default"}} -->
		<div class="wp-block-group">
			<!-- wp:heading {"level":2} -->
			<h2 class="wp-block-heading"><?php esc_html_e( 'About', 'tadl' ); ?></h2>
			<!-- /wp:heading -->
			<!-- wp:paragraph -->
			<p><a href="https://www.tadl.org/about/the-library"><?php esc_html_e( 'About the Library', 'tadl' ); ?></a><br><a href="https://www.tadl.org/services/accessibility"><?php esc_html_e( 'Accessibility', 'tadl' ); ?></a><br><a href="https://www.tadl.org/apps"><?php esc_html_e( 'Get the Library App', 'tadl' ); ?></a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"layout":{"type":"default"}} -->
		<div class="wp-block-group">
			<!-- wp:heading {"level":2} -->
			<h2 class="wp-block-heading"><?php esc_html_e( 'Follow the Library', 'tadl' ); ?></h2>
			<!-- /wp:heading -->
			<!-- wp:paragraph -->
			<p><a href="https://www.facebook.com/TraverseAreaDistrictLibrary/"><?php esc_html_e( 'Facebook', 'tadl' ); ?></a><br><a href="https://www.instagram.com/notjustbooks/"><?php esc_html_e( 'Instagram', 'tadl' ); ?></a><br><a href="https://www.youtube.com/@TADLnotjustbooks"><?php esc_html_e( 'YouTube', 'tadl' ); ?></a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:image {"sizeSlug":"full","linkDestination":"custom","className":"tadl-branches"} -->
		<figure class="wp-block-image size-full tadl-branches"><a href="https://www.tadl.org/locations"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/footer-graphic.png' ) ); ?>" alt="<?php esc_attr_e( 'Explore our library branches', 'tadl' ); ?>"/></a></figure>
		<!-- /wp:image -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"tadl-shell tadl-footer-bottom","layout":{"type":"flex","justifyContent":"space-between"}} -->
	<div class="wp-block-group tadl-shell tadl-footer-bottom">
		<!-- wp:paragraph -->
		<p><?php esc_html_e( 'Traverse Area District Library', 'tadl' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:paragraph -->
		<p><a class="tadl-back-to-top" href="#top"><?php esc_html_e( 'Back to top', 'tadl' ); ?></a></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->

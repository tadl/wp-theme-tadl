<?php
/**
 * Title: Library welcome
 * Slug: tadl/welcome
 * Categories: banner
 *
 * @package TADL
 */
?>

<!-- wp:group {"align":"wide","className":"tadl-hero","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide tadl-hero">
	<!-- wp:group {"className":"tadl-hero-copy","layout":{"type":"default"}} -->
	<div class="wp-block-group tadl-hero-copy">
		<!-- wp:heading {"level":1} -->
		<h1 class="wp-block-heading"><?php esc_html_e( 'Traverse Area District Library', 'tadl' ); ?></h1>
		<!-- /wp:heading -->

		<!-- wp:paragraph -->
		<p><?php esc_html_e( 'Find your next read, discover an event, or visit one of your local libraries.', 'tadl' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:buttons -->
		<div class="wp-block-buttons">
			<!-- wp:button -->
			<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="https://www.tadl.org/about/locations-hours"><?php esc_html_e( 'Find a Library', 'tadl' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->

	<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"tadl-hero-photo"} -->
	<figure class="wp-block-image size-full tadl-hero-photo"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/main-library.webp' ) ); ?>" alt="<?php esc_attr_e( 'The entrance to the Main Library in Traverse City', 'tadl' ); ?>"/><figcaption class="wp-element-caption"><?php esc_html_e( "Photo: Traverse Area District Library", "tadl" ); ?></figcaption></figure>
	<!-- /wp:image -->
</div>
<!-- /wp:group -->

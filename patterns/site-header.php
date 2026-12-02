<?php
/**
 * Title: Library header
 * Slug: tadl/site-header
 * Categories: header
 * Inserter: no
 *
 * @package TADL
 */
?>

<!-- wp:group {"align":"full","anchor":"top","className":"tadl-header","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull tadl-header" id="top">
	<!-- wp:group {"align":"full","className":"tadl-masthead","layout":{"type":"default"}} -->
	<div class="wp-block-group alignfull tadl-masthead">
		<!-- wp:group {"className":"tadl-shell tadl-masthead-inner","layout":{"type":"default"}} -->
		<div class="wp-block-group tadl-shell tadl-masthead-inner">
			<!-- wp:buttons {"className":"tadl-utilities"} -->
			<div class="wp-block-buttons tadl-utilities">
				<!-- wp:button -->
				<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="https://www.tadl.org/about/locations-hours"><?php esc_html_e( 'Hours & Locations', 'tadl' ); ?></a></div>
				<!-- /wp:button -->
				<!-- wp:button -->
				<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="https://www.tadl.org/how-do-i"><?php esc_html_e( 'How Do I?', 'tadl' ); ?></a></div>
				<!-- /wp:button -->
				<!-- wp:button {"className":"tadl-account"} -->
				<div class="wp-block-button tadl-account"><a class="wp-block-button__link wp-element-button" href="https://discover.tadl.org/MyAccount/Home"><?php esc_html_e( 'My Account', 'tadl' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->

			<!-- wp:image {"sizeSlug":"full","linkDestination":"custom","className":"tadl-brand"} -->
			<figure class="wp-block-image size-full tadl-brand"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/tadl-logo.svg' ) ); ?>" alt="<?php esc_attr_e( 'Traverse Area District Library home', 'tadl' ); ?>"/></a></figure>
			<!-- /wp:image -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"align":"full","className":"tadl-nav-row","layout":{"type":"default"}} -->
	<div class="wp-block-group alignfull tadl-nav-row">
		<!-- wp:group {"className":"tadl-shell","layout":{"type":"default"}} -->
		<div class="wp-block-group tadl-shell">
			<!-- wp:navigation {"ariaLabel":"Library navigation","openSubmenusOnClick":true,"overlayMenu":"mobile","className":"tadl-navigation","layout":{"type":"flex","justifyContent":"left"}} -->
				<!-- wp:navigation-submenu {"label":"Borrow","kind":"custom","isTopLevelLink":true} -->
					<!-- wp:navigation-link {"label":"Get a Library Card","url":"https://discover.tadl.org/getacard","kind":"custom"} /-->
					<!-- wp:navigation-link {"label":"Library Catalog","url":"https://discover.tadl.org/","kind":"custom"} /-->
					<!-- wp:navigation-link {"label":"Download & Stream","url":"https://www.tadl.org/download-stream","kind":"custom"} /-->
					<!-- wp:navigation-link {"label":"Books","url":"https://www.tadl.org/books","kind":"custom"} /-->
					<!-- wp:navigation-link {"label":"Things","url":"https://www.tadl.org/things","kind":"custom"} /-->
					<!-- wp:navigation-link {"label":"Lending Periods & Fines","url":"https://www.tadl.org/lending-periods-and-fines","kind":"custom"} /-->
				<!-- /wp:navigation-submenu -->
				<!-- wp:navigation-submenu {"label":"Events","kind":"custom","isTopLevelLink":true} -->
					<!-- wp:navigation-link {"label":"View All Events","url":"https://www.tadl.org/events/upcoming","kind":"custom"} /-->
					<!-- wp:navigation-link {"label":"Event Calendar","url":"https://www.tadl.org/events/month","kind":"custom"} /-->
				<!-- /wp:navigation-submenu -->
				<!-- wp:navigation-submenu {"label":"Research","kind":"custom","isTopLevelLink":true} -->
					<!-- wp:navigation-link {"label":"Research Resources","url":"https://www.tadl.org/research","kind":"custom"} /-->
					<!-- wp:navigation-link {"label":"Local History","url":"https://localhistory.tadl.org/","kind":"custom"} /-->
				<!-- /wp:navigation-submenu -->
				<!-- wp:navigation-submenu {"label":"Services","kind":"custom","isTopLevelLink":true} -->
					<!-- wp:navigation-link {"label":"Meeting Rooms","url":"https://www.tadl.org/reserve-room","kind":"custom"} /-->
					<!-- wp:navigation-link {"label":"Accessibility","url":"https://www.tadl.org/services/accessibility","kind":"custom"} /-->
					<!-- wp:navigation-link {"label":"Contact the Library","url":"https://www.tadl.org/services/contact-us","kind":"custom"} /-->
				<!-- /wp:navigation-submenu -->
				<!-- wp:navigation-submenu {"label":"About","kind":"custom","isTopLevelLink":true} -->
					<!-- wp:navigation-link {"label":"About the Library","url":"https://www.tadl.org/about/the-library","kind":"custom"} /-->
					<!-- wp:navigation-link {"label":"Hours & Locations","url":"https://www.tadl.org/about/locations-hours","kind":"custom"} /-->
					<!-- wp:navigation-link {"label":"Library News","url":"https://www.tadl.org/posts","kind":"custom"} /-->
				<!-- /wp:navigation-submenu -->
			<!-- /wp:navigation -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->

	<!-- wp:tadl/library-search /-->
</div>
<!-- /wp:group -->

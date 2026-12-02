<?php
/**
 * Set up the TADL block theme.
 *
 * @package TADL
 */

defined( 'ABSPATH' ) || exit;

( require __DIR__ . '/includes/tadl-theme-updates.php' )( __DIR__ );
require __DIR__ . '/includes/theme-options.php';
require __DIR__ . '/includes/mega-navigation-defaults.php';

function tadl_theme_setup() {
	add_theme_support( 'editor-styles' );
	add_editor_style( array( 'style.css', 'assets/mega-navigation.css' ) );
}
add_action( 'after_setup_theme', 'tadl_theme_setup' );

function tadl_register_theme_blocks() {
	register_block_type( __DIR__ . '/blocks/library-search' );
}
add_action( 'init', 'tadl_register_theme_blocks' );

function tadl_enqueue_theme_assets() {
	$version = wp_get_theme( get_template() )->get( 'Version' );
	wp_enqueue_style( 'tadl', get_theme_file_uri( 'style.css' ), array(), $version );
	wp_enqueue_script( 'tadl-back-to-top', get_theme_file_uri( 'assets/back-to-top.js' ), array(), $version, true );
	if ( 'mega' === tadl_get_navigation_mode() && tadl_get_section_visibility()['primary_navigation'] ) {
		wp_enqueue_style( 'tadl-mega-navigation', get_theme_file_uri( 'assets/mega-navigation.css' ), array( 'tadl', 'dashicons' ), $version );
		wp_enqueue_script( 'tadl-mega-navigation', get_theme_file_uri( 'assets/mega-navigation.js' ), array(), $version, true );
	}
}
add_action( 'wp_enqueue_scripts', 'tadl_enqueue_theme_assets' );

function tadl_enqueue_editor_navigation_icons() {
	if ( is_admin() ) {
		wp_enqueue_style( 'dashicons' );
	}
}
add_action( 'enqueue_block_assets', 'tadl_enqueue_editor_navigation_icons' );

/**
 * Keep the existing Navigation block and its saved menu for Simple mode.
 * Mega mode renders an independent, editable template part in the same position.
 */
function tadl_render_primary_mega_navigation( $pre_render, $block ) {
	static $rendering = false;

	if ( $rendering || null !== $pre_render || 'core/navigation' !== $block['blockName'] ||
		! in_array( 'tadl-navigation', preg_split( '/\s+/', $block['attrs']['className'] ?? '' ), true ) ||
		'mega' !== tadl_get_navigation_mode() ) {
		return $pre_render;
	}

	$template = get_block_template( get_stylesheet() . '//mega-navigation', 'wp_template_part' );
	if ( ! $template ) {
		return $pre_render;
	}

	$rendering = true;
	try {
		$html = new WP_HTML_Tag_Processor( do_blocks( $template->content ) );
		if ( $html->next_tag( array( 'tag_name' => 'nav', 'class_name' => 'tadl-mega-nav' ) ) ) {
			$html->set_attribute( 'aria-label', __( 'Library navigation', 'tadl' ) );
		}
		$output = $html->get_updated_html();
		return '' === trim( $output ) ? $pre_render : $output;
	} finally {
		$rendering = false;
	}
}
add_filter( 'pre_render_block', 'tadl_render_primary_mega_navigation', 10, 2 );

/**
 * Send the header's Catalog searches to Aspen. WordPress handles Website searches.
 */
function tadl_redirect_catalog_search() {
	if ( ! is_search() || ( $_GET['tadl_search_scope'] ?? '' ) !== 'catalog' ||
		! in_array( tadl_get_search_mode(), array( 'both', 'catalog' ), true ) ) {
		return;
	}

	$terms = get_query_var( 's' );
	if ( ! is_string( $terms ) || '' === trim( $terms ) ) {
		return;
	}

	// The destination is fixed. Only the search term comes from the request.
	$catalog_url = add_query_arg(
		array(
			'lookfor'     => rawurlencode( trim( $terms ) ),
			'searchIndex' => 'Keyword',
		),
		'https://discover.tadl.org/Union/Search'
	);
	nocache_headers();
	wp_redirect( $catalog_url );
	exit;
}
add_action( 'template_redirect', 'tadl_redirect_catalog_search', 9 );

/**
 * Show the selected Page's blocks on a static homepage. On the posts homepage,
 * the main query can point at the first post when the Post Content block renders.
 */
function tadl_render_static_homepage_content( $pre_render, $block ) {
	if ( 'core/post-content' === $block['blockName'] &&
		'tadl-front-content' === ( $block['attrs']['className'] ?? '' ) &&
		is_front_page() && ! is_page() ) {
		return '';
	}

	return $pre_render;
}
add_filter( 'pre_render_block', 'tadl_render_static_homepage_content', 10, 2 );

/**
 * Apply section visibility to the theme's default blocks and patterns.
 */
function tadl_render_visible_sections( $pre_render, $block ) {
	$class_name = $block['attrs']['className'] ?? '';
	if ( null !== $pre_render || '' === $class_name ) {
		return $pre_render;
	}

	$sections = array(
		'tadl-utilities' => 'utility_links',
		'tadl-nav-row'   => 'primary_navigation',
		'tadl-branches'  => 'branch_graphic',
	);
	if ( is_front_page() ) {
		$sections['tadl-services'] = 'library_services';
		$sections['tadl-news']     = 'news_updates';
	}

	foreach ( preg_split( '/\s+/', $class_name ) as $class ) {
		if ( isset( $sections[ $class ] ) && ! tadl_get_section_visibility()[ $sections[ $class ] ] ) {
			return '';
		}
	}

	return $pre_render;
}
add_filter( 'pre_render_block', 'tadl_render_visible_sections', 10, 2 );

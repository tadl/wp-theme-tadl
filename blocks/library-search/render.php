<?php
/**
 * Render the header search using the theme's selected search mode.
 *
 * @package TADL
 */

defined( 'ABSPATH' ) || exit;

$mode = tadl_get_search_mode();
if ( 'hidden' === $mode ) {
	return;
}
$website_search = is_search() && 'catalog' !== $mode;
$placeholders   = array(
	'both'    => __( 'What are you looking for?', 'tadl' ),
	'catalog' => __( 'Search the library catalog', 'tadl' ),
	'website' => __( 'Search this website', 'tadl' ),
);
?>
<div class="tadl-search-row">
	<form class="tadl-shell tadl-search<?php echo 'both' === $mode ? '' : ' tadl-search-single'; ?>" role="search" aria-label="<?php esc_attr_e( 'Library search', 'tadl' ); ?>" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
		<?php if ( tadl_theme_preview_args() ) : ?>
			<input type="hidden" name="wp_theme_preview" value="tadl">
		<?php endif; ?>
		<?php if ( 'both' === $mode ) : ?>
			<fieldset class="tadl-search-scopes">
				<legend class="screen-reader-text"><?php esc_html_e( 'Search in', 'tadl' ); ?></legend>
				<label><input type="radio" name="tadl_search_scope" value="catalog"<?php checked( ! $website_search ); ?>> <?php esc_html_e( 'Catalog', 'tadl' ); ?></label>
				<label><input type="radio" name="tadl_search_scope" value="website"<?php checked( $website_search ); ?>> <?php esc_html_e( 'Website', 'tadl' ); ?></label>
			</fieldset>
		<?php elseif ( 'catalog' === $mode ) : ?>
			<input type="hidden" name="tadl_search_scope" value="catalog">
		<?php endif; ?>
		<div class="tadl-search-controls">
			<label class="tadl-search-field">
				<span class="screen-reader-text"><?php esc_html_e( 'Search terms', 'tadl' ); ?></span>
				<input type="search" name="s" value="<?php echo $website_search ? esc_attr( get_search_query( false ) ) : ''; ?>" placeholder="<?php echo esc_attr( $placeholders[ $mode ] ); ?>" required>
			</label>
			<button type="submit"><?php esc_html_e( 'Search', 'tadl' ); ?></button>
		</div>
	</form>
</div>

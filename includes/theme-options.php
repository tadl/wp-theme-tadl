<?php
/**
 * Register the TADL theme options panel.
 *
 * @package TADL
 */

defined( 'ABSPATH' ) || exit;

function tadl_search_mode_choices() {
	return array(
		'both'    => __( 'Catalog and website', 'tadl' ),
		'catalog' => __( 'Catalog only', 'tadl' ),
		'website' => __( 'Website only', 'tadl' ),
		'hidden'  => __( 'Hidden', 'tadl' ),
	);
}

function tadl_get_search_mode() {
	$value = get_option( 'tadl_search_mode', 'both' );
	return is_string( $value ) && isset( tadl_search_mode_choices()[ $value ] ) ? $value : 'both';
}

function tadl_sanitize_search_mode( $value ) {
	if ( is_string( $value ) && isset( tadl_search_mode_choices()[ $value ] ) ) {
		return $value;
	}

	add_settings_error( 'tadl_search_mode', 'tadl_invalid_search_mode', __( 'Choose an available search mode.', 'tadl' ) );
	return tadl_get_search_mode();
}

function tadl_default_section_visibility() {
	return array(
		'utility_links'      => true,
		'primary_navigation' => true,
		'library_services'   => true,
		'news_updates'       => true,
		'branch_graphic'     => true,
	);
}

function tadl_get_section_visibility() {
	$visibility = tadl_default_section_visibility();
	$saved       = get_option( 'tadl_section_visibility', $visibility );
	if ( is_array( $saved ) ) {
		foreach ( $saved as $key => $value ) {
			if ( isset( $visibility[ $key ] ) && is_bool( $value ) ) {
				$visibility[ $key ] = $value;
			}
		}
	}

	return $visibility;
}

function tadl_sanitize_section_visibility( $submitted ) {
	$saved = tadl_get_section_visibility();
	if ( is_array( $submitted ) ) {
		$visibility = $saved;
		foreach ( $submitted as $key => $value ) {
			if ( ! isset( $saved[ $key ] ) || ! in_array( $value, array( '0', '1', 0, 1, false, true ), true ) ) {
				add_settings_error( 'tadl_section_visibility', 'tadl_invalid_section_visibility', __( 'Choose a valid visibility setting. The previous settings were kept.', 'tadl' ) );
				return $saved;
			}
			$visibility[ $key ] = (bool) $value;
		}

		return $visibility;
	}

	add_settings_error( 'tadl_section_visibility', 'tadl_invalid_section_visibility', __( 'Choose a valid visibility setting. The previous settings were kept.', 'tadl' ) );
	return $saved;
}

function tadl_register_theme_options() {
	register_setting(
		'tadl-options',
		'tadl_search_mode',
		array(
			'type'              => 'string',
			'default'           => 'both',
			'sanitize_callback' => 'tadl_sanitize_search_mode',
		)
	);

	register_setting(
		'tadl-options',
		'tadl_section_visibility',
		array(
			'type'              => 'array',
			'default'           => tadl_default_section_visibility(),
			'sanitize_callback' => 'tadl_sanitize_section_visibility',
		)
	);

	add_settings_section( 'tadl_header_options', __( 'Header', 'tadl' ), '__return_null', 'tadl-options' );
	add_settings_section( 'tadl_homepage_options', __( 'Homepage', 'tadl' ), '__return_null', 'tadl-options' );
	add_settings_section( 'tadl_footer_options', __( 'Footer', 'tadl' ), '__return_null', 'tadl-options' );

	add_settings_field(
		'tadl_search_mode',
		__( 'Header search', 'tadl' ),
		'tadl_render_search_mode_field',
		'tadl-options',
		'tadl_header_options',
		array( 'label_for' => 'tadl_search_mode' )
	);

	$visibility_fields = array(
		'tadl_header_options'   => array(
			'utility_links'      => __( 'Show utility links', 'tadl' ),
			'primary_navigation' => __( 'Show primary navigation', 'tadl' ),
		),
		'tadl_homepage_options' => array(
			'library_services' => __( 'Show library services', 'tadl' ),
			'news_updates'     => __( 'Show News & Updates', 'tadl' ),
		),
		'tadl_footer_options'   => array(
			'branch_graphic' => __( 'Show branch graphic', 'tadl' ),
		),
	);

	foreach ( $visibility_fields as $section => $fields ) {
		foreach ( $fields as $key => $label ) {
			$id = 'tadl_show_' . $key;
			add_settings_field(
				$id,
				$label,
				'tadl_render_visibility_field',
				'tadl-options',
				$section,
				array(
					'label_for' => $id,
					'key'       => $key,
				)
			);
		}
	}
}
add_action( 'admin_init', 'tadl_register_theme_options' );

add_filter(
	'option_page_capability_tadl-options',
	static function () {
		return 'edit_theme_options';
	}
);

function tadl_add_theme_options_page() {
	add_theme_page(
		__( 'TADL Options', 'tadl' ),
		__( 'TADL Options', 'tadl' ),
		'edit_theme_options',
		'tadl-options',
		'tadl_render_theme_options_page'
	);
}
add_action( 'admin_menu', 'tadl_add_theme_options_page' );

function tadl_render_search_mode_field() {
	$mode = tadl_get_search_mode();
	?>
	<select id="tadl_search_mode" name="tadl_search_mode" aria-describedby="tadl-search-mode-description">
		<?php foreach ( tadl_search_mode_choices() as $value => $label ) : ?>
			<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $mode, $value ); ?>><?php echo esc_html( $label ); ?></option>
		<?php endforeach; ?>
	</select>
	<p class="description" id="tadl-search-mode-description">
		<?php esc_html_e( 'Choose which search options appear in the header. Website searches use this WordPress site.', 'tadl' ); ?>
	</p>
	<?php
}

function tadl_render_visibility_field( $args ) {
	$visibility = tadl_get_section_visibility();
	$name       = 'tadl_section_visibility[' . $args['key'] . ']';
	?>
	<input type="hidden" name="<?php echo esc_attr( $name ); ?>" value="0">
	<input type="checkbox" id="<?php echo esc_attr( $args['label_for'] ); ?>" name="<?php echo esc_attr( $name ); ?>" value="1" <?php checked( $visibility[ $args['key'] ] ); ?>>
	<?php
}

function tadl_theme_preview_args() {
	if ( 'tadl' === ( $_GET['wp_theme_preview'] ?? '' ) && current_user_can( 'switch_themes' ) ) {
		return array( 'wp_theme_preview' => 'tadl' );
	}

	return array();
}

function tadl_render_theme_options_page() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		wp_die( esc_html__( 'You are not allowed to edit theme options for this site.', 'tadl' ), '', array( 'response' => 403 ) );
	}

	$preview = tadl_theme_preview_args();
	$action  = add_query_arg( $preview, admin_url( 'options.php' ) );
	$home    = add_query_arg( $preview, home_url( '/' ) );
	$editor  = admin_url( 'site-editor.php' );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'TADL Options', 'tadl' ); ?></h1>
		<?php settings_errors(); ?>
		<form action="<?php echo esc_url( $action ); ?>" method="post">
			<?php
			settings_fields( 'tadl-options' );
			do_settings_sections( 'tadl-options' );
			?>
			<p class="submit">
				<?php submit_button( null, 'primary', 'submit', false ); ?>
				<a class="button" href="<?php echo esc_url( $home ); ?>"><?php esc_html_e( 'Preview site', 'tadl' ); ?></a>
			</p>
		</form>
		<h2><?php esc_html_e( 'Site Editor', 'tadl' ); ?></h2>
		<p><?php esc_html_e( 'Edit site branding and navigation in the header and footer. Use Styles for colors and typography, and Templates for page layouts.', 'tadl' ); ?></p>
		<p>
			<a class="button" href="<?php echo esc_url( add_query_arg( $preview + array( 'postType' => 'wp_template_part' ), $editor ) ); ?>"><?php esc_html_e( 'Header and footer', 'tadl' ); ?></a>
			<a class="button" href="<?php echo esc_url( add_query_arg( $preview + array( 'postType' => 'wp_navigation' ), $editor ) ); ?>"><?php esc_html_e( 'Navigation', 'tadl' ); ?></a>
			<a class="button" href="<?php echo esc_url( add_query_arg( $preview + array( 'path' => '/wp_global_styles' ), $editor ) ); ?>"><?php esc_html_e( 'Global styles', 'tadl' ); ?></a>
			<a class="button" href="<?php echo esc_url( add_query_arg( $preview + array( 'postType' => 'wp_template' ), $editor ) ); ?>"><?php esc_html_e( 'Templates', 'tadl' ); ?></a>
		</p>
	</div>
	<?php
}

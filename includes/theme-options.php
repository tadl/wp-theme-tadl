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

function tadl_navigation_mode_choices() {
	return array(
		'simple' => __( 'Simple dropdowns', 'tadl' ),
		'mega'   => __( 'Mega menus', 'tadl' ),
	);
}

function tadl_get_navigation_mode() {
	$value = get_option( 'tadl_navigation_mode', 'simple' );
	return is_string( $value ) && isset( tadl_navigation_mode_choices()[ $value ] ) ? $value : 'simple';
}

function tadl_sanitize_navigation_mode( $value ) {
	if ( is_string( $value ) && isset( tadl_navigation_mode_choices()[ $value ] ) ) {
		return $value;
	}

	add_settings_error( 'tadl_navigation_mode', 'tadl_invalid_navigation_mode', __( 'Choose an available navigation mode.', 'tadl' ) );
	return tadl_get_navigation_mode();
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
		'tadl_navigation_mode',
		array(
			'type'              => 'string',
			'default'           => 'simple',
			'sanitize_callback' => 'tadl_sanitize_navigation_mode',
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
}
add_action( 'admin_init', 'tadl_register_theme_options' );

add_filter(
	'option_page_capability_tadl-options',
	static function () {
		return 'edit_theme_options';
	}
);

function tadl_add_theme_options_page() {
	$page_hook = add_theme_page(
		__( 'TADL Options', 'tadl' ),
		__( 'TADL Options', 'tadl' ),
		'edit_theme_options',
		'tadl-options',
		'tadl_render_theme_options_page'
	);
	if ( $page_hook ) {
		add_action(
			'admin_enqueue_scripts',
			static function ( $hook_suffix ) use ( $page_hook ) {
				if ( $page_hook !== $hook_suffix ) {
					return;
				}

				$version = wp_get_theme( get_template() )->get( 'Version' );
				wp_enqueue_style( 'tadl-options-admin', get_theme_file_uri( 'assets/options-admin.css' ), array( 'dashicons' ), $version );
				wp_enqueue_script( 'tadl-options-admin', get_theme_file_uri( 'assets/options-admin.js' ), array(), $version, true );
			}
		);
	}
}
add_action( 'admin_menu', 'tadl_add_theme_options_page' );

function tadl_theme_options_sections() {
	return array(
		'header'   => array(
			'title'       => __( 'Header', 'tadl' ),
			'description' => __( 'Configure search, navigation, and links at the top of the site.', 'tadl' ),
			'icon'        => 'dashicons-layout',
			'card_title'  => __( 'Header links', 'tadl' ),
			'fields'      => array(
				'utility_links'      => array(
					__( 'Show utility links', 'tadl' ),
					__( 'Hours & Locations, How Do I?, and My Account.', 'tadl' ),
				),
				'primary_navigation' => array(
					__( 'Show primary navigation', 'tadl' ),
					__( 'Display the main library menu below the wordmark.', 'tadl' ),
				),
			),
		),
		'homepage' => array(
			'title'       => __( 'Homepage', 'tadl' ),
			'description' => __( 'Choose which sections to show on the front page.', 'tadl' ),
			'icon'        => 'dashicons-admin-home',
			'card_title'  => __( 'Front page sections', 'tadl' ),
			'fields'      => array(
				'library_services' => array(
					__( 'Show library services', 'tadl' ),
					__( 'Display quick links to library services and resources.', 'tadl' ),
				),
				'news_updates'     => array(
					__( 'Show News & Updates', 'tadl' ),
					__( 'Display the latest WordPress posts on the front page.', 'tadl' ),
				),
			),
		),
		'footer'   => array(
			'title'       => __( 'Footer', 'tadl' ),
			'description' => __( 'Control what appears alongside the footer links.', 'tadl' ),
			'icon'        => 'dashicons-align-wide',
			'card_title'  => __( 'Footer artwork', 'tadl' ),
			'fields'      => array(
				'branch_graphic' => array(
					__( 'Show branch graphic', 'tadl' ),
					__( 'Display the illustrated link to library locations.', 'tadl' ),
				),
			),
		),
		'editor'   => array(
			'title'       => __( 'Site Editor', 'tadl' ),
			'description' => __( 'Edit individual pages and manage the shared design of the site.', 'tadl' ),
			'icon'        => 'dashicons-admin-customizer',
		),
	);
}

function tadl_render_radio_choices( $name, $mode, $choices, $descriptions ) {
	?>
	<div class="tadl-options-radio-grid">
		<?php foreach ( $choices as $value => $label ) : ?>
			<?php $id = $name . '_' . $value; ?>
			<label class="tadl-options-radio" for="<?php echo esc_attr( $id ); ?>">
				<input type="radio" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $value ); ?>"
					aria-labelledby="<?php echo esc_attr( $id . '_title' ); ?>" aria-describedby="<?php echo esc_attr( $id . '_description' ); ?>" <?php checked( $mode, $value ); ?>>
				<span class="tadl-options-radio-copy">
					<span class="tadl-options-radio-title" id="<?php echo esc_attr( $id . '_title' ); ?>"><?php echo esc_html( $label ); ?></span>
					<span class="tadl-options-radio-description" id="<?php echo esc_attr( $id . '_description' ); ?>"><?php echo esc_html( $descriptions[ $value ] ); ?></span>
				</span>
			</label>
		<?php endforeach; ?>
	</div>
	<?php
}

function tadl_render_search_mode_field() {
	$descriptions = array(
		'both'    => __( 'Let visitors choose between the two search destinations.', 'tadl' ),
		'catalog' => __( 'Search the library catalog for books and other materials.', 'tadl' ),
		'website' => __( 'Search pages and posts on this WordPress site.', 'tadl' ),
		'hidden'  => __( 'Remove the search area from the header.', 'tadl' ),
	);
	?>
	<div class="tadl-options-card">
		<fieldset>
			<legend><?php esc_html_e( 'Header search', 'tadl' ); ?></legend>
			<?php tadl_render_radio_choices( 'tadl_search_mode', tadl_get_search_mode(), tadl_search_mode_choices(), $descriptions ); ?>
		</fieldset>
	</div>
	<?php
}

function tadl_render_navigation_mode_field( $preview ) {
	$descriptions = array(
		'simple' => __( 'Use the standard navigation with links and dropdown submenus.', 'tadl' ),
		'mega'   => __( 'Organize links into wide panels with columns and optional icons.', 'tadl' ),
	);
	$editor = add_query_arg(
		$preview + array(
			'postType' => 'wp_template_part',
			'postId'   => get_stylesheet() . '//mega-navigation',
			'canvas'   => 'edit',
		),
		admin_url( 'site-editor.php' )
	);
	?>
	<div class="tadl-options-card">
		<fieldset aria-describedby="tadl-navigation-mode-help">
			<legend><?php esc_html_e( 'Primary navigation style', 'tadl' ); ?></legend>
			<p id="tadl-navigation-mode-help">
				<?php
				printf(
					/* translators: %s: A link to the Mega navigation template part. */
					esc_html__( 'The visibility switch below applies to both styles. Edit %s in the Site Editor.', 'tadl' ),
					'<a href="' . esc_url( $editor ) . '">' . esc_html__( 'Mega navigation', 'tadl' ) . '</a>'
				);
				?>
			</p>
			<?php tadl_render_radio_choices( 'tadl_navigation_mode', tadl_get_navigation_mode(), tadl_navigation_mode_choices(), $descriptions ); ?>
		</fieldset>
	</div>
	<?php
}

function tadl_render_visibility_field( $key, $label, $description, $visible ) {
	$id   = 'tadl_show_' . $key;
	$name = 'tadl_section_visibility[' . $key . ']';
	?>
	<input type="hidden" name="<?php echo esc_attr( $name ); ?>" value="0">
	<label class="tadl-options-toggle-row" for="<?php echo esc_attr( $id ); ?>">
		<span class="tadl-options-toggle-copy">
			<span class="tadl-options-toggle-title" id="<?php echo esc_attr( $id . '_title' ); ?>"><?php echo esc_html( $label ); ?></span>
			<span class="tadl-options-toggle-description" id="<?php echo esc_attr( $id . '_description' ); ?>"><?php echo esc_html( $description ); ?></span>
		</span>
		<span class="tadl-options-switch">
			<input type="checkbox" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" value="1"
				aria-labelledby="<?php echo esc_attr( $id . '_title' ); ?>" aria-describedby="<?php echo esc_attr( $id . '_description' ); ?>" <?php checked( $visible ); ?>>
			<span class="tadl-options-switch-track" aria-hidden="true"></span>
		</span>
	</label>
	<?php
}

function tadl_render_editor_shortcuts( $preview ) {
	$editor    = admin_url( 'site-editor.php' );
	$shortcuts = array(
		'template-parts' => array(
			'url'         => add_query_arg( $preview + array( 'postType' => 'wp_template_part' ), $editor ),
			'icon'        => 'dashicons-layout',
			'title'       => __( 'Header and footer', 'tadl' ),
			'description' => __( 'Edit the logo, utility links, and footer content.', 'tadl' ),
		),
		'navigation' => array(
			'url'         => add_query_arg( $preview + array( 'postType' => 'wp_navigation' ), $editor ),
			'icon'        => 'dashicons-menu',
			'title'       => __( 'Simple navigation', 'tadl' ),
			'description' => __( 'Manage links and dropdowns in the standard menu.', 'tadl' ),
		),
		'styles' => array(
			'url'         => add_query_arg( $preview + array( 'path' => '/wp_global_styles' ), $editor ),
			'icon'        => 'dashicons-admin-appearance',
			'title'       => __( 'Global styles', 'tadl' ),
			'description' => __( 'Set site-wide colors, typography, and spacing.', 'tadl' ),
		),
		'templates' => array(
			'url'         => add_query_arg( $preview + array( 'postType' => 'wp_template' ), $editor ),
			'icon'        => 'dashicons-screenoptions',
			'title'       => __( 'Templates', 'tadl' ),
			'description' => __( 'Edit shared layouts for pages, posts, and archives.', 'tadl' ),
		),
	);

	if ( current_user_can( 'edit_pages' ) ) {
		$shortcuts = array(
			'pages' => array(
				'url'         => add_query_arg( $preview + array( 'post_type' => 'page' ), admin_url( 'edit.php' ) ),
				'icon'        => 'dashicons-edit-page',
				'title'       => __( 'Edit pages', 'tadl' ),
				'description' => __( 'Arrange the content and layout of a page with WordPress blocks and patterns.', 'tadl' ),
			),
		) + $shortcuts;
	}
	?>
	<div class="tadl-options-shortcuts">
		<?php foreach ( $shortcuts as $key => $shortcut ) : ?>
			<?php $id = 'tadl-options-shortcut-' . $key; ?>
			<a class="tadl-options-shortcut<?php echo 'pages' === $key ? ' tadl-options-shortcut-pages' : ''; ?>"
				href="<?php echo esc_url( $shortcut['url'] ); ?>"
				aria-labelledby="<?php echo esc_attr( $id ); ?>" aria-describedby="<?php echo esc_attr( $id . '-description' ); ?>">
				<span class="dashicons <?php echo esc_attr( $shortcut['icon'] ); ?>" aria-hidden="true"></span>
				<span class="tadl-options-shortcut-copy">
					<span class="tadl-options-shortcut-title" id="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $shortcut['title'] ); ?></span>
					<span class="tadl-options-shortcut-description" id="<?php echo esc_attr( $id . '-description' ); ?>"><?php echo esc_html( $shortcut['description'] ); ?></span>
				</span>
				<span class="dashicons dashicons-arrow-right-alt2 tadl-options-shortcut-arrow" aria-hidden="true"></span>
			</a>
		<?php endforeach; ?>
	</div>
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

	$preview    = tadl_theme_preview_args();
	$action     = add_query_arg( $preview, admin_url( 'options.php' ) );
	$home       = add_query_arg( $preview, home_url( '/' ) );
	$sections   = tadl_theme_options_sections();
	$visibility = tadl_get_section_visibility();
	?>
	<div class="tadl-options wrap" data-tadl-options>
		<header class="tadl-options-header">
			<div class="tadl-options-heading">
				<img class="tadl-options-wordmark" src="<?php echo esc_url( get_theme_file_uri( 'assets/tadl-logo.svg' ) ); ?>" alt="" width="397" height="141">
				<div class="tadl-options-heading-copy">
					<h1><?php esc_html_e( 'TADL Options', 'tadl' ); ?></h1>
					<p><?php esc_html_e( 'Manage search, navigation, and the sections visitors see across your library site.', 'tadl' ); ?></p>
				</div>
			</div>
			<a class="tadl-options-preview" href="<?php echo esc_url( $home ); ?>">
				<span class="dashicons dashicons-visibility" aria-hidden="true"></span>
				<?php esc_html_e( 'Preview site', 'tadl' ); ?>
			</a>
		</header>
		<hr class="wp-header-end">
		<?php settings_errors(); ?>
		<form class="tadl-options-form" action="<?php echo esc_url( $action ); ?>" method="post" data-tadl-form>
			<?php settings_fields( 'tadl-options' ); ?>
			<div class="tadl-options-layout">
				<nav class="tadl-options-nav" aria-label="<?php esc_attr_e( 'Theme options sections', 'tadl' ); ?>">
					<?php foreach ( $sections as $key => $section ) : ?>
						<a href="<?php echo esc_attr( '#tadl-options-' . $key ); ?>" data-tadl-section="<?php echo esc_attr( $key ); ?>">
							<span class="dashicons <?php echo esc_attr( $section['icon'] ); ?>" aria-hidden="true"></span>
							<span class="tadl-options-nav-label"><?php echo esc_html( $section['title'] ); ?></span>
						</a>
					<?php endforeach; ?>
				</nav>
				<div class="tadl-options-main">
					<?php foreach ( $sections as $key => $section ) : ?>
						<?php $panel_id = 'tadl-options-' . $key; ?>
						<section class="tadl-options-panel" id="<?php echo esc_attr( $panel_id ); ?>" aria-labelledby="<?php echo esc_attr( $panel_id . '-title' ); ?>" data-tadl-panel="<?php echo esc_attr( $key ); ?>">
							<div class="tadl-options-panel-heading">
								<h2 id="<?php echo esc_attr( $panel_id . '-title' ); ?>"><?php echo esc_html( $section['title'] ); ?></h2>
								<p><?php echo esc_html( $section['description'] ); ?></p>
							</div>
							<?php if ( 'header' === $key ) : ?>
								<?php tadl_render_search_mode_field(); ?>
								<?php tadl_render_navigation_mode_field( $preview ); ?>
							<?php endif; ?>
							<?php if ( isset( $section['fields'] ) ) : ?>
								<div class="tadl-options-card">
									<h3><?php echo esc_html( $section['card_title'] ); ?></h3>
									<?php foreach ( $section['fields'] as $field => list( $label, $description ) ) : ?>
										<?php tadl_render_visibility_field( $field, $label, $description, $visibility[ $field ] ); ?>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>
							<?php if ( 'editor' === $key ) : ?>
								<?php tadl_render_editor_shortcuts( $preview ); ?>
							<?php endif; ?>
						</section>
					<?php endforeach; ?>
					<div class="tadl-options-actions">
						<span role="status" data-tadl-dirty hidden><?php esc_html_e( 'Unsaved changes', 'tadl' ); ?></span>
						<button class="button button-primary tadl-options-save" type="submit"><?php esc_html_e( 'Save Changes', 'tadl' ); ?></button>
					</div>
				</div>
			</div>
		</form>
	</div>
	<?php
}

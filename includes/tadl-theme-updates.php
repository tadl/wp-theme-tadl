<?php
/**
 * Copy into the theme's includes directory and register from its functions.php:
 * ( require __DIR__ . '/includes/tadl-theme-updates.php' )( __DIR__ );
 *
 * WordPress 6.1+ loads this hook when the theme or its child is active.
 * Passing the theme's own directory also lets an MU plugin register inactive themes.
 */

defined( 'ABSPATH' ) || exit;

return static function ( $theme_directory ) {
	$slug = basename( $theme_directory );
	$host = 'https://wordpress.tools.tadl.org';
	$url  = $host . '/themes/' . $slug;

	add_filter(
		'update_themes_wordpress.tools.tadl.org',
		static function ( $update, $headers, $stylesheet ) use ( $slug, $host, $url ) {
			if ( $stylesheet !== $slug || ( $headers['UpdateURI'] ?? null ) !== $url ) {
				return $update;
			}

			$result = wp_safe_remote_get(
				$host . '/updates/themes/' . $slug . '.json',
				array(
					'timeout'             => 5,
					'redirection'         => 0,
					'limit_response_size' => 32768,
				)
			);
			if ( is_wp_error( $result ) || 200 !== wp_remote_retrieve_response_code( $result ) ) {
				return $update;
			}

			$data = json_decode( wp_remote_retrieve_body( $result ), true );
			if ( ! is_array( $data ) || ( $data['id'] ?? null ) !== $url || ( $data['url'] ?? null ) !== $url
				|| ( $data['theme'] ?? null ) !== $slug || ( $data['slug'] ?? null ) !== $slug
				|| ! isset( $data['version'] ) || ! is_string( $data['version'] )
				|| ! preg_match( '/^[0-9]+(?:\.[0-9]+)*$/D', $data['version'] )
				|| ( $data['package'] ?? null ) !== $host . '/downloads/themes/' . $slug . '/' . $data['version'] . '.zip' ) {
				return $update;
			}

			return array_intersect_key(
				$data,
				array_flip( array( 'id', 'theme', 'version', 'url', 'package', 'requires', 'requires_php', 'tested' ) )
			);
		},
		10,
		3
	);
};

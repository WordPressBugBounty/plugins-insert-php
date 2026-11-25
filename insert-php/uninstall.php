<?php
/**
 * If uninstall.php is not called by WordPress, die.
 */
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	die;
}
// @formatter:off

/**
 * Uninstall function to clean up plugin data.
 */
function winp_uninstall() {
	global $wpdb;

	$post_type = 'wbcr-snippets';
	$taxonomy  = 'wbcr-snippet-tags';

	$snippets = get_posts(
		[
			'post_type'   => $post_type,
			'post_status' => [ 'publish', 'pending', 'draft', 'auto-draft', 'future', 'private', 'inherit', 'trash' ],
			'numberposts' => - 1,
		] 
	);

	if ( ! empty( $snippets ) ) {
		foreach ( (array) $snippets as $snippet ) {
			wp_delete_post( $snippet->ID, true );
		}
	}

	$query = 'SELECT t.name, t.term_id
            FROM ' . $wpdb->terms . ' AS t
            INNER JOIN ' . $wpdb->term_taxonomy . ' AS tt
            ON t.term_id = tt.term_id
            WHERE tt.taxonomy = "' . $taxonomy . '"';

	$terms = $wpdb->get_results( $query );
	if ( ! empty( $terms ) ) {
		if ( ! taxonomy_exists( $taxonomy ) ) {
			register_taxonomy( $taxonomy, $post_type, [] );
		}
		foreach ( $terms as $term ) {
			wp_delete_term( $term->term_id, $taxonomy );
		}

		unregister_taxonomy( $taxonomy );
	}

	$upload_dir = wp_upload_dir( null, false );
	$css_js_dir = $upload_dir['basedir'] . '/winp-css-js';

	if ( is_dir( $css_js_dir ) ) {
		foreach ( [ '*.css', '*.js', 'index.php' ] as $pattern ) {
			foreach ( (array) glob( $css_js_dir . '/' . $pattern ) as $file ) {
				wp_delete_file( $file );
			}
		}

		if ( ! function_exists( 'WP_Filesystem' ) ) {
			require_once ABSPATH . 'wp-admin/includes/file.php';
		}
		global $wp_filesystem;
		if ( WP_Filesystem() ) {
			$wp_filesystem->rmdir( $css_js_dir );
		}
	}

	// Remove plugin options.
	$wpdb->query( "DELETE FROM {$wpdb->prefix}options WHERE option_name LIKE 'wbcr_inp_%';" );

	foreach ( [ 'winp_pending_error_notices', 'winp_emailed_errors', 'winp_dismissed_notices' ] as $option ) {
		delete_option( $option );
	}
	delete_transient( 'winp_premium_version_incompatible' );
	delete_metadata( 'user', 0, 'wbcr_inp_current_snippets', '', true );
}

if ( is_multisite() ) {
	global $wpdb, $wp_version;

	$wpdb->query( "DELETE FROM {$wpdb->sitemeta} WHERE meta_key LIKE 'wbcr_inp_%';" );

	$blogs = $wpdb->get_col( "SELECT blog_id FROM $wpdb->blogs" );

	if ( ! empty( $blogs ) ) {
		foreach ( $blogs as $blog_id ) {
			switch_to_blog( $blog_id );

			winp_uninstall();

			restore_current_blog();
		}
	}
} elseif ( get_option( 'wbcr_inp_complete_uninstall', true ) ) {
		winp_uninstall();
}
// @formatter:on

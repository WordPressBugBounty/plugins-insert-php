<?php
/**
 * Ajax requests handler
 *
 * @package Woody_Code_Snippets
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Returns a list of available roles.
 */
function wbcr_inp_ajax_get_user_roles() {
	if ( ! WINP_Plugin::app()->current_user_car() ) {
		wp_die( - 1, 403 );
	}

	$snippet_id = WINP_HTTP::post( 'snippet_id', 0, 'intval' );

	check_admin_referer( 'wbcr_inp_snippet_' . $snippet_id . '_conditions_metabox' );

	$result = [
		'values' => WINP_Condition_Options::get_user_roles(),
	];

	echo json_encode( $result );
	exit;
}

add_action( 'wp_ajax_wbcr_inp_ajax_get_user_roles', 'wbcr_inp_ajax_get_user_roles' );

/**
 * Returns a list of public post types.
 */
function wbcr_inp_ajax_get_post_types() {

	if ( ! WINP_Plugin::app()->current_user_car() ) {
		wp_die( - 1, 403 );
	}

	$snippet_id = WINP_HTTP::post( 'snippet_id', 0, 'intval' );

	check_admin_referer( 'wbcr_inp_snippet_' . $snippet_id . '_conditions_metabox' );

	$result = [
		'values' => WINP_Condition_Options::get_post_types(),
	];

	echo json_encode( $result );
	exit;
}

add_action( 'wp_ajax_wbcr_inp_ajax_get_post_types', 'wbcr_inp_ajax_get_post_types' );

/**
 * Returns a list of public taxonomies.
 */
function wbcr_inp_ajax_get_taxonomies() {

	if ( ! WINP_Plugin::app()->current_user_car() ) {
		wp_die( - 1, 403 );
	}

	$snippet_id = WINP_HTTP::post( 'snippet_id', 0, 'intval' );

	check_admin_referer( 'wbcr_inp_snippet_' . $snippet_id . '_conditions_metabox' );

	$result = [
		'values' => WINP_Condition_Options::get_taxonomies(),
	];

	echo json_encode( $result );
	exit;
}

add_action( 'wp_ajax_wbcr_inp_ajax_get_taxonomies', 'wbcr_inp_ajax_get_taxonomies' );

/**
 * Returns a list of page list values
 */
function wbcr_inp_ajax_get_page_list() {

	if ( ! WINP_Plugin::app()->current_user_car() ) {
		wp_die( - 1, 403 );
	}

	$snippet_id = WINP_HTTP::post( 'snippet_id', 0, 'intval' );

	check_admin_referer( 'wbcr_inp_snippet_' . $snippet_id . '_conditions_metabox' );

	$result = [
		'values' => WINP_Condition_Options::get_page_list(),
	];

	echo json_encode( $result );
	exit;
}

add_action( 'wp_ajax_wbcr_inp_ajax_get_page_list', 'wbcr_inp_ajax_get_page_list' );

/**
 * Save the Permalink slug
 */
function wbcr_inp_ajax_save_permalink() {

	if ( ! WINP_Plugin::app()->current_user_car() ) {
		wp_die( - 1, 403 );
	}

	check_ajax_referer( 'winp-permalink', 'winp_permalink_nonce' );

	$code_id   = WINP_HTTP::post( 'code_id', 0 );
	$permalink = WINP_HTTP::post( 'permalink', null, true );
	$slug      = WINP_HTTP::post( 'new_slug', null, 'sanitize_file_name' );
	$filetype  = WINP_HTTP::post( 'filetype', 'css', true );

	WINP_Helper::updateMetaOption( $code_id, 'filetype', $filetype );

	if ( empty( $slug ) ) {
		$slug = (string) $code_id;
		WINP_Helper::updateMetaOption( $code_id, 'css_js_slug', '' );
	} else {
		WINP_Helper::updateMetaOption( $code_id, 'css_js_slug', $slug );
	}
	WINP_Plugin::app()->get_common_object()->edit_form_before_permalink( $slug, $permalink, $filetype );

	wp_die();
}

add_action( 'wp_ajax_winp_permalink', 'wbcr_inp_ajax_save_permalink' );

/**
 * Validate snippet code before saving (AJAX).
 * 
 * @return void
 */
function wbcr_inp_ajax_validate_snippet() {
	if ( ! WINP_Plugin::app()->current_user_car() ) {
		wp_send_json_error( [ 'message' => __( 'You don\'t have permission to perform this action. Contact your administrator.', 'insert-php' ) ], 403 );
	}

	$post_id = WINP_HTTP::post( 'post_id', 0, 'intval' );
	
	check_ajax_referer( 'winp_validate_snippet_' . $post_id, 'nonce' );

	$snippet_code = WINP_HTTP::post( 'snippet_code', '', false );
	$snippet_type = WINP_HTTP::post( 'snippet_type', WINP_SNIPPET_TYPE_PHP, true );

	// Only validate executable PHP snippets (not text, ad, css, js, html).
	if ( WINP_SNIPPET_TYPE_TEXT !== $snippet_type &&
		WINP_SNIPPET_TYPE_AD !== $snippet_type &&
		WINP_SNIPPET_TYPE_CSS !== $snippet_type &&
		WINP_SNIPPET_TYPE_JS !== $snippet_type &&
		WINP_SNIPPET_TYPE_HTML !== $snippet_type ) {

		$snippet_code = stripslashes( $snippet_code );

		$validation = WINP_Code_Validator::validate_code( $snippet_code, $snippet_type );

		if ( ! $validation['valid'] ) {
			wp_send_json_error(
				[
					'valid'   => false,
					'message' => $validation['message'],
				]
			);
		}

		wp_send_json_success( [ 'valid' => true ] );
	} else {
		// No validation needed for this type.
		wp_send_json_success( [ 'valid' => true ] );
	}
}

add_action( 'wp_ajax_wbcr_inp_ajax_validate_snippet', 'wbcr_inp_ajax_validate_snippet' );

<?php
/**
 * Display condition options shared by the snippet editor, its AJAX handlers and the abilities.
 *
 * @package Woody_Code_Snippets
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * WINP_Condition_Options class.
 */
class WINP_Condition_Options {

	/**
	 * Get grouped filter parameters for conditions.
	 *
	 * @return mixed Grouped filter parameters; a filter can return anything, so callers must check the shape.
	 */
	public static function get_grouped_params() {
		$grouped_filter_params = [
			[
				'id'    => 'user',
				'title' => __( 'User', 'insert-php' ),
				'items' => [
					[
						'id'          => 'user-role',
						'title'       => __( 'Role', 'insert-php' ),
						'type'        => 'select',
						'values'      => [
							'type'   => 'ajax',
							'action' => 'wbcr_inp_ajax_get_user_roles',
						],
						'description' => __( 'A role of the user who views your website. The role "guest" is applied to unregistered users.', 'insert-php' ),
					],
					[
						'id'          => 'user-registered',
						'title'       => __( 'Registration Date', 'insert-php' ),
						'type'        => 'date',
						'description' => __( 'The date when the user who views your website was registered. For unregistered users this date always equals to 1 Jan 1970.', 'insert-php' ),
					],
					[
						'id'          => 'user-cookie-name',
						'title'       => __( 'Cookie Name', 'insert-php' ),
						'type'        => 'text',
						'onlyEquals'  => true,
						'description' => __( 'Determines whether the user\'s browser has a cookie with a given name.', 'insert-php' ),
					],
				],
			],
			[
				'id'    => 'location',
				'title' => __( 'Location', 'insert-php' ),
				'items' => [
					[
						'id'          => 'location-page',
						'title'       => __( 'Page URL', 'insert-php' ),
						'type'        => 'text',
						'description' => __( 'The URL of the current page where a user who views your website is located.', 'insert-php' ),
					],
					[
						'id'          => 'location-referrer',
						'title'       => __( 'Current Referrer', 'insert-php' ),
						'type'        => 'text',
						'description' => __( 'A referrer URL that brought the user to the current page.', 'insert-php' ),
					],
					[
						'id'          => 'location-post-type',
						'title'       => __( 'Post type', 'insert-php' ),
						'type'        => 'select',
						'values'      => [
							'type'   => 'ajax',
							'action' => 'wbcr_inp_ajax_get_post_types',
						],
						'description' => __( 'A post type of the current page.', 'insert-php' ),
					],
					[
						'id'          => 'location-taxonomy',
						'title'       => __( 'Category/Tag Archive Page', 'insert-php' ),
						'type'        => 'select',
						'values'      => [
							'type'   => 'ajax',
							'action' => 'wbcr_inp_ajax_get_taxonomies',
						],
						'description' => __( 'A taxonomy archive page.', 'insert-php' ),
					],
					[
						'id'          => 'page-taxonomy',
						'title'       => __( 'Categories or Tags assigned to this page', 'insert-php' ),
						'type'        => 'select',
						'values'      => [
							'type'   => 'ajax',
							'action' => 'wbcr_inp_ajax_get_taxonomies',
						],
						'description' => __( 'A taxonomy of the current page.', 'insert-php' ),
					],
					[
						'id'          => 'location-some-page',
						'title'       => __( 'Page', 'insert-php' ),
						'type'        => 'select',
						'values'      => [
							'type'   => 'ajax',
							'action' => 'wbcr_inp_ajax_get_page_list',
						],
						'description' => __( 'Select from a list of specific pages.', 'insert-php' ),
					],
				],
			],
			[
				'id'    => 'technology',
				'title' => __( 'Technology', 'insert-php' ) . ' (PRO)',
				'items' => [
					[
						'id'          => 'technology-addblocker',
						'title'       => __( 'Addblocker', 'insert-php' ),
						'type'        => 'disabled',
						'description' => __( 'Determines whether the user uses an ad blocker on the website.', 'insert-php' ),
					],
					[
						'id'          => 'technology-browser',
						'title'       => __( 'Browser', 'insert-php' ),
						'type'        => 'disabled',
						'description' => __( 'Determines whether the user uses the selected browser.', 'insert-php' ),
					],
					[
						'id'          => 'technology-use-cookie',
						'title'       => __( 'Use cookie', 'insert-php' ),
						'type'        => 'disabled',
						'description' => __( 'Determines whether the user uses cookies on the website.', 'insert-php' ),
					],
					[
						'id'          => 'technology-use-javascript',
						'title'       => __( 'Use JavaScript', 'insert-php' ),
						'type'        => 'disabled',
						'description' => __( 'Determines whether the user uses JavaScript on the website.', 'insert-php' ),
					],
					[
						'id'          => 'technology-operating-system',
						'title'       => __( 'Operating system', 'insert-php' ),
						'type'        => 'disabled',
						'description' => __( 'Determines whether the user uses the selected OS.', 'insert-php' ),
					],
					[
						'id'          => 'technology-device-type',
						'title'       => __( 'Device type', 'insert-php' ),
						'type'        => 'disabled',
						'description' => __( 'Determines whether the user uses the selected device type.', 'insert-php' ),
					],
				],
			],
			[
				'id'    => 'auditory',
				'title' => __( 'Auditory', 'insert-php' ) . ' (PRO)',
				'items' => [
					[
						'id'          => 'auditory-country',
						'title'       => __( 'User country', 'insert-php' ),
						'type'        => 'disabled',
						'description' => __( 'Geolocation', 'insert-php' ),
					],
					[
						'id'          => 'auditory-viewing',
						'title'       => __( 'Viewing depth', 'insert-php' ),
						'type'        => 'disabled',
						'description' => __( 'Pages viewed in current session', 'insert-php' ),
					],
					[
						'id'          => 'auditory-attendance',
						'title'       => __( 'By Date', 'insert-php' ),
						'type'        => 'disabled',
						'description' => __( 'Time period when the user visited', 'insert-php' ),
					],
					[
						'id'          => 'auditory-visits',
						'title'       => __( 'Total number of visits', 'insert-php' ),
						'type'        => 'disabled',
						'description' => __( 'Total visits by this user', 'insert-php' ),
					],
				],
			],
		];

		return apply_filters( 'wbcr/inp/visibility/filter_params', $grouped_filter_params );
	}

	/**
	 * Get the allowed values of the user role condition.
	 *
	 * @return array<int, array<string, string>>
	 */
	public static function get_user_roles() {
		global $wp_roles;

		$roles = $wp_roles->roles;

		$values = [];
		foreach ( $roles as $role_id => $role ) {
			$values[] = [
				'value' => $role_id,
				'title' => $role['name'],
			];
		}

		$values[] = [
			'value' => 'guest',
			'title' => __( 'Guest', 'insert-php' ),
		];

		return $values;
	}

	/**
	 * Get the allowed values of the post type condition.
	 *
	 * @return array<int, array<string, string>>
	 */
	public static function get_post_types() {
		$values     = [];
		$post_types = get_post_types( [ 'public' => true ], 'objects' );
		if ( ! empty( $post_types ) ) {
			foreach ( $post_types as $key => $value ) {
				$values[] = [
					'value' => $key,
					'title' => $value->label,
				];
			}
		}

		return $values;
	}

	/**
	 * Get the allowed values of the taxonomy conditions.
	 *
	 * @return array<int, array<string, mixed>>
	 */
	public static function get_taxonomies() {
		$values     = [];
		$categories = get_categories( [ 'hide_empty' => false ] );

		if ( ! empty( $categories ) ) {
			foreach ( $categories as $cat ) {
				$values[] = [
					'value' => $cat->term_id,
					'title' => $cat->name,
				];
			}
		}

		return $values;
	}

	/**
	 * Get the allowed values of the page condition, grouped by group label.
	 *
	 * @return array<string, array<int, array<string, mixed>>>
	 */
	public static function get_page_list() {
		$is_woo   = WINP_Helper::is_woo_active();
		$woo_desc = $is_woo ? '' : __( '(not active)', 'insert-php' );

		return [
			__( 'Basic', 'insert-php' )                   => [
				[
					'value' => 'base_web',
					'title' => __( 'Entire Website', 'insert-php' ),
				],
				[
					'value' => 'base_sing',
					'title' => __( 'All Single Posts & Pages', 'insert-php' ),
				],
				[
					'value' => 'base_arch',
					'title' => __( 'All Archive Pages', 'insert-php' ),
				],
			],
			__( 'Special Pages', 'insert-php' )           => [
				[
					'value' => 'spec_404',
					'title' => __( '404 Page', 'insert-php' ),
				],
				[
					'value' => 'spec_search',
					'title' => __( 'Search Page', 'insert-php' ),
				],
				[
					'value' => 'spec_blog',
					'title' => __( 'Blog/Posts Page', 'insert-php' ),
				],
				[
					'value' => 'spec_front',
					'title' => __( 'Front Page', 'insert-php' ),
				],
				[
					'value' => 'spec_date',
					'title' => __( 'Date Archive', 'insert-php' ),
				],
				[
					'value' => 'spec_auth',
					'title' => __( 'Author Archive', 'insert-php' ),
				],
			],
			__( 'Posts', 'insert-php' )                   => [
				[
					'value' => 'post_all',
					'title' => __( 'All Posts', 'insert-php' ),
				],
				[
					'value' => 'post_arch',
					'title' => __( 'All Posts Archive', 'insert-php' ),
				],
				[
					'value' => 'post_cat',
					'title' => __( 'All Categories Archive', 'insert-php' ),
				],
				[
					'value' => 'post_tag',
					'title' => __( 'All Tags Archive', 'insert-php' ),
				],
			],
			__( 'Pages', 'insert-php' )                   => [
				[
					'value' => 'page_all',
					'title' => __( 'All Pages', 'insert-php' ),
				],
				[
					'value' => 'page_arch',
					'title' => __( 'All Pages Archive', 'insert-php' ),
				],
			],
			__( 'WooCommerce', 'insert-php' ) . $woo_desc => [
				[
					'value'    => 'woo_product',
					'title'    => __( 'Product', 'insert-php' ),
					'disabled' => ! $is_woo,
				],
				[
					'value'    => 'woo_cart',
					'title'    => __( 'Cart Page', 'insert-php' ),
					'disabled' => ! $is_woo,
				],
				[
					'value'    => 'woo_checkout',
					'title'    => __( 'Checkout Page', 'insert-php' ),
					'disabled' => ! $is_woo,
				],
				[
					'value'    => 'woo_checkout_pay',
					'title'    => __( 'Checkout Payment Page', 'insert-php' ),
					'disabled' => ! $is_woo,
				],
				[
					'value'    => 'woo_arch',
					'title'    => __( 'All Products Page', 'insert-php' ),
					'disabled' => ! $is_woo,
				],
				[
					'value'    => 'woo_cat',
					'title'    => __( 'Product Category Page', 'insert-php' ),
					'disabled' => ! $is_woo,
				],
				[
					'value'    => 'woo_tag',
					'title'    => __( 'Product Tag Page', 'insert-php' ),
					'disabled' => ! $is_woo,
				],
			],
		];
	}

	/**
	 * Get the values an AJAX source provides.
	 *
	 * @param string $action AJAX action name.
	 *
	 * @return array<int, array<string, mixed>>|array<string, array<int, array<string, mixed>>>|null Null when neither the free plugin nor a filter knows the action.
	 */
	public static function get_values_for_action( $action ) {
		switch ( $action ) {
			case 'wbcr_inp_ajax_get_user_roles':
				return self::get_user_roles();
			case 'wbcr_inp_ajax_get_post_types':
				return self::get_post_types();
			case 'wbcr_inp_ajax_get_taxonomies':
				return self::get_taxonomies();
			case 'wbcr_inp_ajax_get_page_list':
				return self::get_page_list();
			default:
				/**
				 * Filters the values of an AJAX source the free plugin does not know.
				 *
				 * @param array<int, array<string, mixed>>|null $values Null, or a flat list of entries with a "value" and a "title".
				 * @param string                                $action AJAX action name.
				 */
				$values = apply_filters( 'wbcr/inp/condition_options/values_for_action', null, $action );

				return is_array( $values ) ? $values : null;
		}
	}

	/**
	 * Get the operators the editor offers for a condition param.
	 *
	 * @param array<string, mixed> $param Param definition with a "type" and an optional "onlyEquals".
	 *
	 * @return string[]
	 */
	public static function get_operators( array $param ) {
		$type = isset( $param['type'] ) ? (string) $param['type'] : '';

		if ( 'select' === $type || ! empty( $param['onlyEquals'] ) ) {
			return [ 'equals', 'notequal' ];
		}

		switch ( $type ) {
			case 'date':
				return [ 'equals', 'notequal', 'younger', 'older', 'between' ];
			case 'date-between':
			case 'time-range':
				return [ 'equals' ];
			case 'disabled':
				return [];
			case 'integer':
				return [ 'equals', 'notequal', 'less', 'greater', 'between' ];
			default:
				return [ 'equals', 'notequal', 'contains', 'notcontain' ];
		}
	}
}

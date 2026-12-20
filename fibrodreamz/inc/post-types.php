<?php
/**
 * Custom post types and taxonomies.
 *
 * @package Fibrodreamz
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register content types.
 */
function fd_register_content_types() {
	register_post_type(
		'fd_product',
		array(
			'labels'        => array(
				'name'               => __( 'Products', 'fibrodreamz' ),
				'singular_name'      => __( 'Product', 'fibrodreamz' ),
				'add_new_item'       => __( 'Add New Product', 'fibrodreamz' ),
				'edit_item'          => __( 'Edit Product', 'fibrodreamz' ),
				'all_items'          => __( 'All Products', 'fibrodreamz' ),
				'search_items'       => __( 'Search Products', 'fibrodreamz' ),
				'not_found'          => __( 'No products found', 'fibrodreamz' ),
				'featured_image'     => __( 'Main product image', 'fibrodreamz' ),
				'set_featured_image' => __( 'Set main product image', 'fibrodreamz' ),
			),
			'public'        => true,
			'has_archive'   => 'products',
			'rewrite'       => array(
				'slug'       => 'product',
				'with_front' => false,
			),
			'menu_icon'     => 'dashicons-products',
			'menu_position' => 20,
			'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes' ),
			'show_in_rest'  => true,
		)
	);

	register_taxonomy(
		'fd_product_cat',
		'fd_product',
		array(
			'labels'            => array(
				'name'          => __( 'Product Categories', 'fibrodreamz' ),
				'singular_name' => __( 'Product Category', 'fibrodreamz' ),
				'menu_name'     => __( 'Categories', 'fibrodreamz' ),
				'add_new_item'  => __( 'Add New Category', 'fibrodreamz' ),
			),
			'hierarchical'      => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array(
				'slug'         => 'product-category',
				'with_front'   => false,
				'hierarchical' => true,
			),
		)
	);

	register_taxonomy(
		'fd_product_type',
		'fd_product',
		array(
			'labels'            => array(
				'name'          => __( 'Product Types', 'fibrodreamz' ),
				'singular_name' => __( 'Product Type', 'fibrodreamz' ),
				'menu_name'     => __( 'Types / Materials', 'fibrodreamz' ),
				'add_new_item'  => __( 'Add New Type', 'fibrodreamz' ),
			),
			'description'       => __( 'Material or construction type, e.g. Coir, Latex, Spring, Foam.', 'fibrodreamz' ),
			'hierarchical'      => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array(
				'slug'       => 'product-type',
				'with_front' => false,
			),
		)
	);

	register_taxonomy(
		'fd_product_usage',
		'fd_product',
		array(
			'labels'            => array(
				'name'          => __( 'Usage', 'fibrodreamz' ),
				'singular_name' => __( 'Usage', 'fibrodreamz' ),
				'menu_name'     => __( 'Usage (Home / Medical…)', 'fibrodreamz' ),
				'add_new_item'  => __( 'Add New Usage', 'fibrodreamz' ),
			),
			'hierarchical'      => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array(
				'slug'       => 'usage',
				'with_front' => false,
			),
		)
	);

	register_post_type(
		'fd_slide',
		array(
			'labels'        => array(
				'name'          => __( 'Hero Slides', 'fibrodreamz' ),
				'singular_name' => __( 'Slide', 'fibrodreamz' ),
				'add_new_item'  => __( 'Add New Slide', 'fibrodreamz' ),
				'edit_item'     => __( 'Edit Slide', 'fibrodreamz' ),
				'featured_image' => __( 'Slide background (1920×760)', 'fibrodreamz' ),
				'set_featured_image' => __( 'Set slide background', 'fibrodreamz' ),
			),
			'public'        => false,
			'show_ui'       => true,
			'menu_icon'     => 'dashicons-images-alt2',
			'menu_position' => 21,
			'supports'      => array( 'title', 'thumbnail', 'page-attributes' ),
		)
	);

	register_post_type(
		'fd_testimonial',
		array(
			'labels'        => array(
				'name'          => __( 'Testimonials', 'fibrodreamz' ),
				'singular_name' => __( 'Testimonial', 'fibrodreamz' ),
				'add_new_item'  => __( 'Add New Testimonial', 'fibrodreamz' ),
				'edit_item'     => __( 'Edit Testimonial', 'fibrodreamz' ),
				'featured_image' => __( 'Customer photo (optional)', 'fibrodreamz' ),
				'set_featured_image' => __( 'Set customer photo', 'fibrodreamz' ),
			),
			'public'        => false,
			'show_ui'       => true,
			'menu_icon'     => 'dashicons-format-quote',
			'menu_position' => 22,
			'supports'      => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
		)
	);

	register_post_type(
		'fd_location',
		array(
			'labels'        => array(
				'name'          => __( 'Locations', 'fibrodreamz' ),
				'singular_name' => __( 'Location', 'fibrodreamz' ),
				'add_new_item'  => __( 'Add Factory / Showroom', 'fibrodreamz' ),
				'edit_item'     => __( 'Edit Location', 'fibrodreamz' ),
			),
			'public'        => false,
			'show_ui'       => true,
			'menu_icon'     => 'dashicons-location',
			'menu_position' => 23,
			'supports'      => array( 'title', 'page-attributes' ),
		)
	);

	register_post_type(
		'fd_enquiry',
		array(
			'labels'          => array(
				'name'          => __( 'Enquiries', 'fibrodreamz' ),
				'singular_name' => __( 'Enquiry', 'fibrodreamz' ),
				'edit_item'     => __( 'View Enquiry', 'fibrodreamz' ),
				'not_found'     => __( 'No enquiries yet.', 'fibrodreamz' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'menu_icon'       => 'dashicons-email-alt',
			'menu_position'   => 24,
			'supports'        => array( 'title' ),
			'capability_type' => 'post',
			'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'    => true,
		)
	);
}
add_action( 'init', 'fd_register_content_types' );

// Flush permalinks once after the theme is activated so /products/ works.
add_action(
	'after_switch_theme',
	function () {
		fd_register_content_types();
		flush_rewrite_rules();
	}
);

/* -------------------------------------------------------------------------
 * Admin list columns.
 * ---------------------------------------------------------------------- */

add_filter(
	'manage_fd_product_posts_columns',
	function ( $cols ) {
		$new = array();
		foreach ( $cols as $key => $label ) {
			if ( 'title' === $key ) {
				$new['fd_thumb'] = '<span class="dashicons dashicons-format-image"></span>';
			}
			$new[ $key ] = $label;
			if ( 'title' === $key ) {
				$new['fd_sku']   = __( 'SKU', 'fibrodreamz' );
				$new['fd_price'] = __( 'Price', 'fibrodreamz' );
				$new['fd_feat']  = '★';
			}
		}
		return $new;
	}
);

add_action(
	'manage_fd_product_posts_custom_column',
	function ( $col, $post_id ) {
		switch ( $col ) {
			case 'fd_thumb':
				echo get_the_post_thumbnail( $post_id, array( 48, 48 ) ); // phpcs:ignore WordPress.Security.EscapeOutput
				break;
			case 'fd_sku':
				echo esc_html( get_post_meta( $post_id, '_fd_sku', true ) );
				break;
			case 'fd_price':
				$p = fd_prices( $post_id );
				if ( $p['discount'] ) {
					echo '<del>' . esc_html( fd_inr( $p['mrp'] ) ) . '</del> ';
				}
				echo '<strong>' . esc_html( fd_inr( $p['price'] ) ) . '</strong>';
				if ( $p['discount'] ) {
					echo ' <em>(' . esc_html( $p['discount'] ) . '% off)</em>';
				}
				break;
			case 'fd_feat':
				echo get_post_meta( $post_id, '_fd_featured', true ) ? '★' : '–';
				break;
		}
	},
	10,
	2
);

add_filter(
	'manage_fd_enquiry_posts_columns',
	function ( $cols ) {
		return array(
			'cb'       => $cols['cb'],
			'title'    => __( 'Name', 'fibrodreamz' ),
			'fd_type'  => __( 'Form', 'fibrodreamz' ),
			'fd_email' => __( 'Email', 'fibrodreamz' ),
			'fd_phone' => __( 'Phone', 'fibrodreamz' ),
			'fd_mail'  => __( 'Email sent', 'fibrodreamz' ),
			'date'     => __( 'Received', 'fibrodreamz' ),
		);
	}
);

add_action(
	'manage_fd_enquiry_posts_custom_column',
	function ( $col, $post_id ) {
		$map = array(
			'fd_type'  => '_fd_form',
			'fd_email' => '_fd_email',
			'fd_phone' => '_fd_phone',
		);
		if ( isset( $map[ $col ] ) ) {
			echo esc_html( ucfirst( (string) get_post_meta( $post_id, $map[ $col ], true ) ) );
		} elseif ( 'fd_mail' === $col ) {
			echo get_post_meta( $post_id, '_fd_mail_sent', true ) ? '✔' : '<span style="color:#b32d2e">✖</span>';
		}
	},
	10,
	2
);

add_filter(
	'manage_fd_testimonial_posts_columns',
	function ( $cols ) {
		$cols['fd_place']  = __( 'Place', 'fibrodreamz' );
		$cols['fd_rating'] = __( 'Rating', 'fibrodreamz' );
		return $cols;
	}
);

add_action(
	'manage_fd_testimonial_posts_custom_column',
	function ( $col, $post_id ) {
		if ( 'fd_place' === $col ) {
			echo esc_html( get_post_meta( $post_id, '_fd_place', true ) );
		} elseif ( 'fd_rating' === $col ) {
			echo esc_html( str_repeat( '★', (int) get_post_meta( $post_id, '_fd_rating', true ) ) );
		}
	},
	10,
	2
);

add_filter(
	'manage_fd_location_posts_columns',
	function ( $cols ) {
		$cols['fd_loc_type'] = __( 'Type', 'fibrodreamz' );
		return $cols;
	}
);

add_action(
	'manage_fd_location_posts_custom_column',
	function ( $col, $post_id ) {
		if ( 'fd_loc_type' === $col ) {
			echo esc_html( ucfirst( (string) get_post_meta( $post_id, '_fd_loc_type', true ) ) );
		}
	},
	10,
	2
);

// Show pending testimonials count in the menu so new submissions are noticed.
add_action(
	'admin_menu',
	function () {
		global $menu;
		$count = wp_count_posts( 'fd_testimonial' );
		$pending = isset( $count->pending ) ? (int) $count->pending : 0;
		if ( ! $pending ) {
			return;
		}
		foreach ( $menu as $i => $item ) {
			if ( isset( $item[2] ) && 'edit.php?post_type=fd_testimonial' === $item[2] ) {
				$menu[ $i ][0] .= ' <span class="awaiting-mod"><span class="pending-count">' . $pending . '</span></span>'; // phpcs:ignore WordPress.WP.GlobalVariablesOverride
			}
		}
	},
	99
);

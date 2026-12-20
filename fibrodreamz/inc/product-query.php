<?php
/**
 * Product listing: filters, sorting and search.
 *
 * Query string parameters on /products/ (and category pages):
 *   s          search text (also matches SKU)
 *   fd_cat[]   category slugs
 *   fd_type[]  type slugs (Coir, Latex…)
 *   fd_usage[] usage slugs (Home, Medical…)
 *   min, max   price range
 *   offer=1    discounted products only
 *   sort       popular|newest|price_asc|price_desc|discount|name
 *
 * @package Fibrodreamz
 */

defined( 'ABSPATH' ) || exit;

/**
 * Sanitized filter values from the request.
 *
 * @return array
 */
function fd_current_filters() {
	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- read-only public filters.
	$arr = function ( $key ) {
		if ( ! isset( $_GET[ $key ] ) ) {
			return array();
		}
		$val = wp_unslash( $_GET[ $key ] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		$val = is_array( $val ) ? $val : explode( ',', (string) $val );
		return array_values( array_filter( array_map( 'sanitize_title', $val ) ) );
	};
	$filters = array(
		'cat'   => $arr( 'fd_cat' ),
		'type'  => $arr( 'fd_type' ),
		'usage' => $arr( 'fd_usage' ),
		'min'   => isset( $_GET['min'] ) && '' !== $_GET['min'] ? max( 0, (float) $_GET['min'] ) : '',
		'max'   => isset( $_GET['max'] ) && '' !== $_GET['max'] ? max( 0, (float) $_GET['max'] ) : '',
		'offer' => ! empty( $_GET['offer'] ),
		'sort'  => isset( $_GET['sort'] ) ? sanitize_key( $_GET['sort'] ) : 'popular',
		's'     => isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : '',
	);
	// phpcs:enable
	if ( ! array_key_exists( $filters['sort'], fd_sort_options() ) ) {
		$filters['sort'] = 'popular';
	}
	return $filters;
}

/**
 * Sort options.
 *
 * @return array
 */
function fd_sort_options() {
	return array(
		'popular'    => __( 'Recommended', 'fibrodreamz' ),
		'newest'     => __( 'Newest first', 'fibrodreamz' ),
		'price_asc'  => __( 'Price: low to high', 'fibrodreamz' ),
		'price_desc' => __( 'Price: high to low', 'fibrodreamz' ),
		'discount'   => __( 'Biggest discount', 'fibrodreamz' ),
		'name'       => __( 'Name: A to Z', 'fibrodreamz' ),
	);
}

/**
 * Is this a product listing request?
 *
 * @param WP_Query $q Query.
 * @return bool
 */
function fd_is_product_listing( $q ) {
	if ( $q->is_post_type_archive( 'fd_product' ) || $q->is_tax( array( 'fd_product_cat', 'fd_product_type', 'fd_product_usage' ) ) ) {
		return true;
	}
	return $q->is_search() && 'fd_product' === $q->get( 'post_type' );
}

add_action(
	'pre_get_posts',
	function ( $q ) {
		if ( is_admin() || ! $q->is_main_query() || ! fd_is_product_listing( $q ) ) {
			return;
		}
		$f = fd_current_filters();
		$q->set( 'post_type', 'fd_product' );
		$q->set( 'posts_per_page', 12 );

		$tax = array( 'relation' => 'AND' );
		foreach ( array(
			'cat'   => 'fd_product_cat',
			'type'  => 'fd_product_type',
			'usage' => 'fd_product_usage',
		) as $key => $taxonomy ) {
			if ( $f[ $key ] ) {
				$tax[] = array(
					'taxonomy' => $taxonomy,
					'field'    => 'slug',
					'terms'    => $f[ $key ],
				);
			}
		}
		if ( count( $tax ) > 1 ) {
			$existing = $q->get( 'tax_query' );
			if ( is_array( $existing ) && $existing ) {
				$tax[] = $existing;
			}
			$q->set( 'tax_query', $tax );
		}

		$meta = array( 'relation' => 'AND' );
		if ( '' !== $f['min'] || '' !== $f['max'] ) {
			$meta[] = array(
				'key'     => '_fd_sort_price',
				'value'   => array( '' !== $f['min'] ? $f['min'] : 0, '' !== $f['max'] ? $f['max'] : 99999999 ),
				'type'    => 'DECIMAL(12,2)',
				'compare' => 'BETWEEN',
			);
		}
		if ( $f['offer'] ) {
			$meta[] = array(
				'key'     => '_fd_discount',
				'value'   => 0,
				'type'    => 'NUMERIC',
				'compare' => '>',
			);
		}

		switch ( $f['sort'] ) {
			case 'newest':
				$q->set( 'orderby', 'date' );
				$q->set( 'order', 'DESC' );
				break;
			case 'name':
				$q->set( 'orderby', 'title' );
				$q->set( 'order', 'ASC' );
				break;
			case 'price_asc':
			case 'price_desc':
				$meta['fd_price_clause'] = array(
					'key'  => '_fd_sort_price',
					'type' => 'DECIMAL(12,2)',
				);
				$q->set( 'orderby', array( 'fd_price_clause' => 'price_asc' === $f['sort'] ? 'ASC' : 'DESC' ) );
				break;
			case 'discount':
				$meta['fd_disc_clause'] = array(
					'key'  => '_fd_discount',
					'type' => 'NUMERIC',
				);
				$q->set(
					'orderby',
					array(
						'fd_disc_clause' => 'DESC',
						'date'           => 'DESC',
					)
				);
				break;
			default:
				if ( ! $f['s'] ) {
					$q->set(
						'orderby',
						array(
							'menu_order' => 'ASC',
							'date'       => 'DESC',
						)
					);
				}
		}
		if ( count( $meta ) > 1 ) {
			$q->set( 'meta_query', $meta );
		}
	}
);

// Product searches use the product listing template.
add_filter(
	'template_include',
	function ( $template ) {
		if ( is_search() && 'fd_product' === get_query_var( 'post_type' ) ) {
			$t = locate_template( 'archive-fd_product.php' );
			if ( $t ) {
				return $t;
			}
		}
		return $template;
	}
);

// Make product search also match SKU.
add_filter(
	'posts_search',
	function ( $search, $q ) {
		global $wpdb;
		$term = $q->get( 's' );
		if ( ! $search || ! $term || is_admin() && ! wp_doing_ajax() ) {
			return $search;
		}
		$pt = (array) $q->get( 'post_type' );
		if ( ! in_array( 'fd_product', $pt, true ) && 'any' !== $q->get( 'post_type' ) ) {
			return $search;
		}
		$like = '%' . $wpdb->esc_like( $term ) . '%';
		$sku  = $wpdb->prepare( "{$wpdb->posts}.ID IN (SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_fd_sku' AND meta_value LIKE %s)", $like );
		// Wrap the default clause: " AND ((…))" -> " AND ((…) OR sku)".
		return preg_replace( '/^\s*AND\s*\(/', ' AND ( ' . $sku . ' OR (', $search, 1 ) . ')';
	},
	10,
	2
);

/**
 * Lowest and highest selling price across products.
 *
 * @return array{0:float,1:float}
 */
function fd_price_range() {
	$range = get_transient( 'fd_price_range' );
	if ( is_array( $range ) ) {
		return $range;
	}
	global $wpdb;
	$row   = $wpdb->get_row( "SELECT MIN(CAST(pm.meta_value AS DECIMAL(12,2))) AS lo, MAX(CAST(pm.meta_value AS DECIMAL(12,2))) AS hi FROM {$wpdb->postmeta} pm INNER JOIN {$wpdb->posts} p ON p.ID = pm.post_id WHERE pm.meta_key = '_fd_sort_price' AND p.post_status = 'publish' AND p.post_type = 'fd_product'" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	$range = array( $row ? (float) $row->lo : 0, $row ? (float) $row->hi : 0 );
	set_transient( 'fd_price_range', $range, DAY_IN_SECONDS );
	return $range;
}

add_action(
	'transition_post_status',
	function ( $new, $old, $post ) {
		if ( 'fd_product' === $post->post_type ) {
			delete_transient( 'fd_price_range' );
		}
	},
	10,
	3
);

/**
 * Build a listing URL with the current filters changed.
 *
 * @param array $changes key => value (null removes).
 * @return string
 */
function fd_filter_url( $changes ) {
	$base = remove_query_arg( array( 'paged' ), get_pagenum_link( 1, false ) );
	$base = preg_replace( '#/page/\d+/?#', '/', $base );
	$args = array();
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	foreach ( wp_unslash( $_GET ) as $k => $v ) {
		$args[ sanitize_key( $k ) ] = is_array( $v ) ? array_map( 'sanitize_text_field', $v ) : sanitize_text_field( $v );
	}
	foreach ( $changes as $k => $v ) {
		if ( null === $v ) {
			unset( $args[ $k ] );
		} else {
			$args[ $k ] = $v;
		}
	}
	$base = strtok( $base, '?' );
	return $args ? $base . '?' . http_build_query( $args ) : $base;
}

/* -------------------------------------------------------------------------
 * Live search suggestions (header search box).
 * ---------------------------------------------------------------------- */

/**
 * AJAX: product suggestions.
 */
function fd_ajax_live_search() {
	$term = isset( $_GET['q'] ) ? sanitize_text_field( wp_unslash( $_GET['q'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	if ( strlen( $term ) < 2 ) {
		wp_send_json_success( array() );
	}
	$q   = new WP_Query(
		array(
			'post_type'      => 'fd_product',
			'post_status'    => 'publish',
			's'              => $term,
			'posts_per_page' => 6,
			'no_found_rows'  => true,
		)
	);
	$out = array();
	foreach ( $q->posts as $p ) {
		$prices = fd_prices( $p->ID );
		$out[]  = array(
			'title' => html_entity_decode( get_the_title( $p ), ENT_QUOTES, 'UTF-8' ),
			'url'   => get_permalink( $p ),
			'img'   => (string) get_the_post_thumbnail_url( $p, 'thumbnail' ),
			'price' => $prices['price'] ? fd_inr( $prices['price'] ) : '',
			'mrp'   => $prices['discount'] ? fd_inr( $prices['mrp'] ) : '',
		);
	}
	wp_send_json_success( $out );
}
add_action( 'wp_ajax_fd_live_search', 'fd_ajax_live_search' );
add_action( 'wp_ajax_nopriv_fd_live_search', 'fd_ajax_live_search' );

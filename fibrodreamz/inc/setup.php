<?php
/**
 * Theme setup and assets.
 *
 * @package Fibrodreamz
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'after_setup_theme',
	function () {
		load_theme_textdomain( 'fibrodreamz', FD_DIR . '/languages' );

		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
		add_theme_support(
			'custom-logo',
			array(
				'height'      => 120,
				'width'       => 360,
				'flex-height' => true,
				'flex-width'  => true,
			)
		);

		add_image_size( 'fd-card', 600, 600, true );
		add_image_size( 'fd-large', 1000, 1000, true );
		add_image_size( 'fd-banner', 1200, 600, true );
		add_image_size( 'fd-slide', 1920, 760, true );

		register_nav_menus(
			array(
				'primary'  => __( 'Primary Menu', 'fibrodreamz' ),
				'footer_1' => __( 'Footer Column 1', 'fibrodreamz' ),
				'footer_2' => __( 'Footer Column 2', 'fibrodreamz' ),
				'footer_3' => __( 'Footer Column 3', 'fibrodreamz' ),
				'footer_4' => __( 'Footer Column 4', 'fibrodreamz' ),
			)
		);
	}
);

add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_style( 'fd-fonts', 'https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Inter:wght@400;500;600&display=swap', array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
		wp_enqueue_style( 'fd-main', FD_URI . '/assets/css/main.css', array(), FD_VERSION );
		wp_enqueue_script( 'fd-main', FD_URI . '/assets/js/main.js', array(), FD_VERSION, true );
		wp_localize_script(
			'fd-main',
			'FD',
			array(
				'ajax'       => admin_url( 'admin-ajax.php' ),
				'products'   => fd_products_url(),
				'whatsapp'   => preg_replace( '/\D/', '', (string) fd_opt( 'whatsapp' ) ),
				'i18n'       => array(
					'noResults' => __( 'No products found', 'fibrodreamz' ),
					'viewAll'   => __( 'View all results', 'fibrodreamz' ),
					'sending'   => __( 'Sending…', 'fibrodreamz' ),
					'error'     => __( 'Sorry, something went wrong. Please try again or reach us on WhatsApp.', 'fibrodreamz' ),
				),
			)
		);

		if ( 'recaptcha' === fd_opt( 'captcha_mode' ) && fd_opt( 'recaptcha_site' ) && is_page() ) {
			wp_enqueue_script( 'google-recaptcha', 'https://www.google.com/recaptcha/api.js', array(), null, true ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
		}

		if ( is_singular( 'post' ) && comments_open() && get_option( 'thread_comments' ) ) {
			wp_enqueue_script( 'comment-reply' );
		}
	}
);

add_filter(
	'wp_resource_hints',
	function ( $urls, $relation ) {
		if ( 'preconnect' === $relation ) {
			$urls[] = array(
				'href' => 'https://fonts.gstatic.com',
				'crossorigin',
			);
		}
		return $urls;
	},
	10,
	2
);

/**
 * Fallback for the primary menu when none is assigned.
 */
function fd_primary_menu_fallback() {
	$items = array(
		home_url( '/' )                                          => __( 'Home', 'fibrodreamz' ),
		fd_template_url( 'template-about.php', 'about-us' )      => __( 'About Us', 'fibrodreamz' ),
		fd_products_url()                                        => __( 'Products', 'fibrodreamz' ),
		fd_template_url( 'template-categories.php', 'categories' ) => __( 'Categories', 'fibrodreamz' ),
		fd_template_url( 'template-wholesale.php', 'wholesale' ) => __( 'Wholesale', 'fibrodreamz' ),
		fd_template_url( 'template-testimonials.php', 'testimonials' ) => __( 'Testimonials', 'fibrodreamz' ),
		fd_template_url( 'template-contact.php', 'contact' )     => __( 'Contact', 'fibrodreamz' ),
	);
	echo '<ul id="menu-primary" class="menu">';
	foreach ( $items as $url => $label ) {
		echo '<li class="menu-item"><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
	}
	echo '</ul>';
}

/**
 * Default footer columns used when no footer menus are assigned.
 *
 * @param int $col Column 1-4.
 * @return array{title:string,links:array<string,string>}
 */
function fd_footer_fallback( $col ) {
	switch ( $col ) {
		case 1:
			return array(
				'title' => __( 'Quick Links', 'fibrodreamz' ),
				'links' => array(
					home_url( '/' )                                      => __( 'Home', 'fibrodreamz' ),
					fd_template_url( 'template-about.php', 'about-us' )  => __( 'About Us', 'fibrodreamz' ),
					fd_products_url()                                    => __( 'All Products', 'fibrodreamz' ),
					fd_template_url( 'template-testimonials.php', 'testimonials' ) => __( 'Testimonials', 'fibrodreamz' ),
					fd_template_url( 'template-contact.php', 'contact' ) => __( 'Contact Us', 'fibrodreamz' ),
				),
			);
		case 2:
			$links = array();
			$terms = get_terms(
				array(
					'taxonomy'   => 'fd_product_cat',
					'hide_empty' => false,
					'parent'     => 0,
					'number'     => 6,
				)
			);
			if ( ! is_wp_error( $terms ) ) {
				foreach ( $terms as $t ) {
					$links[ get_term_link( $t ) ] = $t->name;
				}
			}
			return array(
				'title' => __( 'Products', 'fibrodreamz' ),
				'links' => $links,
			);
		case 3:
			$w = fd_template_url( 'template-wholesale.php', 'wholesale' );
			return array(
				'title' => __( 'Business', 'fibrodreamz' ),
				'links' => array(
					$w                  => __( 'Wholesale', 'fibrodreamz' ),
					$w . '#dealer'      => __( 'Become a Dealer', 'fibrodreamz' ),
					$w . '#distributor' => __( 'Become a Distributor', 'fibrodreamz' ),
					$w . '#bulk'        => __( 'Bulk Orders', 'fibrodreamz' ),
					$w . '#enquiry'     => __( 'Trade Enquiry', 'fibrodreamz' ),
				),
			);
		default:
			$c = fd_template_url( 'template-contact.php', 'contact' );
			return array(
				'title' => __( 'Customer Care', 'fibrodreamz' ),
				'links' => array(
					$c . '#locations' => __( 'Factory & Showrooms', 'fibrodreamz' ),
					$c . '#contact-form' => __( 'Send an Enquiry', 'fibrodreamz' ),
					fd_template_url( 'template-testimonials.php', 'testimonials' ) . '#write' => __( 'Write a Review', 'fibrodreamz' ),
					fd_template_url( 'template-categories.php', 'categories' ) => __( 'Browse Categories', 'fibrodreamz' ),
				),
			);
	}
}

/**
 * Print a footer column (menu or fallback).
 *
 * @param int $col Column 1-4.
 */
function fd_footer_column( $col ) {
	$location  = 'footer_' . $col;
	$locations = get_nav_menu_locations();
	echo '<div class="footer__col">';
	if ( ! empty( $locations[ $location ] ) ) {
		$menu = wp_get_nav_menu_object( $locations[ $location ] );
		echo '<h3 class="footer__title">' . esc_html( $menu ? $menu->name : '' ) . '</h3>';
		wp_nav_menu(
			array(
				'theme_location' => $location,
				'container'      => false,
				'menu_class'     => 'footer__links',
				'depth'          => 1,
			)
		);
	} else {
		$data = fd_footer_fallback( $col );
		echo '<h3 class="footer__title">' . esc_html( $data['title'] ) . '</h3><ul class="footer__links">';
		foreach ( $data['links'] as $url => $label ) {
			echo '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
		}
		echo '</ul>';
	}
	echo '</div>';
}

add_filter(
	'excerpt_length',
	function () {
		return 24;
	}
);

add_filter(
	'excerpt_more',
	function () {
		return '…';
	}
);

// Mark menu items that have children so the mobile menu can add toggles.
add_filter(
	'nav_menu_item_args',
	function ( $args, $item ) {
		if ( isset( $args->theme_location ) && 'primary' === $args->theme_location && in_array( 'menu-item-has-children', (array) $item->classes, true ) ) {
			$args->after = '<button class="submenu-toggle" aria-expanded="false" aria-label="' . esc_attr__( 'Show submenu', 'fibrodreamz' ) . '">' . fd_icon( 'chevron-down' ) . '</button>';
		} elseif ( isset( $args->theme_location ) && 'primary' === $args->theme_location ) {
			$args->after = '';
		}
		return $args;
	},
	10,
	2
);

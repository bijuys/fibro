<?php
/**
 * Helper functions used across the theme.
 *
 * @package Fibrodreamz
 */

defined( 'ABSPATH' ) || exit;

/**
 * Default values for every theme setting.
 *
 * @return array
 */
function fd_defaults() {
	return array(
		// General.
		'tagline'          => 'Sleep Better, Live Better',
		'phone'            => '+91 90000 00000',
		'phone_alt'        => '',
		'email'            => 'info@fibrodreamz.com',
		'whatsapp'         => '919000000000',
		'address_short'    => 'Manjeri, Malappuram, Kerala',
		'hours'            => 'Mon – Sat: 9:00 AM – 7:00 PM',
		'footer_about'     => 'Fibrodreamz is a leading mattress and furniture manufacturer from Manjeri, Kerala, crafting coir, latex, spring and foam beds since 1996 for homes, institutions and hospitals.',
		'copyright'        => '© {year} Fibrodreamz. All rights reserved.',
		'products_banner'  => 0,

		// Social.
		'facebook'         => '',
		'instagram'        => '',
		'youtube'          => '',
		'linkedin'         => '',

		// Home page.
		'trust_items'      => "Since 1996 | Trusted for over 25 years\nUp to 10 Years Warranty | On selected mattresses\nFree Delivery | Across Malappuram district\nFactory Direct Prices | No middlemen",
		'why_title'        => 'Why Choose FibroDreamz?',
		'why_intro'        => 'For over two decades families, hostels, hotels and hospitals across Kerala have trusted us for honest products and lasting comfort.',
		'why_items'        => "Made in Kerala | Manufactured in our own factory at Manjeri with strict quality checks at every stage.\nNatural Materials | Premium coir, natural latex and high-resilience foam for healthy, breathable sleep.\nOrthopaedic Support | Designs engineered with the right firmness for spine alignment and pain relief.\nGenuine Warranty | Clear, hassle-free warranty on every mattress we make.\nFactory Direct Prices | Buy direct from the manufacturer and save on every purchase.\nCustom Sizes | Any size, any thickness – made to order for homes, institutions and hospitals.",
		'featured_title'   => 'Featured Products',
		'offers_title'     => 'Special Offers',
		'offer1_badge'     => 'Up to 40% OFF',
		'offer1_title'     => 'Mattress Mega Sale',
		'offer1_text'      => 'Orthopaedic, latex & spring mattresses at factory prices.',
		'offer1_link'      => '',
		'offer1_image'     => 0,
		'offer2_badge'     => 'Combo Deal',
		'offer2_title'     => 'Free Pillows',
		'offer2_text'      => 'Get 2 pillows free with every queen or king mattress.',
		'offer2_link'      => '',
		'offer2_image'     => 0,
		'offer3_badge'     => 'New Arrival',
		'offer3_title'     => 'Hanging Egg Chairs',
		'offer3_text'      => 'Relax in style – indoor & outdoor swings.',
		'offer3_link'      => '',
		'offer3_image'     => 0,

		// About.
		'about_established' => '1996',
		'about_location'    => 'Manjeri, Malappuram, Kerala',
		'about_vision'      => 'To become a trusted mattress and furniture brand across Kerala.',
		'about_mission'     => 'To provide quality products, superior comfort and customer satisfaction.',
		'about_values'      => 'Quality, Comfort, Trust, Innovation, Customer Satisfaction',
		'about_manufacture' => "Coir Beds | Natural rubberised coir mattresses – firm, breathable and long lasting.\nLatex Beds | Natural latex for pressure-relieving, bouncy comfort.\nSpring Beds | Pocketed and bonnell spring mattresses for balanced support.\nFoam Beds | PU, memory and HR foam mattresses for every budget.",
		'about_segments'    => 'Home, Institution, Medical',
		'about_related'     => 'Pillows, Bolsters, Cushions',
		'about_other'       => 'Sofas, Hanging Egg Chairs, Cots, Bean Bags, Cushion Chairs',
		'about_image'       => 0,

		// Forms.
		'contact_to'        => '',
		'contact_cc'        => '',
		'wholesale_to'      => '',
		'wholesale_cc'      => '',
		'testimonial_to'    => '',
		'chat_to'           => '',
		'captcha_mode'      => 'math',
		'recaptcha_site'    => '',
		'recaptcha_secret'  => '',
		'auto_reply'        => 1,

		// Integrations.
		'ga4_id'            => '',
		'whatsapp_float'    => 1,
		'whatsapp_message'  => 'Hi Fibrodreamz, I would like to know more about your products.',
		'chat_enabled'      => 1,
		'chat_title'        => 'Fibrodreamz Support',
		'chat_greeting'     => 'Hi there! 👋 How can we help you today? Ask us about mattresses, sizes, prices or bulk orders.',
		'chat_script'       => '',
	);
}

/**
 * Get a theme option (falls back to defaults).
 *
 * @param string $key Option key.
 * @return mixed
 */
function fd_opt( $key ) {
	$opts     = get_option( 'fd_options', array() );
	$defaults = fd_defaults();
	if ( is_array( $opts ) && array_key_exists( $key, $opts ) ) {
		return $opts[ $key ];
	}
	return isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
}

/**
 * Format an amount in Indian Rupees with Indian digit grouping (1,23,456).
 *
 * @param float|string $amount Amount.
 * @return string
 */
function fd_inr( $amount ) {
	$amount = (float) $amount;
	$int    = (string) floor( abs( $amount ) );
	$frac   = round( abs( $amount ) - floor( abs( $amount ) ), 2 );
	$last3  = substr( $int, -3 );
	$rest   = substr( $int, 0, -3 );
	if ( '' !== $rest && false !== $rest ) {
		$rest = preg_replace( '/\B(?=(\d{2})+(?!\d))/', ',', $rest );
		$out  = $rest . ',' . $last3;
	} else {
		$out = $last3;
	}
	if ( $frac > 0 ) {
		$out .= '.' . str_pad( (string) round( $frac * 100 ), 2, '0', STR_PAD_LEFT );
	}
	return ( $amount < 0 ? '-' : '' ) . '₹' . $out;
}

/**
 * Price data for a product.
 *
 * @param int $post_id Product id.
 * @return array{mrp:float,price:float,discount:int,save:float}
 */
function fd_prices( $post_id ) {
	$mrp   = (float) get_post_meta( $post_id, '_fd_mrp', true );
	$price = (float) get_post_meta( $post_id, '_fd_price', true );
	if ( ! $price && $mrp ) {
		$price = $mrp;
	}
	if ( ! $mrp ) {
		$mrp = $price;
	}
	$discount = ( $mrp > 0 && $price < $mrp ) ? (int) round( ( $mrp - $price ) / $mrp * 100 ) : 0;
	return array(
		'mrp'      => $mrp,
		'price'    => $price,
		'discount' => $discount,
		'save'     => max( 0, $mrp - $price ),
	);
}

/**
 * Split a textarea value into trimmed, non-empty lines.
 *
 * @param string $text Text.
 * @return string[]
 */
function fd_lines( $text ) {
	$lines = preg_split( '/\r\n|\r|\n/', (string) $text );
	return array_values( array_filter( array_map( 'trim', $lines ), 'strlen' ) );
}

/**
 * Split "Title | Description" lines into pairs.
 *
 * @param string $text Text.
 * @return array<int,array{0:string,1:string}>
 */
function fd_pairs( $text ) {
	$out = array();
	foreach ( fd_lines( $text ) as $line ) {
		$parts = array_map( 'trim', explode( '|', $line, 2 ) );
		$out[] = array( $parts[0], isset( $parts[1] ) ? $parts[1] : '' );
	}
	return $out;
}

/**
 * Split a comma separated list.
 *
 * @param string $text Text.
 * @return string[]
 */
function fd_csv( $text ) {
	return array_values( array_filter( array_map( 'trim', explode( ',', (string) $text ) ), 'strlen' ) );
}

/**
 * Telephone href from a display number.
 *
 * @param string $phone Phone.
 * @return string
 */
function fd_tel( $phone ) {
	return 'tel:' . preg_replace( '/[^0-9+]/', '', (string) $phone );
}

/**
 * WhatsApp click-to-chat URL.
 *
 * @param string $message Optional message.
 * @return string
 */
function fd_whatsapp_url( $message = '' ) {
	$number = preg_replace( '/\D/', '', (string) fd_opt( 'whatsapp' ) );
	if ( ! $number ) {
		return '';
	}
	if ( '' === $message ) {
		$message = (string) fd_opt( 'whatsapp_message' );
	}
	return 'https://wa.me/' . $number . ( $message ? '?text=' . rawurlencode( $message ) : '' );
}

/**
 * URL of the first published page using a page template.
 *
 * @param string $template Template file, e.g. template-contact.php.
 * @param string $fallback_slug Slug used if no page uses the template.
 * @return string
 */
function fd_template_url( $template, $fallback_slug = '' ) {
	static $cache = array();
	if ( isset( $cache[ $template ] ) ) {
		return $cache[ $template ];
	}
	$pages = get_posts(
		array(
			'post_type'      => 'page',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'meta_key'       => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'     => $template, // phpcs:ignore WordPress.DB.SlowDBQuery
			'fields'         => 'ids',
		)
	);
	if ( $pages ) {
		$url = get_permalink( $pages[0] );
	} else {
		$url = home_url( '/' . ( $fallback_slug ? trailingslashit( $fallback_slug ) : '' ) );
	}
	$cache[ $template ] = $url;
	return $url;
}

/**
 * URL of the product catalogue.
 *
 * @return string
 */
function fd_products_url() {
	$url = get_post_type_archive_link( 'fd_product' );
	return $url ? $url : home_url( '/products/' );
}

/**
 * Social profiles that have a URL set.
 *
 * @return array<string,array{url:string,label:string}>
 */
function fd_socials() {
	$out = array();
	foreach ( array(
		'facebook'  => 'Facebook',
		'instagram' => 'Instagram',
		'youtube'   => 'YouTube',
		'linkedin'  => 'LinkedIn',
	) as $key => $label ) {
		$url = trim( (string) fd_opt( $key ) );
		if ( $url ) {
			$out[ $key ] = array(
				'url'   => $url,
				'label' => $label,
			);
		}
	}
	return $out;
}

/**
 * Print social icon links.
 *
 * @param string $class Wrapper class.
 */
function fd_social_links( $class = 'social' ) {
	$socials = fd_socials();
	if ( ! $socials ) {
		return;
	}
	echo '<ul class="' . esc_attr( $class ) . '">';
	foreach ( $socials as $key => $s ) {
		printf(
			'<li><a href="%1$s" target="_blank" rel="noopener" aria-label="%2$s" class="social--%3$s">%4$s</a></li>',
			esc_url( $s['url'] ),
			esc_attr( $s['label'] ),
			esc_attr( $key ),
			fd_icon( $key ) // phpcs:ignore WordPress.Security.EscapeOutput
		);
	}
	echo '</ul>';
}

/**
 * Site branding (custom logo or text logo).
 *
 * @param bool $footer Footer variant.
 */
function fd_brand( $footer = false ) {
	if ( has_custom_logo() ) {
		echo '<div class="brand brand--logo">';
		the_custom_logo();
		echo '</div>';
		return;
	}
	$name = get_bloginfo( 'name' );
	$name = $name ? $name : 'Fibrodreamz';
	// Split "Fibrodreamz" into two coloured halves for the text logo.
	$pos = stripos( $name, 'dreamz' );
	if ( false !== $pos && $pos > 0 ) {
		$label = esc_html( substr( $name, 0, $pos ) ) . '<span>' . esc_html( substr( $name, $pos ) ) . '</span>';
	} else {
		$label = esc_html( $name );
	}
	printf(
		'<a class="brand brand--text%1$s" href="%2$s" rel="home"><span class="brand__mark" aria-hidden="true">%3$s</span><span class="brand__text"><span class="brand__name">%4$s</span><span class="brand__tag">%5$s</span></span></a>',
		$footer ? ' brand--footer' : '',
		esc_url( home_url( '/' ) ),
		fd_icon( 'moon' ), // phpcs:ignore WordPress.Security.EscapeOutput
		$label, // phpcs:ignore WordPress.Security.EscapeOutput
		esc_html( fd_opt( 'tagline' ) )
	);
}

/**
 * Inner page hero/banner.
 *
 * @param string $title Title.
 * @param string $subtitle Subtitle.
 * @param int    $image_id Optional background image. Defaults to the featured
 *                         image of the page being viewed (or of the posts page).
 */
function fd_page_hero( $title, $subtitle = '', $image_id = 0 ) {
	if ( ! $image_id ) {
		$fd_obj_id = 0;
		if ( is_singular() ) {
			$fd_obj_id = get_queried_object_id();
		} elseif ( is_home() && get_option( 'page_for_posts' ) ) {
			$fd_obj_id = (int) get_option( 'page_for_posts' );
		}
		if ( $fd_obj_id ) {
			$image_id = (int) get_post_thumbnail_id( $fd_obj_id );
		}
	}
	$style = '';
	if ( $image_id ) {
		$src = wp_get_attachment_image_url( $image_id, 'fd-slide' );
		if ( $src ) {
			$style = ' style="--hero-img:url(' . esc_url( $src ) . ')"';
		}
	}
	echo '<section class="page-hero' . ( $style ? ' page-hero--img' : '' ) . '"' . $style . '><div class="container">'; // phpcs:ignore WordPress.Security.EscapeOutput
	fd_breadcrumbs();
	echo '<h1 class="page-hero__title">' . esc_html( $title ) . '</h1>';
	if ( $subtitle ) {
		echo '<p class="page-hero__sub">' . wp_kses_post( $subtitle ) . '</p>';
	}
	echo '</div></section>';
}

/**
 * Simple breadcrumbs.
 */
function fd_breadcrumbs() {
	$crumbs = array( array( home_url( '/' ), __( 'Home', 'fibrodreamz' ) ) );
	if ( is_singular( 'fd_product' ) ) {
		$crumbs[] = array( fd_products_url(), __( 'Products', 'fibrodreamz' ) );
		$terms    = get_the_terms( get_the_ID(), 'fd_product_cat' );
		if ( $terms && ! is_wp_error( $terms ) ) {
			$crumbs[] = array( get_term_link( $terms[0] ), $terms[0]->name );
		}
		$crumbs[] = array( '', get_the_title() );
	} elseif ( is_tax( array( 'fd_product_cat', 'fd_product_type', 'fd_product_usage' ) ) ) {
		$crumbs[] = array( fd_products_url(), __( 'Products', 'fibrodreamz' ) );
		$crumbs[] = array( '', single_term_title( '', false ) );
	} elseif ( is_post_type_archive( 'fd_product' ) ) {
		$crumbs[] = array( '', __( 'Products', 'fibrodreamz' ) );
	} elseif ( is_search() ) {
		$crumbs[] = array( '', __( 'Search', 'fibrodreamz' ) );
	} elseif ( is_page() ) {
		foreach ( array_reverse( get_post_ancestors( get_the_ID() ) ) as $ancestor ) {
			$crumbs[] = array( get_permalink( $ancestor ), get_the_title( $ancestor ) );
		}
		$crumbs[] = array( '', get_the_title() );
	} elseif ( is_singular() ) {
		$crumbs[] = array( '', get_the_title() );
	} elseif ( is_archive() ) {
		$crumbs[] = array( '', wp_strip_all_tags( get_the_archive_title() ) );
	}
	echo '<nav class="breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'fibrodreamz' ) . '"><ol>';
	foreach ( $crumbs as $crumb ) {
		if ( $crumb[0] ) {
			echo '<li><a href="' . esc_url( $crumb[0] ) . '">' . esc_html( $crumb[1] ) . '</a></li>';
		} else {
			echo '<li aria-current="page">' . esc_html( $crumb[1] ) . '</li>';
		}
	}
	echo '</ol></nav>';
}

/**
 * Section heading.
 *
 * @param string $title Title.
 * @param string $eyebrow Small text above.
 * @param string $intro Intro paragraph.
 * @param string $link_url Optional "view all" link.
 * @param string $link_text Link text.
 */
function fd_section_head( $title, $eyebrow = '', $intro = '', $link_url = '', $link_text = '' ) {
	echo '<div class="section-head">';
	echo '<div class="section-head__text">';
	if ( $eyebrow ) {
		echo '<span class="eyebrow">' . esc_html( $eyebrow ) . '</span>';
	}
	echo '<h2 class="section-title">' . esc_html( $title ) . '</h2>';
	if ( $intro ) {
		echo '<p class="section-intro">' . esc_html( $intro ) . '</p>';
	}
	echo '</div>';
	if ( $link_url ) {
		echo '<a class="btn btn--ghost" href="' . esc_url( $link_url ) . '">' . esc_html( $link_text ) . ' ' . fd_icon( 'arrow-right' ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
	echo '</div>';
}

/**
 * Product image (featured image or placeholder).
 *
 * @param int    $post_id Product id.
 * @param string $size Image size.
 * @return string HTML.
 */
function fd_product_image( $post_id, $size = 'fd-card' ) {
	if ( has_post_thumbnail( $post_id ) ) {
		return get_the_post_thumbnail(
			$post_id,
			$size,
			array(
				'loading' => 'lazy',
				'alt'     => get_the_title( $post_id ),
			)
		);
	}
	return '<span class="img-placeholder" aria-hidden="true">' . fd_icon( 'moon' ) . '</span>';
}

/**
 * Category image URL (banner, then thumbnail).
 *
 * @param WP_Term $term Term.
 * @param string  $prefer banner|thumb.
 * @param string  $size Size.
 * @return string
 */
function fd_term_image_url( $term, $prefer = 'thumb', $size = 'fd-card' ) {
	$keys = 'banner' === $prefer ? array( 'fd_banner_id', 'fd_thumb_id' ) : array( 'fd_thumb_id', 'fd_banner_id' );
	foreach ( $keys as $key ) {
		$id = (int) get_term_meta( $term->term_id, $key, true );
		if ( $id ) {
			$url = wp_get_attachment_image_url( $id, $size );
			if ( $url ) {
				return $url;
			}
		}
	}
	return '';
}

/**
 * Star rating markup.
 *
 * @param int $rating 1-5.
 * @return string
 */
function fd_stars( $rating ) {
	$rating = max( 0, min( 5, (int) $rating ) );
	$out    = '<span class="stars" role="img" aria-label="' . esc_attr( sprintf( /* translators: %d rating */ __( '%d out of 5 stars', 'fibrodreamz' ), $rating ) ) . '">';
	for ( $i = 1; $i <= 5; $i++ ) {
		$out .= '<span class="star' . ( $i <= $rating ? ' is-on' : '' ) . '">★</span>';
	}
	return $out . '</span>';
}

/**
 * Initials for avatar placeholders.
 *
 * @param string $name Name.
 * @return string
 */
function fd_initials( $name ) {
	$words = preg_split( '/\s+/', trim( (string) $name ) );
	$out   = '';
	foreach ( array_slice( $words, 0, 2 ) as $w ) {
		$out .= function_exists( 'mb_substr' ) ? mb_strtoupper( mb_substr( $w, 0, 1 ) ) : strtoupper( substr( $w, 0, 1 ) );
	}
	return $out;
}

/**
 * Inline SVG icon.
 *
 * @param string $name Icon name.
 * @return string
 */
function fd_icon( $name ) {
	$stroke = array(
		'phone'         => '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/>',
		'mail'          => '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 6-10 7L2 6"/>',
		'search'        => '<circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/>',
		'menu'          => '<path d="M3 6h18M3 12h18M3 18h18"/>',
		'close'         => '<path d="M18 6 6 18M6 6l12 12"/>',
		'map-pin'       => '<path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0z"/><circle cx="12" cy="10" r="3"/>',
		'clock'         => '<circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>',
		'chevron-left'  => '<path d="m15 18-6-6 6-6"/>',
		'chevron-right' => '<path d="m9 18 6-6-6-6"/>',
		'chevron-down'  => '<path d="m6 9 6 6 6-6"/>',
		'arrow-right'   => '<path d="M5 12h14M12 5l7 7-7 7"/>',
		'check'         => '<path d="M20 6 9 17l-5-5"/>',
		'shield'        => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/>',
		'truck'         => '<path d="M1 3h15v13H1zM16 8h4l3 3v5h-7z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/>',
		'award'         => '<circle cx="12" cy="8" r="7"/><path d="M8.2 13.9 7 23l5-3 5 3-1.2-9.1"/>',
		'leaf'          => '<path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.5 19 2c1 2 2 4.2 2 8 0 5.5-4.8 10-10 10z"/><path d="M2 21c0-3 1.9-5.5 5.1-6.1 2.4-.5 4.9-2 5.9-3.9"/>',
		'heart'         => '<path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1 1.1L12 21l7.8-7.5 1-1.1a5.5 5.5 0 0 0 0-7.8z"/>',
		'factory'       => '<path d="M2 20V8l6 4V8l6 4V4h8v16z"/><path d="M6 16h2M11 16h2M16 16h2"/>',
		'store'         => '<path d="M3 9 4.5 3h15L21 9"/><path d="M3 9h18v2a3 3 0 0 1-6 0 3 3 0 0 1-6 0 3 3 0 0 1-6 0z"/><path d="M5 13v8h14v-8M10 21v-5h4v5"/>',
		'chat'          => '<path d="M21 11.5a8.4 8.4 0 0 1-9 8.4 8.5 8.5 0 0 1-3.8-.9L3 21l1.9-5.7A8.4 8.4 0 0 1 12 3a8.5 8.5 0 0 1 9 8.5z"/>',
		'send'          => '<path d="m22 2-7 20-4-9-9-4z"/><path d="M22 2 11 13"/>',
		'filter'        => '<path d="M22 3H2l8 9.5V19l4 2v-8.5z"/>',
		'refresh'       => '<path d="M23 4v6h-6M1 20v-6h6"/><path d="M3.5 9a9 9 0 0 1 14.9-3.4L23 10M1 14l4.6 4.4A9 9 0 0 0 20.5 15"/>',
		'user'          => '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
		'users'         => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8"/>',
		'package'       => '<path d="M21 16V8a2 2 0 0 0-1-1.7l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.7l7 4a2 2 0 0 0 2 0l7-4a2 2 0 0 0 1-1.7z"/><path d="m3.3 7 8.7 5 8.7-5M12 22V12"/>',
		'tag'           => '<path d="M20.6 13.4 13.4 20.6a2 2 0 0 1-2.8 0L2 12V2h10l8.6 8.6a2 2 0 0 1 0 2.8z"/><circle cx="7" cy="7" r="1.5"/>',
		'star'          => '<path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/>',
		'ruler'         => '<path d="M21.3 8.7 15.3 2.7a1 1 0 0 0-1.4 0L2.7 13.9a1 1 0 0 0 0 1.4l6 6a1 1 0 0 0 1.4 0L21.3 10.1a1 1 0 0 0 0-1.4z"/><path d="m7.5 10.5 2 2M10.5 7.5l2 2M13.5 4.5l2 2M4.5 13.5l2 2"/>',
		'moon'          => '<path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/><path d="M17 3v2M16 4h2" />',
		'hospital'      => '<path d="M3 21V7l9-4 9 4v14z"/><path d="M12 9v6M9 12h6M9 21v-3h6v3"/>',
		'home'          => '<path d="m3 10 9-7 9 7v11h-6v-7H9v7H3z"/>',
		'building'      => '<rect x="4" y="2" width="16" height="20" rx="1"/><path d="M9 22v-4h6v4M8 6h.01M12 6h.01M16 6h.01M8 10h.01M12 10h.01M16 10h.01M8 14h.01M12 14h.01M16 14h.01"/>',
		'sparkle'       => '<path d="M12 3v4M12 17v4M3 12h4M17 12h4M5.6 5.6l2.8 2.8M15.6 15.6l2.8 2.8M5.6 18.4l2.8-2.8M15.6 8.4l2.8-2.8"/>',
		'handshake'     => '<path d="m11 17 2 2a1 1 0 1 0 3-3"/><path d="m14 14 2.5 2.5a1 1 0 1 0 3-3l-3.9-3.9a3 3 0 0 0-4.2 0l-.9.9a1 1 0 1 1-3-3l2.8-2.8a5 5 0 0 1 6 .8L21 9"/><path d="m21 3 1 11h-2M3 3 2 14l6.5 6.5a1 1 0 1 0 3-3M3 4h8"/>',
		'upload'        => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M17 8l-5-5-5 5M12 3v12"/>',
		'quote'         => '<path d="M3 21c3 0 7-1 7-8V5H3v7h4c0 4-2 5-4 5zM14 21c3 0 7-1 7-8V5h-7v7h4c0 4-2 5-4 5z"/>',
	);
	$fill = array(
		'facebook'  => '<path d="M14 8V6.2c0-.8.2-1.2 1.4-1.2H17V2h-2.6C11.4 2 10.5 3.5 10.5 6v2H8v3h2.5v11H14V11h2.7l.3-3z"/>',
		'instagram' => '<path d="M12 7a5 5 0 1 0 0 10 5 5 0 0 0 0-10zm0 8.2a3.2 3.2 0 1 1 0-6.4 3.2 3.2 0 0 1 0 6.4zM17.3 5.5a1.2 1.2 0 1 0 0 2.4 1.2 1.2 0 0 0 0-2.4z"/><path d="M16.5 2h-9A5.5 5.5 0 0 0 2 7.5v9A5.5 5.5 0 0 0 7.5 22h9a5.5 5.5 0 0 0 5.5-5.5v-9A5.5 5.5 0 0 0 16.5 2zm3.7 14.5a3.7 3.7 0 0 1-3.7 3.7h-9a3.7 3.7 0 0 1-3.7-3.7v-9a3.7 3.7 0 0 1 3.7-3.7h9a3.7 3.7 0 0 1 3.7 3.7z"/>',
		'youtube'   => '<path d="M23 7.2a3 3 0 0 0-2.1-2.1C19 4.6 12 4.6 12 4.6s-7 0-8.9.5A3 3 0 0 0 1 7.2 31 31 0 0 0 .5 12a31 31 0 0 0 .5 4.8 3 3 0 0 0 2.1 2.1c1.9.5 8.9.5 8.9.5s7 0 8.9-.5a3 3 0 0 0 2.1-2.1 31 31 0 0 0 .5-4.8 31 31 0 0 0-.5-4.8zM9.8 15V9l5.8 3z"/>',
		'linkedin'  => '<path d="M20.4 2H3.6A1.6 1.6 0 0 0 2 3.6v16.8A1.6 1.6 0 0 0 3.6 22h16.8a1.6 1.6 0 0 0 1.6-1.6V3.6A1.6 1.6 0 0 0 20.4 2zM8 19H5V9.5h3zM6.5 8.2a1.7 1.7 0 1 1 0-3.5 1.7 1.7 0 0 1 0 3.5zM19 19h-3v-4.6c0-1.1 0-2.5-1.5-2.5s-1.8 1.2-1.8 2.4V19h-3V9.5h2.9v1.3a3.2 3.2 0 0 1 2.8-1.5c3 0 3.6 2 3.6 4.6z"/>',
		'whatsapp'  => '<path d="M17.5 14.4c-.3-.1-1.8-.9-2-1s-.5-.1-.7.1-.8 1-.9 1.2-.3.2-.6.1a8.2 8.2 0 0 1-2.4-1.5 9 9 0 0 1-1.7-2.1c-.2-.3 0-.5.1-.6l.4-.5.3-.5a.5.5 0 0 0 0-.5c-.1-.1-.7-1.6-.9-2.2s-.5-.5-.7-.5h-.6a1.1 1.1 0 0 0-.8.4 3.4 3.4 0 0 0-1 2.5 5.9 5.9 0 0 0 1.2 3.1 13.4 13.4 0 0 0 5.2 4.6c.7.3 1.3.5 1.7.6a4.2 4.2 0 0 0 1.9.1 3.1 3.1 0 0 0 2-1.4 2.5 2.5 0 0 0 .2-1.4c-.1-.1-.3-.2-.6-.3z"/><path d="M20.5 3.5A11.9 11.9 0 0 0 1.8 17.8L.1 24l6.3-1.7A11.9 11.9 0 0 0 24 12a11.8 11.8 0 0 0-3.5-8.5zM12 21.8a9.9 9.9 0 0 1-5-1.4l-.4-.2-3.7 1 1-3.6-.2-.4A9.9 9.9 0 1 1 12 21.8z"/>',
	);
	if ( isset( $fill[ $name ] ) ) {
		return '<svg class="icon icon--' . esc_attr( $name ) . '" viewBox="0 0 24 24" width="20" height="20" fill="currentColor" aria-hidden="true" focusable="false">' . $fill[ $name ] . '</svg>';
	}
	if ( isset( $stroke[ $name ] ) ) {
		return '<svg class="icon icon--' . esc_attr( $name ) . '" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $stroke[ $name ] . '</svg>';
	}
	return '';
}

/**
 * Icon set cycled for "why choose" items etc.
 *
 * @param int $i Index.
 * @return string Icon name.
 */
function fd_cycle_icon( $i ) {
	$icons = array( 'factory', 'leaf', 'heart', 'shield', 'tag', 'ruler', 'award', 'truck', 'users', 'sparkle' );
	return $icons[ $i % count( $icons ) ];
}

/**
 * Render a product card.
 *
 * @param int $post_id Product id.
 */
function fd_product_card( $post_id = 0 ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	set_query_var( 'fd_card_id', $post_id );
	get_template_part( 'template-parts/product-card' );
}

/**
 * Render a grid of products from a WP_Query args array.
 *
 * @param array  $args Query args.
 * @param string $class Extra grid class.
 * @return bool Whether any product was shown.
 */
function fd_product_grid( $args, $class = '' ) {
	$q = new WP_Query(
		wp_parse_args(
			$args,
			array(
				'post_type'           => 'fd_product',
				'post_status'         => 'publish',
				'posts_per_page'      => 8,
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
			)
		)
	);
	if ( ! $q->have_posts() ) {
		return false;
	}
	echo '<div class="product-grid ' . esc_attr( $class ) . '">';
	while ( $q->have_posts() ) {
		$q->the_post();
		fd_product_card( get_the_ID() );
	}
	echo '</div>';
	wp_reset_postdata();
	return true;
}

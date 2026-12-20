<?php
/**
 * "Setup & Demo Content" screen: creates pages, menus, categories, sample
 * products (with generated placeholder images), slides, locations and
 * testimonials so the site is ready to edit.
 *
 * @package Fibrodreamz
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'admin_menu',
	function () {
		add_submenu_page( 'fibrodreamz', __( 'Setup & Demo Content', 'fibrodreamz' ), __( 'Setup & Demo Content', 'fibrodreamz' ), 'manage_options', 'fibrodreamz-setup', 'fd_render_setup_page' );
	},
	20
);

/**
 * Setup screen.
 */
function fd_render_setup_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$done = isset( $_GET['fd_done'] ) ? sanitize_key( $_GET['fd_done'] ) : '';
	echo '<div class="wrap"><h1>' . esc_html__( 'Fibrodreamz – Setup & Demo Content', 'fibrodreamz' ) . '</h1>';
	if ( 'import' === $done ) {
		echo '<div class="notice notice-success"><p>' . esc_html__( 'Demo content imported. Visit the site to see it, then replace the sample content with your own.', 'fibrodreamz' ) . ' <a href="' . esc_url( home_url( '/' ) ) . '" target="_blank">' . esc_html__( 'View site →', 'fibrodreamz' ) . '</a></p></div>';
	} elseif ( 'remove' === $done ) {
		echo '<div class="notice notice-success"><p>' . esc_html__( 'Sample products, slides, locations, testimonials and their images were removed. Pages, menus and categories were kept.', 'fibrodreamz' ) . '</p></div>';
	}
	$gd = function_exists( 'imagecreatetruecolor' );
	?>
	<div class="fd-setup-card">
		<h2><?php esc_html_e( '1. Import demo content', 'fibrodreamz' ); ?></h2>
		<p><?php esc_html_e( 'Creates everything the site needs in one click (safe to run again – existing items are skipped):', 'fibrodreamz' ); ?></p>
		<ul style="list-style:disc;padding-left:20px">
			<li><?php esc_html_e( 'Pages: Home, About Us, Categories, Wholesale, Testimonials, Contact (with the right templates) and sets Home as the front page', 'fibrodreamz' ); ?></li>
			<li><?php esc_html_e( 'Primary menu and the four footer menus', 'fibrodreamz' ); ?></li>
			<li><?php esc_html_e( 'Product categories, types (Coir, Latex, Spring, Foam, Fibre) and usage (Home, Institution, Medical)', 'fibrodreamz' ); ?></li>
			<li><?php esc_html_e( '18 sample products with prices, features, warranty and placeholder images', 'fibrodreamz' ); ?></li>
			<li><?php esc_html_e( 'Hero slides, a factory and two showrooms, and sample testimonials', 'fibrodreamz' ); ?></li>
		</ul>
		<?php if ( ! $gd ) : ?>
			<p><strong><?php esc_html_e( 'Note: the PHP GD extension is not available, so placeholder images will not be generated.', 'fibrodreamz' ); ?></strong></p>
		<?php endif; ?>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="fd_demo_import">
			<?php wp_nonce_field( 'fd_demo_import' ); ?>
			<?php submit_button( __( 'Import demo content', 'fibrodreamz' ), 'primary', 'submit', false ); ?>
			<span class="description" style="margin-left:8px"><?php esc_html_e( 'Takes up to a minute while images are generated.', 'fibrodreamz' ); ?></span>
		</form>
	</div>

	<div class="fd-setup-card">
		<h2><?php esc_html_e( '2. Make it yours', 'fibrodreamz' ); ?></h2>
		<ol>
			<li><?php printf( wp_kses_post( __( 'Upload the logo: <a href="%s">Appearance → Customize → Site Identity</a>.', 'fibrodreamz' ) ), esc_url( admin_url( 'customize.php?autofocus[section]=title_tagline' ) ) ); ?></li>
			<li><?php printf( wp_kses_post( __( 'Enter phone, WhatsApp, email, social links, form recipients and Google Analytics: <a href="%s">Fibrodreamz → Settings</a>.', 'fibrodreamz' ) ), esc_url( admin_url( 'admin.php?page=fibrodreamz' ) ) ); ?></li>
			<li><?php printf( wp_kses_post( __( 'Edit your factory & showroom addresses and map locations: <a href="%s">Locations</a>.', 'fibrodreamz' ) ), esc_url( admin_url( 'edit.php?post_type=fd_location' ) ) ); ?></li>
			<li><?php printf( wp_kses_post( __( 'Replace sample products and photos: <a href="%1$s">Products</a>, and category images: <a href="%2$s">Products → Categories</a>.', 'fibrodreamz' ) ), esc_url( admin_url( 'edit.php?post_type=fd_product' ) ), esc_url( admin_url( 'edit-tags.php?taxonomy=fd_product_cat&post_type=fd_product' ) ) ); ?></li>
			<li><?php printf( wp_kses_post( __( 'Replace hero slide images: <a href="%s">Hero Slides</a>.', 'fibrodreamz' ) ), esc_url( admin_url( 'edit.php?post_type=fd_slide' ) ) ); ?></li>
			<li><strong><?php esc_html_e( 'Delete the sample testimonials before going live', 'fibrodreamz' ); ?></strong> – <?php esc_html_e( 'they are illustrations only. Real customer testimonials submitted on the site arrive as "Pending" for you to approve.', 'fibrodreamz' ); ?></li>
			<li><?php esc_html_e( 'Install an SMTP plugin (e.g. WP Mail SMTP) so enquiry emails are delivered reliably.', 'fibrodreamz' ); ?></li>
		</ol>
	</div>

	<div class="fd-setup-card">
		<h2><?php esc_html_e( '3. Remove sample content', 'fibrodreamz' ); ?></h2>
		<p><?php esc_html_e( 'Deletes the sample products, slides, locations, testimonials and generated images created by the importer. Anything you created or edited yourself is kept only if it was not part of the demo.', 'fibrodreamz' ); ?></p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" onsubmit="return confirm('<?php echo esc_js( __( 'Remove all sample content created by the importer? This cannot be undone.', 'fibrodreamz' ) ); ?>');">
			<input type="hidden" name="action" value="fd_demo_remove">
			<?php wp_nonce_field( 'fd_demo_remove' ); ?>
			<?php submit_button( __( 'Remove sample content', 'fibrodreamz' ), 'delete', 'submit', false ); ?>
		</form>
	</div>
	</div>
	<?php
}

// Reminder while sample testimonials are still published.
add_action(
	'admin_notices',
	function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$ids = get_posts(
			array(
				'post_type'      => 'fd_testimonial',
				'post_status'    => 'publish',
				'meta_key'       => '_fd_demo', // phpcs:ignore WordPress.DB.SlowDBQuery
				'fields'         => 'ids',
				'posts_per_page' => -1,
			)
		);
		if ( $ids ) {
			echo '<div class="notice notice-warning"><p>' . sprintf(
				/* translators: 1: count, 2: url */
				wp_kses_post( __( '<strong>Fibrodreamz:</strong> %1$d sample testimonials from the demo content are published. Replace them with real customer testimonials before launch – <a href="%2$s">manage testimonials</a>.', 'fibrodreamz' ) ),
				count( $ids ),
				esc_url( admin_url( 'edit.php?post_type=fd_testimonial' ) )
			) . '</p></div>';
		}
	}
);

add_action(
	'admin_post_fd_demo_import',
	function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'fibrodreamz' ) );
		}
		check_admin_referer( 'fd_demo_import' );
		fd_demo_import();
		wp_safe_redirect( admin_url( 'admin.php?page=fibrodreamz-setup&fd_done=import' ) );
		exit;
	}
);

add_action(
	'admin_post_fd_demo_remove',
	function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'fibrodreamz' ) );
		}
		check_admin_referer( 'fd_demo_remove' );
		$posts = get_posts(
			array(
				'post_type'      => array( 'fd_product', 'fd_slide', 'fd_location', 'fd_testimonial', 'attachment' ),
				'post_status'    => 'any',
				'meta_key'       => '_fd_demo', // phpcs:ignore WordPress.DB.SlowDBQuery
				'posts_per_page' => -1,
				'fields'         => 'ids',
			)
		);
		foreach ( $posts as $id ) {
			if ( 'attachment' === get_post_type( $id ) ) {
				wp_delete_attachment( $id, true );
			} else {
				wp_delete_post( $id, true );
			}
		}
		// Clear category images that pointed to deleted demo images.
		$terms = get_terms(
			array(
				'taxonomy'   => 'fd_product_cat',
				'hide_empty' => false,
			)
		);
		if ( ! is_wp_error( $terms ) ) {
			foreach ( $terms as $t ) {
				foreach ( array( 'fd_thumb_id', 'fd_banner_id' ) as $k ) {
					$img = (int) get_term_meta( $t->term_id, $k, true );
					if ( $img && ! get_post( $img ) ) {
						delete_term_meta( $t->term_id, $k );
					}
				}
			}
		}
		delete_transient( 'fd_price_range' );
		wp_safe_redirect( admin_url( 'admin.php?page=fibrodreamz-setup&fd_done=remove' ) );
		exit;
	}
);

/* -------------------------------------------------------------------------
 * Placeholder image generation (GD).
 * ---------------------------------------------------------------------- */

/**
 * Allocate a colour.
 *
 * @param resource|GdImage $im Image.
 * @param string           $hex Hex colour.
 * @param int              $alpha 0-127.
 * @return int
 */
function fd_gd_col( $im, $hex, $alpha = 0 ) {
	$hex = ltrim( $hex, '#' );
	return imagecolorallocatealpha( $im, hexdec( substr( $hex, 0, 2 ) ), hexdec( substr( $hex, 2, 2 ) ), hexdec( substr( $hex, 4, 2 ) ), $alpha );
}

/**
 * Lighten (amt > 0) or darken (amt < 0) a hex colour.
 *
 * @param string $hex Hex.
 * @param float  $amt -1..1.
 * @return string
 */
function fd_gd_shade( $hex, $amt ) {
	$hex = ltrim( $hex, '#' );
	$out = '';
	for ( $i = 0; $i < 3; $i++ ) {
		$c    = hexdec( substr( $hex, $i * 2, 2 ) );
		$c    = $amt >= 0 ? $c + ( 255 - $c ) * $amt : $c * ( 1 + $amt );
		$out .= str_pad( dechex( (int) max( 0, min( 255, round( $c ) ) ) ), 2, '0', STR_PAD_LEFT );
	}
	return $out;
}

/**
 * Filled polygon (PHP 7/8 compatible).
 *
 * @param resource|GdImage $im Image.
 * @param array            $pts Flat point list.
 * @param int              $col Colour.
 */
function fd_gd_poly( $im, $pts, $col ) {
	$pts = array_map( 'intval', $pts );
	if ( PHP_VERSION_ID >= 80000 ) {
		imagefilledpolygon( $im, $pts, $col );
	} else {
		imagefilledpolygon( $im, $pts, count( $pts ) / 2, $col ); // phpcs:ignore PHPCompatibility
	}
}

/**
 * Rounded rectangle.
 *
 * @param resource|GdImage $im Image.
 * @param float            $x1 X1.
 * @param float            $y1 Y1.
 * @param float            $x2 X2.
 * @param float            $y2 Y2.
 * @param float            $r Radius.
 * @param int              $col Colour.
 */
function fd_gd_rrect( $im, $x1, $y1, $x2, $y2, $r, $col ) {
	$r = (int) min( $r, ( $x2 - $x1 ) / 2, ( $y2 - $y1 ) / 2 );
	$x1 = (int) $x1;
	$y1 = (int) $y1;
	$x2 = (int) $x2;
	$y2 = (int) $y2;
	imagefilledrectangle( $im, $x1 + $r, $y1, $x2 - $r, $y2, $col );
	imagefilledrectangle( $im, $x1, $y1 + $r, $x2, $y2 - $r, $col );
	foreach ( array( array( $x1 + $r, $y1 + $r ), array( $x2 - $r, $y1 + $r ), array( $x1 + $r, $y2 - $r ), array( $x2 - $r, $y2 - $r ) ) as $c ) {
		imagefilledellipse( $im, $c[0], $c[1], $r * 2, $r * 2, $col );
	}
}

/**
 * Draw an illustration of a product kind into a 1000×1000 virtual box.
 *
 * @param resource|GdImage $im Image.
 * @param string           $kind Kind.
 * @param array            $c Colours: main, accent, layer.
 * @param float            $ox Offset x.
 * @param float            $oy Offset y.
 * @param float            $s Scale (pixels per unit).
 */
function fd_gd_draw( $im, $kind, $c, $ox, $oy, $s ) {
	$X = function ( $v ) use ( $ox, $s ) {
		return $ox + $v * $s;
	};
	$Y = function ( $v ) use ( $oy, $s ) {
		return $oy + $v * $s;
	};
	$S = function ( $v ) use ( $s ) {
		return max( 1, (int) round( $v * $s ) );
	};
	$main   = $c['main'];
	$accent = $c['accent'];
	$layer  = $c['layer'];
	$shadow = fd_gd_col( $im, '3a0a20', 100 );
	$white  = fd_gd_col( $im, 'ffffff' );

	switch ( $kind ) {
		case 'mattress':
			imagefilledellipse( $im, (int) $X( 500 ), (int) $Y( 735 ), $S( 860 ), $S( 90 ), $shadow );
			// Top face.
			fd_gd_poly( $im, array( $X( 120 ), $Y( 520 ), $X( 880 ), $Y( 520 ), $X( 790 ), $Y( 360 ), $X( 210 ), $Y( 360 ) ), fd_gd_col( $im, fd_gd_shade( $main, .55 ) ) );
			// Front face layers.
			imagefilledrectangle( $im, (int) $X( 120 ), (int) $Y( 520 ), (int) $X( 880 ), (int) $Y( 710 ), fd_gd_col( $im, fd_gd_shade( $main, .35 ) ) );
			imagefilledrectangle( $im, (int) $X( 120 ), (int) $Y( 560 ), (int) $X( 880 ), (int) $Y( 665 ), fd_gd_col( $im, $layer ) );
			// Side face.
			fd_gd_poly( $im, array( $X( 880 ), $Y( 520 ), $X( 790 ), $Y( 360 ), $X( 790 ), $Y( 540 ), $X( 880 ), $Y( 710 ) ), fd_gd_col( $im, fd_gd_shade( $main, .1 ) ) );
			// Texture on the core layer.
			$tex = fd_gd_col( $im, fd_gd_shade( $layer, -.18 ) );
			for ( $i = 140; $i < 870; $i += 26 ) {
				imagefilledellipse( $im, (int) $X( $i ), (int) $Y( 612 + ( intdiv( $i, 26 ) % 2 ? 14 : -14 ) ), $S( 10 ), $S( 10 ), $tex );
			}
			// Quilting buttons on top.
			$btn = fd_gd_col( $im, fd_gd_shade( $main, .15 ) );
			for ( $r = 0; $r < 3; $r++ ) {
				$yy = 390 + $r * 45;
				$inset = 90 - $r * 28;
				for ( $i = 0; $i < 7; $i++ ) {
					$xx = 210 - $inset + 90 + $i * ( ( 580 + 2 * $inset ) / 6 );
					imagefilledellipse( $im, (int) $X( $xx ), (int) $Y( $yy ), $S( 14 ), $S( 9 ), $btn );
				}
			}
			// Piping.
			imagesetthickness( $im, $S( 7 ) );
			$pipe = fd_gd_col( $im, $accent );
			imageline( $im, (int) $X( 120 ), (int) $Y( 520 ), (int) $X( 880 ), (int) $Y( 520 ), $pipe );
			imageline( $im, (int) $X( 120 ), (int) $Y( 710 ), (int) $X( 880 ), (int) $Y( 710 ), $pipe );
			imageline( $im, (int) $X( 880 ), (int) $Y( 520 ), (int) $X( 790 ), (int) $Y( 360 ), $pipe );
			imagesetthickness( $im, 1 );
			// Label tag.
			fd_gd_rrect( $im, $X( 160 ), $Y( 575 ), $X( 300 ), $Y( 625 ), $S( 10 ), fd_gd_col( $im, $accent ) );
			break;

		case 'pillow':
		case 'cushion':
			imagefilledellipse( $im, (int) $X( 500 ), (int) $Y( 720 ), $S( 760 ), $S( 80 ), $shadow );
			$items = 'pillow' === $kind ? array( array( 170, 420, 830, 690, $main ), array( 210, 300, 790, 540, fd_gd_shade( $main, .35 ) ) ) : array( array( 140, 400, 520, 700, $main ), array( 470, 380, 860, 700, $accent ), array( 330, 300, 680, 560, fd_gd_shade( $main, .4 ) ) );
			foreach ( $items as $it ) {
				fd_gd_rrect( $im, $X( $it[0] ), $Y( $it[1] ), $X( $it[2] ), $Y( $it[3] ), $S( 'pillow' === $kind ? 110 : 60 ), fd_gd_col( $im, fd_gd_shade( $it[4], -.08 ) ) );
				fd_gd_rrect( $im, $X( $it[0] + 30 ), $Y( $it[1] + 25 ), $X( $it[2] - 30 ), $Y( $it[3] - 35 ), $S( 'pillow' === $kind ? 90 : 45 ), fd_gd_col( $im, $it[4] ) );
				imagefilledellipse( $im, (int) $X( ( $it[0] + $it[2] ) / 2 - 40 ), (int) $Y( ( $it[1] + $it[3] ) / 2 - 30 ), $S( ( $it[2] - $it[0] ) * .45 ), $S( ( $it[3] - $it[1] ) * .3 ), fd_gd_col( $im, 'ffffff', 90 ) );
			}
			break;

		case 'bolster':
			imagefilledellipse( $im, (int) $X( 500 ), (int) $Y( 690 ), $S( 760 ), $S( 70 ), $shadow );
			imagefilledrectangle( $im, (int) $X( 200 ), (int) $Y( 410 ), (int) $X( 800 ), (int) $Y( 630 ), fd_gd_col( $im, $main ) );
			imagefilledrectangle( $im, (int) $X( 200 ), (int) $Y( 430 ), (int) $X( 800 ), (int) $Y( 480 ), fd_gd_col( $im, fd_gd_shade( $main, .35 ) ) );
			imagefilledellipse( $im, (int) $X( 200 ), (int) $Y( 520 ), $S( 120 ), $S( 220 ), fd_gd_col( $im, fd_gd_shade( $main, -.1 ) ) );
			imagefilledellipse( $im, (int) $X( 800 ), (int) $Y( 520 ), $S( 120 ), $S( 220 ), fd_gd_col( $im, fd_gd_shade( $main, .2 ) ) );
			imagefilledellipse( $im, (int) $X( 800 ), (int) $Y( 520 ), $S( 40 ), $S( 60 ), fd_gd_col( $im, $accent ) );
			break;

		case 'sofa':
			imagefilledellipse( $im, (int) $X( 500 ), (int) $Y( 745 ), $S( 860 ), $S( 70 ), $shadow );
			$m = fd_gd_col( $im, $main );
			$d = fd_gd_col( $im, fd_gd_shade( $main, -.15 ) );
			$l = fd_gd_col( $im, fd_gd_shade( $main, .2 ) );
			fd_gd_rrect( $im, $X( 190 ), $Y( 300 ), $X( 810 ), $Y( 560 ), $S( 50 ), $d );
			fd_gd_rrect( $im, $X( 170 ), $Y( 520 ), $X( 830 ), $Y( 690 ), $S( 30 ), $m );
			fd_gd_rrect( $im, $X( 215 ), $Y( 480 ), $X( 495 ), $Y( 580 ), $S( 30 ), $l );
			fd_gd_rrect( $im, $X( 505 ), $Y( 480 ), $X( 785 ), $Y( 580 ), $S( 30 ), $l );
			fd_gd_rrect( $im, $X( 100 ), $Y( 420 ), $X( 230 ), $Y( 690 ), $S( 50 ), $d );
			fd_gd_rrect( $im, $X( 770 ), $Y( 420 ), $X( 900 ), $Y( 690 ), $S( 50 ), $d );
			fd_gd_rrect( $im, $X( 260 ), $Y( 340 ), $X( 390 ), $Y( 470 ), $S( 30 ), fd_gd_col( $im, $accent ) );
			foreach ( array( 140, 860 ) as $lx ) {
				imagefilledrectangle( $im, (int) $X( $lx - 12 ), (int) $Y( 690 ), (int) $X( $lx + 12 ), (int) $Y( 740 ), fd_gd_col( $im, '5d4037' ) );
			}
			break;

		case 'eggchair':
			imagefilledellipse( $im, (int) $X( 620 ), (int) $Y( 850 ), $S( 380 ), $S( 60 ), $shadow );
			$metal = fd_gd_col( $im, '4a3d48' );
			imagesetthickness( $im, $S( 18 ) );
			imageline( $im, (int) $X( 760 ), (int) $Y( 830 ), (int) $X( 760 ), (int) $Y( 190 ), $metal );
			imagearc( $im, (int) $X( 630 ), (int) $Y( 190 ), $S( 260 ), $S( 140 ), 180, 360, $metal );
			imagesetthickness( $im, $S( 6 ) );
			imageline( $im, (int) $X( 500 ), (int) $Y( 190 ), (int) $X( 500 ), (int) $Y( 270 ), $metal );
			imagesetthickness( $im, 1 );
			imagefilledellipse( $im, (int) $X( 620 ), (int) $Y( 830 ), $S( 340 ), $S( 40 ), $metal );
			imagefilledellipse( $im, (int) $X( 500 ), (int) $Y( 540 ), $S( 440 ), $S( 560 ), fd_gd_col( $im, $layer ) );
			$weave = fd_gd_col( $im, fd_gd_shade( $layer, -.2 ) );
			for ( $i = 300; $i <= 800; $i += 34 ) {
				imagearc( $im, (int) $X( 500 ), (int) $Y( $i ), $S( 440 ), $S( 60 ), 0, 180, $weave );
			}
			imagefilledellipse( $im, (int) $X( 515 ), (int) $Y( 575 ), $S( 300 ), $S( 410 ), fd_gd_col( $im, fd_gd_shade( $layer, -.35 ) ) );
			imagefilledellipse( $im, (int) $X( 515 ), (int) $Y( 680 ), $S( 280 ), $S( 150 ), fd_gd_col( $im, $main ) );
			fd_gd_rrect( $im, $X( 430 ), $Y( 520 ), $X( 600 ), $Y( 640 ), $S( 40 ), fd_gd_col( $im, $accent ) );
			break;

		case 'cot':
			imagefilledellipse( $im, (int) $X( 500 ), (int) $Y( 760 ), $S( 880 ), $S( 70 ), $shadow );
			$wood  = fd_gd_col( $im, $layer );
			$woodd = fd_gd_col( $im, fd_gd_shade( $layer, -.25 ) );
			fd_gd_rrect( $im, $X( 160 ), $Y( 260 ), $X( 840 ), $Y( 560 ), $S( 40 ), $wood );
			fd_gd_rrect( $im, $X( 200 ), $Y( 300 ), $X( 800 ), $Y( 520 ), $S( 26 ), $woodd );
			imagefilledrectangle( $im, (int) $X( 130 ), (int) $Y( 600 ), (int) $X( 870 ), (int) $Y( 680 ), $wood );
			foreach ( array( 150, 850 ) as $lx ) {
				imagefilledrectangle( $im, (int) $X( $lx - 20 ), (int) $Y( 600 ), (int) $X( $lx + 20 ), (int) $Y( 750 ), $woodd );
			}
			fd_gd_rrect( $im, $X( 170 ), $Y( 520 ), $X( 830 ), $Y( 610 ), $S( 20 ), fd_gd_col( $im, fd_gd_shade( $main, .6 ) ) );
			fd_gd_rrect( $im, $X( 230 ), $Y( 460 ), $X( 470 ), $Y( 540 ), $S( 36 ), $white );
			fd_gd_rrect( $im, $X( 530 ), $Y( 460 ), $X( 770 ), $Y( 540 ), $S( 36 ), $white );
			imagefilledrectangle( $im, (int) $X( 170 ), (int) $Y( 560 ), (int) $X( 830 ), (int) $Y( 610 ), fd_gd_col( $im, $main ) );
			break;

		case 'beanbag':
			imagefilledellipse( $im, (int) $X( 500 ), (int) $Y( 790 ), $S( 720 ), $S( 80 ), $shadow );
			imagefilledellipse( $im, (int) $X( 500 ), (int) $Y( 620 ), $S( 660 ), $S( 360 ), fd_gd_col( $im, fd_gd_shade( $main, -.12 ) ) );
			imagefilledellipse( $im, (int) $X( 520 ), (int) $Y( 470 ), $S( 470 ), $S( 420 ), fd_gd_col( $im, $main ) );
			imagefilledellipse( $im, (int) $X( 470 ), (int) $Y( 600 ), $S( 360 ), $S( 150 ), fd_gd_col( $im, fd_gd_shade( $main, -.25 ) ) );
			imagefilledellipse( $im, (int) $X( 440 ), (int) $Y( 400 ), $S( 180 ), $S( 110 ), fd_gd_col( $im, 'ffffff', 95 ) );
			break;

		case 'chair':
		default:
			imagefilledellipse( $im, (int) $X( 500 ), (int) $Y( 800 ), $S( 560 ), $S( 60 ), $shadow );
			$leg = fd_gd_col( $im, '5d4037' );
			imagesetthickness( $im, $S( 16 ) );
			imageline( $im, (int) $X( 320 ), (int) $Y( 620 ), (int) $X( 290 ), (int) $Y( 790 ), $leg );
			imageline( $im, (int) $X( 680 ), (int) $Y( 620 ), (int) $X( 710 ), (int) $Y( 790 ), $leg );
			imagesetthickness( $im, 1 );
			fd_gd_rrect( $im, $X( 290 ), $Y( 220 ), $X( 710 ), $Y( 560 ), $S( 120 ), fd_gd_col( $im, fd_gd_shade( $main, -.12 ) ) );
			fd_gd_rrect( $im, $X( 330 ), $Y( 260 ), $X( 670 ), $Y( 530 ), $S( 100 ), fd_gd_col( $im, $main ) );
			fd_gd_rrect( $im, $X( 250 ), $Y( 520 ), $X( 750 ), $Y( 640 ), $S( 50 ), fd_gd_col( $im, fd_gd_shade( $main, .15 ) ) );
			fd_gd_rrect( $im, $X( 420 ), $Y( 330 ), $X( 580 ), $Y( 450 ), $S( 40 ), fd_gd_col( $im, $accent ) );
	}
}

/**
 * Create a generated image and add it to the media library.
 *
 * @param string $name File name (without extension).
 * @param int    $w Width.
 * @param int    $h Height.
 * @param string $kind Illustration kind ('' for none).
 * @param array  $c Colours (bg1, bg2, main, accent, layer).
 * @param string $layout center|right.
 * @param int    $parent Parent post.
 * @return int Attachment id (0 on failure).
 */
function fd_demo_image( $name, $w, $h, $kind, $c, $layout = 'center', $parent = 0 ) {
	if ( ! function_exists( 'imagecreatetruecolor' ) ) {
		return 0;
	}
	$ss = 2; // Supersample for smooth edges.
	$W  = $w * $ss;
	$H  = $h * $ss;
	$im = imagecreatetruecolor( $W, $H );
	imagealphablending( $im, true );

	// Vertical gradient background.
	$b1 = ltrim( $c['bg1'], '#' );
	$b2 = ltrim( $c['bg2'], '#' );
	for ( $y = 0; $y < $H; $y += 2 ) {
		$t   = $y / $H;
		$col = imagecolorallocate(
			$im,
			(int) ( hexdec( substr( $b1, 0, 2 ) ) * ( 1 - $t ) + hexdec( substr( $b2, 0, 2 ) ) * $t ),
			(int) ( hexdec( substr( $b1, 2, 2 ) ) * ( 1 - $t ) + hexdec( substr( $b2, 2, 2 ) ) * $t ),
			(int) ( hexdec( substr( $b1, 4, 2 ) ) * ( 1 - $t ) + hexdec( substr( $b2, 4, 2 ) ) * $t )
		);
		imagefilledrectangle( $im, 0, $y, $W, $y + 1, $col );
	}
	// Soft decorative circles.
	imagefilledellipse( $im, (int) ( $W * .86 ), (int) ( $H * .14 ), (int) ( $H * .7 ), (int) ( $H * .7 ), fd_gd_col( $im, 'ffffff', 105 ) );
	imagefilledellipse( $im, (int) ( $W * .08 ), (int) ( $H * .95 ), (int) ( $H * .5 ), (int) ( $H * .5 ), fd_gd_col( $im, 'ffffff', 110 ) );

	if ( $kind ) {
		if ( 'right' === $layout ) {
			$size = min( $H * 1.05, $W * .55 );
			fd_gd_draw( $im, $kind, $c, $W - $size - $W * .04, ( $H - $size ) / 2 + $H * .05, $size / 1000 );
		} else {
			$size = min( $W, $H ) * .92;
			fd_gd_draw( $im, $kind, $c, ( $W - $size ) / 2, ( $H - $size ) / 2, $size / 1000 );
		}
	}

	$out = imagecreatetruecolor( $w, $h );
	imagecopyresampled( $out, $im, 0, 0, 0, 0, $w, $h, $W, $H );
	imagedestroy( $im );

	$upload = wp_upload_dir();
	if ( ! empty( $upload['error'] ) ) {
		imagedestroy( $out );
		return 0;
	}
	$file = wp_unique_filename( $upload['path'], sanitize_file_name( $name ) . '.jpg' );
	$path = trailingslashit( $upload['path'] ) . $file;
	imagejpeg( $out, $path, 86 );
	imagedestroy( $out );

	$att_id = wp_insert_attachment(
		array(
			'post_mime_type' => 'image/jpeg',
			'post_title'     => ucwords( str_replace( '-', ' ', $name ) ),
			'post_status'    => 'inherit',
		),
		$path,
		$parent
	);
	if ( ! $att_id || is_wp_error( $att_id ) ) {
		return 0;
	}
	wp_update_attachment_metadata( $att_id, wp_generate_attachment_metadata( $att_id, $path ) );
	update_post_meta( $att_id, '_fd_demo', 1 );
	return (int) $att_id;
}

/* -------------------------------------------------------------------------
 * Demo data.
 * ---------------------------------------------------------------------- */

/**
 * Colour palette for a kind / material.
 *
 * @param string $kind Kind.
 * @param string $material Material slug.
 * @param int    $variant Variant.
 * @return array
 */
function fd_demo_colors( $kind, $material = '', $variant = 0 ) {
	$layers = array(
		'coir'   => 'a0703e',
		'latex'  => 'f3e3b5',
		'spring' => 'b8c2cc',
		'foam'   => 'f7c8d8',
		'fibre'  => 'ffffff',
	);
	$bgs    = array(
		array( 'fff4f8', 'fbd3e2' ),
		array( 'fdf0f5', 'f6c1d5' ),
		array( 'fff8fb', 'f9dfe9' ),
	);
	$bg     = $bgs[ $variant % 3 ];
	$mains  = array( 'ffffff', 'f48fb1', 'e8457c', 'b39ddb', '90a4ae', 'ffcc80' );
	$main   = 'mattress' === $kind ? 'f2f2f2' : $mains[ ( abs( crc32( $kind . $variant ) ) % ( count( $mains ) - 1 ) ) + 1 ];
	if ( 'pillow' === $kind || 'bolster' === $kind ) {
		$main = 0 === $variant % 2 ? 'ffffff' : 'fce4ec';
	}
	return array(
		'bg1'    => $bg[0],
		'bg2'    => $bg[1],
		'main'   => $main,
		'accent' => 'e8457c',
		'layer'  => isset( $layers[ $material ] ) ? $layers[ $material ] : ( 'eggchair' === $kind ? 'c8a165' : ( 'cot' === $kind ? '8d6e63' : 'f7c8d8' ) ),
	);
}

/**
 * Categories: slug => [name, tagline, kind, description].
 *
 * @return array
 */
function fd_demo_categories() {
	return array(
		'mattresses'       => array( 'Mattresses', 'Coir, latex, spring & foam', 'mattress', 'Orthopaedic and comfort mattresses for homes, institutions and hospitals – made in our Manjeri factory.' ),
		'pillows-bolsters' => array( 'Pillows & Bolsters', 'Soft support, every night', 'pillow', 'Fibre, latex and contour pillows and bolsters for restful sleep.' ),
		'cushions'         => array( 'Cushions', 'Add comfort & colour', 'cushion', 'Sofa cushions, floor cushions and chair pads in many sizes.' ),
		'sofas'            => array( 'Sofas', 'Living room comfort', 'sofa', 'Fabric and leatherette sofas built on high-resilience foam.' ),
		'egg-chairs'       => array( 'Hanging Egg Chairs', 'Swing into relaxation', 'eggchair', 'Indoor and outdoor hanging egg chairs with stands and cushions.' ),
		'cots'             => array( 'Cots & Beds', 'Strong, elegant frames', 'cot', 'Single, double and queen cots in wood and steel finishes.' ),
		'bean-bags'        => array( 'Bean Bags', 'Fun, flexible seating', 'beanbag', 'Bean bags for kids, teens and adults – filled and ready to use.' ),
		'cushion-chairs'   => array( 'Cushion Chairs', 'Cosy accent seating', 'chair', 'Upholstered cushion chairs for homes, offices and lobbies.' ),
	);
}

/**
 * Sample products.
 *
 * @return array
 */
function fd_demo_products() {
	// [title, category, types[], usages[], mrp, price, sku, featured, badge, sizes, warranty, excerpt, features[]].
	return array(
		array( 'Orthocare Rubberised Coir Mattress', 'mattresses', array( 'coir' ), array( 'home', 'medical' ), 14500, 10150, 'FD-COIR-101', 1, 'Bestseller', 'Single, Double, Queen, King, Custom', '5 Years', 'Firm orthopaedic support from natural rubberised coir – ideal for back pain and posture.', array( '#Why you\'ll love it', 'Firm orthopaedic support for a healthy spine', 'Natural rubberised coir core – breathable and cool', 'Quilted soft-touch fabric with pink piping', 'Recommended for back pain relief', 'Thickness: 4, 5 & 6 inch', 'Core: Rubberised coir (high density)', 'Comfort layer: 1 inch PU foam', 'Firmness: Firm', 'Cover: Quilted knitted fabric' ) ),
		array( 'Natura Coir Comfort Mattress', 'mattresses', array( 'coir' ), array( 'home', 'institution' ), 11800, 8850, 'FD-COIR-102', 0, '', 'Single, Double, Queen, King', '3 Years', 'Everyday coir mattress with a soft foam top – great value for homes and hostels.', array( 'Breathable natural coir core', 'Soft foam comfort layer on top', 'Long lasting – does not sag', 'Thickness: 4 & 5 inch', 'Core: Natural coir', 'Firmness: Medium firm' ) ),
		array( 'Pure Latex Luxury Mattress', 'mattresses', array( 'latex' ), array( 'home' ), 42000, 31500, 'FD-LTX-201', 1, 'Premium', 'Double, Queen, King, Custom', '10 Years', '100% natural latex for pressure relief, bounce and cool, hygienic sleep.', array( '#Natural comfort', '100% natural latex from Kerala rubber', 'Pressure relieving and bouncy', 'Naturally anti-microbial and dust-mite resistant', 'Pin-core ventilation for cool sleep', 'Thickness: 6 & 8 inch', 'Core: Natural latex (85 kg/m³)', 'Firmness: Medium', 'Cover: Organic cotton, removable' ) ),
		array( 'Latex Coir Hybrid Mattress', 'mattresses', array( 'latex', 'coir' ), array( 'home' ), 28500, 22800, 'FD-LTX-202', 0, '', 'Single, Double, Queen, King', '7 Years', 'The firm support of coir with a plush natural latex comfort layer.', array( 'Dual comfort – latex top, coir base', 'Excellent spinal support', 'Thickness: 6 inch', 'Comfort layer: 2 inch natural latex', 'Support layer: 4 inch rubberised coir', 'Firmness: Medium firm' ) ),
		array( 'Pocket Spring Royale Mattress', 'mattresses', array( 'spring' ), array( 'home' ), 36000, 25200, 'FD-SPR-301', 1, 'Top Rated', 'Queen, King', '10 Years', 'Individually pocketed springs that move with you for zero partner disturbance.', array( 'Individually pocketed springs', 'No partner disturbance', 'Euro-top pillow layer for plush comfort', 'Edge support all around', 'Thickness: 8 & 10 inch', 'Springs: 1,200+ pocketed coils (Queen)', 'Firmness: Medium soft' ) ),
		array( 'Bonnell Spring Classic Mattress', 'mattresses', array( 'spring' ), array( 'home', 'institution' ), 19500, 14600, 'FD-SPR-302', 0, '', 'Single, Double, Queen, King', '5 Years', 'Time-tested bonnell spring support with a comfortable quilted top.', array( 'Interconnected bonnell springs', 'Even support and good airflow', 'Thickness: 6 & 8 inch', 'Springs: Bonnell coil unit', 'Firmness: Medium' ) ),
		array( 'Memory Foam Cloud Mattress', 'mattresses', array( 'foam' ), array( 'home' ), 24000, 16800, 'FD-FOM-401', 1, 'New', 'Single, Double, Queen, King', '7 Years', 'Body-hugging memory foam that relieves pressure points for deep sleep.', array( 'Contours to your body shape', 'Relieves shoulder and hip pressure', 'Cool gel-infused top layer', 'Thickness: 6 & 8 inch', 'Comfort: 2 inch gel memory foam', 'Support: HR foam base', 'Firmness: Medium soft' ) ),
		array( 'HR Foam Hostel Mattress', 'mattresses', array( 'foam' ), array( 'institution' ), 6500, 5200, 'FD-FOM-402', 0, 'Bulk Deal', 'Single, Custom', '2 Years', 'Durable high-resilience foam mattress for hostels, PGs and dormitories.', array( 'Lightweight and easy to handle', 'Durable high-resilience foam', 'Tough, easy-clean cover', 'Thickness: 3 & 4 inch', 'Density: 32 kg/m³', 'Special pricing for bulk orders' ) ),
		array( 'MediCare Hospital Bed Mattress', 'mattresses', array( 'foam' ), array( 'medical', 'institution' ), 7800, 6900, 'FD-MED-501', 1, 'Medical', 'Hospital bed (3 ft × 6 ft), Custom', '2 Years', 'Waterproof, fluid-resistant hospital mattress for patient comfort and hygiene.', array( 'Waterproof and fluid-resistant cover', 'Anti-bacterial, easy to sanitise', 'Fits standard and fowler beds', 'Thickness: 4 inch', 'Core: Medical grade HR foam', 'Cover: PU coated fabric with zip' ) ),
		array( 'Cloud Soft Fibre Pillow', 'pillows-bolsters', array( 'fibre' ), array( 'home', 'institution' ), 850, 599, 'FD-PIL-601', 1, '', 'Standard (17×27 in), King (20×30 in)', '1 Year', 'Fluffy hollow-fibre pillow with a breathable cotton cover.', array( 'Soft, fluffy and resilient', 'Hollow siliconised fibre filling', 'Machine-washable cover', 'Filling: 800 g hollow fibre', 'Cover: 100% cotton' ) ),
		array( 'Latex Contour Pillow', 'pillows-bolsters', array( 'latex' ), array( 'home', 'medical' ), 2400, 1790, 'FD-PIL-602', 0, '', 'Standard', '3 Years', 'Ergonomic contour pillow in natural latex for neck support.', array( 'Ergonomic neck support', 'Natural latex – keeps its shape', 'Ventilated for cool sleep', 'Height: 10 cm / 12 cm', 'Cover: Removable bamboo fabric' ) ),
		array( 'Cylindrical Bolster', 'pillows-bolsters', array( 'fibre' ), array( 'home' ), 950, 750, 'FD-BOL-603', 0, '', '30 in, 36 in', '1 Year', 'Classic soft bolster – perfect for side sleepers and back support.', array( 'Supports legs, back and arms', 'Soft fibre filling', 'Length: 30 / 36 inch', 'Diameter: 8 inch' ) ),
		array( 'Sofa Cushion Set (5 pcs)', 'cushions', array( 'fibre' ), array( 'home' ), 2500, 1899, 'FD-CUS-701', 0, 'Combo', '16×16 in', '6 Months', 'A set of five plush cushions with removable printed covers.', array( 'Set of 5 cushions with covers', 'Plush fibre filling', 'Removable, washable covers', 'Size: 16 × 16 inch' ) ),
		array( 'Comfort 3-Seater Fabric Sofa', 'sofas', array( 'foam' ), array( 'home', 'institution' ), 38000, 29900, 'FD-SOF-801', 1, '', '3 Seater, 3+1+1 Set', '3 Years', 'Modern three-seater sofa on a solid wood frame with HR foam seats.', array( 'Solid hardwood frame', 'High-resilience foam seats that stay firm', 'Stain-resistant upholstery', 'Dimensions: 190 × 85 × 85 cm', 'Seat: 40 density HR foam', 'Frame warranty: 3 years' ) ),
		array( 'Hanging Egg Chair with Stand', 'egg-chairs', array(), array( 'home' ), 18500, 13900, 'FD-EGG-901', 1, 'New Arrival', 'Single seater', '1 Year', 'Hand-woven swing chair with powder-coated stand and plush cushion.', array( 'Hand-woven weather-resistant wicker', 'Powder-coated steel stand included', 'Thick removable cushion', 'Load capacity: 120 kg', 'Height: 195 cm with stand', 'Use: Indoor & covered outdoor' ) ),
		array( 'Teak Finish Double Cot', 'cots', array(), array( 'home' ), 32000, 26500, 'FD-COT-1001', 0, '', 'Double (4.5×6.25 ft), Queen (5×6.25 ft)', '5 Years', 'Sturdy double cot with a rich teak finish and padded headboard.', array( 'Engineered wood with teak finish', 'Strong slatted base', 'Padded headboard', 'Mattress size: 72 × 54 / 72 × 60 inch' ) ),
		array( 'XXL Bean Bag (Filled)', 'bean-bags', array(), array( 'home' ), 4500, 2999, 'FD-BEN-1101', 0, '', 'XL, XXL, XXXL', '6 Months', 'Comfortable bean bag filled with premium beans – ready to use.', array( 'Pre-filled with premium beans', 'Double-stitched leatherette', 'Inner lining for easy refill', 'Size: XXL' ) ),
		array( 'Cushion Accent Chair', 'cushion-chairs', array( 'foam' ), array( 'home', 'institution' ), 12500, 9800, 'FD-CHR-1201', 0, '', 'Single seater', '1 Year', 'Elegant cushioned accent chair for living rooms, offices and lobbies.', array( 'Deep cushioned seat and back', 'Solid wood legs', 'Seat height: 45 cm' ) ),
	);
}

/**
 * Find or create a term.
 *
 * @param string $name Name.
 * @param string $slug Slug.
 * @param string $tax Taxonomy.
 * @param string $desc Description.
 * @return int Term id.
 */
function fd_demo_term( $name, $slug, $tax, $desc = '' ) {
	$t = get_term_by( 'slug', $slug, $tax );
	if ( $t ) {
		return (int) $t->term_id;
	}
	$r = wp_insert_term(
		$name,
		$tax,
		array(
			'slug'        => $slug,
			'description' => $desc,
		)
	);
	return is_wp_error( $r ) ? 0 : (int) $r['term_id'];
}

/**
 * Find or create a page with a template.
 *
 * @param string $title Title.
 * @param string $slug Slug.
 * @param string $template Template file ('' for default).
 * @param string $content Content.
 * @return int Page id.
 */
function fd_demo_page( $title, $slug, $template, $content = '' ) {
	if ( $template ) {
		$existing = get_posts(
			array(
				'post_type'      => 'page',
				'post_status'    => array( 'publish', 'draft', 'private' ),
				'meta_key'       => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery
				'meta_value'     => $template, // phpcs:ignore WordPress.DB.SlowDBQuery
				'fields'         => 'ids',
				'posts_per_page' => 1,
			)
		);
		if ( $existing ) {
			return (int) $existing[0];
		}
	}
	$page = get_page_by_path( $slug );
	if ( $page ) {
		if ( $template ) {
			update_post_meta( $page->ID, '_wp_page_template', $template );
		}
		return (int) $page->ID;
	}
	$id = wp_insert_post(
		array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => $title,
			'post_name'    => $slug,
			'post_content' => $content,
		)
	);
	if ( $id && ! is_wp_error( $id ) && $template ) {
		update_post_meta( $id, '_wp_page_template', $template );
	}
	return is_wp_error( $id ) ? 0 : (int) $id;
}

/**
 * Create a nav menu (if missing) and assign it to a location (if empty).
 *
 * @param string $name Menu name.
 * @param string $location Theme location.
 * @param array  $items Items: [title, url] or [title, 'page', id] or [title, 'archive', post_type] or [title, 'term', term_id, taxonomy], optional 'children'.
 */
function fd_demo_menu( $name, $location, $items ) {
	$locations = get_theme_mod( 'nav_menu_locations', array() );
	if ( ! empty( $locations[ $location ] ) && wp_get_nav_menu_object( $locations[ $location ] ) ) {
		return;
	}
	$menu = wp_get_nav_menu_object( $name );
	if ( $menu ) {
		$menu_id = (int) $menu->term_id;
	} else {
		$menu_id = wp_create_nav_menu( $name );
		if ( is_wp_error( $menu_id ) ) {
			return;
		}
		$add = function ( $item, $parent = 0 ) use ( &$add, $menu_id ) {
			$args = array(
				'menu-item-title'     => $item[0],
				'menu-item-status'    => 'publish',
				'menu-item-parent-id' => $parent,
			);
			if ( isset( $item[1] ) && 'page' === $item[1] ) {
				$args += array(
					'menu-item-type'      => 'post_type',
					'menu-item-object'    => 'page',
					'menu-item-object-id' => $item[2],
				);
			} elseif ( isset( $item[1] ) && 'archive' === $item[1] ) {
				$args += array(
					'menu-item-type'   => 'post_type_archive',
					'menu-item-object' => $item[2],
				);
			} elseif ( isset( $item[1] ) && 'term' === $item[1] ) {
				$args += array(
					'menu-item-type'      => 'taxonomy',
					'menu-item-object'    => $item[3],
					'menu-item-object-id' => $item[2],
				);
			} else {
				$args += array(
					'menu-item-type' => 'custom',
					'menu-item-url'  => $item[1],
				);
			}
			$id = wp_update_nav_menu_item( $menu_id, 0, $args );
			if ( ! is_wp_error( $id ) && ! empty( $item['children'] ) ) {
				foreach ( $item['children'] as $child ) {
					$add( $child, $id );
				}
			}
		};
		foreach ( $items as $item ) {
			$add( $item );
		}
	}
	$locations[ $location ] = $menu_id;
	set_theme_mod( 'nav_menu_locations', $locations );
}

/**
 * Run the import.
 */
function fd_demo_import() {
	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 600 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
	}
	wp_raise_memory_limit( 'admin' );
	require_once ABSPATH . 'wp-admin/includes/image.php';
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	fd_register_content_types();

	// Permalinks.
	if ( ! get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
	}

	/* Taxonomies ------------------------------------------------------- */
	$cat_ids = array();
	foreach ( fd_demo_categories() as $slug => $c ) {
		$tid              = fd_demo_term( $c[0], $slug, 'fd_product_cat', $c[3] );
		$cat_ids[ $slug ] = $tid;
		if ( ! $tid ) {
			continue;
		}
		if ( ! get_term_meta( $tid, 'fd_tagline', true ) ) {
			update_term_meta( $tid, 'fd_tagline', $c[1] );
		}
		if ( ! get_term_meta( $tid, 'fd_thumb_id', true ) ) {
			$img = fd_demo_image( 'category-' . $slug, 600, 600, $c[2], fd_demo_colors( $c[2], 'mattresses' === $slug ? 'coir' : '', 1 ) );
			if ( $img ) {
				update_term_meta( $tid, 'fd_thumb_id', $img );
			}
		}
		if ( ! get_term_meta( $tid, 'fd_banner_id', true ) ) {
			$img = fd_demo_image( 'category-banner-' . $slug, 1200, 600, $c[2], fd_demo_colors( $c[2], 'mattresses' === $slug ? 'latex' : '', 2 ), 'right' );
			if ( $img ) {
				update_term_meta( $tid, 'fd_banner_id', $img );
			}
		}
	}
	$type_ids = array();
	foreach ( array(
		'coir'   => 'Coir',
		'latex'  => 'Latex',
		'spring' => 'Spring',
		'foam'   => 'Foam',
		'fibre'  => 'Fibre',
	) as $slug => $name ) {
		$type_ids[ $slug ] = fd_demo_term( $name, $slug, 'fd_product_type' );
	}
	$usage_ids = array();
	foreach ( array(
		'home'        => 'Home',
		'institution' => 'Institution',
		'medical'     => 'Medical',
	) as $slug => $name ) {
		$usage_ids[ $slug ] = fd_demo_term( $name, $slug, 'fd_product_usage' );
	}

	/* Products --------------------------------------------------------- */
	$kinds = array();
	foreach ( fd_demo_categories() as $slug => $c ) {
		$kinds[ $slug ] = $c[2];
	}
	$order = 0;
	foreach ( fd_demo_products() as $p ) {
		list( $title, $cat, $types, $usages, $mrp, $price, $sku, $featured, $badge, $sizes, $warranty, $excerpt, $features ) = $p;
		$order++;
		$exists = get_posts(
			array(
				'post_type'      => 'fd_product',
				'post_status'    => 'any',
				'meta_key'       => '_fd_sku', // phpcs:ignore WordPress.DB.SlowDBQuery
				'meta_value'     => $sku, // phpcs:ignore WordPress.DB.SlowDBQuery
				'fields'         => 'ids',
				'posts_per_page' => 1,
			)
		);
		if ( $exists ) {
			continue;
		}
		$content  = '<p>' . esc_html( $excerpt ) . ' ' . esc_html__( 'Every piece is manufactured at the Fibrodreamz factory in Manjeri, Kerala, using carefully selected materials and finished by experienced craftsmen.', 'fibrodreamz' ) . '</p>';
		$content .= '<p>' . esc_html__( 'Available in standard and custom sizes. Visit our showroom to experience it in person, or contact us on WhatsApp for size and delivery details.', 'fibrodreamz' ) . '</p>';
		$id       = wp_insert_post(
			array(
				'post_type'    => 'fd_product',
				'post_status'  => 'publish',
				'post_title'   => $title,
				'post_excerpt' => $excerpt,
				'post_content' => $content,
				'menu_order'   => $order,
			)
		);
		if ( ! $id || is_wp_error( $id ) ) {
			continue;
		}
		update_post_meta( $id, '_fd_demo', 1 );
		update_post_meta( $id, '_fd_sku', $sku );
		update_post_meta( $id, '_fd_mrp', (string) $mrp );
		update_post_meta( $id, '_fd_price', (string) $price );
		update_post_meta( $id, '_fd_sizes', $sizes );
		update_post_meta( $id, '_fd_warranty', $warranty );
		update_post_meta( $id, '_fd_warranty_details', sprintf( "%s manufacturer's warranty against manufacturing defects such as sagging beyond 1 inch, spring breakage or foam/coir disintegration under normal domestic use.\nThe warranty does not cover normal softening, stains, burns, physical damage or use on an unsuitable base.\nKeep your invoice safely – it is required for warranty claims.", $warranty ) );
		update_post_meta( $id, '_fd_features', implode( "\n", $features ) );
		if ( $featured ) {
			update_post_meta( $id, '_fd_featured', 1 );
		}
		if ( $badge ) {
			update_post_meta( $id, '_fd_badge', $badge );
		}
		fd_sync_product_meta( $id );
		if ( ! empty( $cat_ids[ $cat ] ) ) {
			wp_set_object_terms( $id, array( $cat_ids[ $cat ] ), 'fd_product_cat' );
		}
		wp_set_object_terms( $id, array_values( array_filter( array_intersect_key( $type_ids, array_flip( $types ) ) ) ), 'fd_product_type' );
		wp_set_object_terms( $id, array_values( array_filter( array_intersect_key( $usage_ids, array_flip( $usages ) ) ) ), 'fd_product_usage' );

		// Images: main + 2 gallery variants.
		$kind     = isset( $kinds[ $cat ] ) ? $kinds[ $cat ] : 'chair';
		$material = $types ? $types[0] : '';
		$main     = fd_demo_image( sanitize_title( $title ), 900, 900, $kind, fd_demo_colors( $kind, $material, $order ), 'center', $id );
		if ( $main ) {
			set_post_thumbnail( $id, $main );
			$gallery = array();
			for ( $v = 1; $v <= 2; $v++ ) {
				$g = fd_demo_image( sanitize_title( $title ) . '-' . ( $v + 1 ), 900, 900, $kind, fd_demo_colors( $kind, isset( $types[ $v ] ) ? $types[ $v ] : $material, $order + $v ), 'center', $id );
				if ( $g ) {
					$gallery[] = $g;
				}
			}
			if ( $gallery ) {
				update_post_meta( $id, '_fd_gallery', implode( ',', $gallery ) );
			}
		}
	}

	// Hand-pick related products for the mattresses (pillows & bolsters).
	$pillows = get_posts(
		array(
			'post_type'      => 'fd_product',
			'fields'         => 'ids',
			'posts_per_page' => 3,
			'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery
				array(
					'taxonomy' => 'fd_product_cat',
					'field'    => 'slug',
					'terms'    => array( 'pillows-bolsters', 'cushions' ),
				),
			),
		)
	);
	if ( $pillows ) {
		$mattresses = get_posts(
			array(
				'post_type'      => 'fd_product',
				'fields'         => 'ids',
				'posts_per_page' => -1,
				'meta_key'       => '_fd_demo', // phpcs:ignore WordPress.DB.SlowDBQuery
				'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery
					array(
						'taxonomy' => 'fd_product_cat',
						'field'    => 'slug',
						'terms'    => 'mattresses',
					),
				),
			)
		);
		foreach ( $mattresses as $mid ) {
			if ( ! get_post_meta( $mid, '_fd_related', true ) ) {
				update_post_meta( $mid, '_fd_related', implode( ',', $pillows ) );
			}
		}
	}

	/* Pages ------------------------------------------------------------ */
	$home    = fd_demo_page( 'Home', 'home', '' );
	$about   = fd_demo_page(
		'About Us',
		'about-us',
		'template-about.php',
		"<!-- wp:paragraph -->\n<p>Established in <strong>1996</strong> in <strong>Manjeri, Malappuram, Kerala</strong>, Fibrodreamz is a leading manufacturer of coir, latex, spring and foam beds for homes, institutions and medical use.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>Alongside our mattresses we make pillows, bolsters and cushions, and a growing range of furniture – sofas, hanging egg chairs, cots, bean bags and cushion chairs. Everything is built with one goal: better sleep and everyday comfort for families across Kerala.</p>\n<!-- /wp:paragraph -->"
	);
	$cats    = fd_demo_page( 'Categories', 'categories', 'template-categories.php' );
	$whole   = fd_demo_page(
		'Wholesale',
		'wholesale',
		'template-wholesale.php',
		"<!-- wp:paragraph -->\n<p>Fibrodreamz partners with dealers, distributors and institutions across Kerala. Whether you run a furniture store, supply hostels and hotels, or equip a hospital, we offer factory-direct pricing, custom sizes and dependable delivery.</p>\n<!-- /wp:paragraph -->"
	);
	$testi   = fd_demo_page( 'Testimonials', 'testimonials', 'template-testimonials.php' );
	$contact = fd_demo_page(
		'Contact Us',
		'contact',
		'template-contact.php',
		"<!-- wp:paragraph -->\n<p>Have a question about a mattress, a custom size or a bulk order? Send us a message and our team will get back to you within one working day.</p>\n<!-- /wp:paragraph -->"
	);
	if ( $home && 'page' !== get_option( 'show_on_front' ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $home );
	}

	/* Menus ------------------------------------------------------------ */
	$cat_children = array();
	foreach ( $cat_ids as $tid ) {
		if ( $tid ) {
			$term = get_term( $tid, 'fd_product_cat' );
			if ( $term && ! is_wp_error( $term ) ) {
				$cat_children[] = array( $term->name, 'term', $tid, 'fd_product_cat' );
			}
		}
	}
	fd_demo_menu(
		'Primary Menu',
		'primary',
		array(
			array( 'Home', 'page', $home ),
			array( 'About Us', 'page', $about ),
			array(
				'Products',
				'archive',
				'fd_product',
				'children' => $cat_children,
			),
			array( 'Categories', 'page', $cats ),
			array( 'Wholesale', 'page', $whole ),
			array( 'Testimonials', 'page', $testi ),
			array( 'Contact', 'page', $contact ),
		)
	);
	fd_demo_menu(
		'Quick Links',
		'footer_1',
		array(
			array( 'Home', 'page', $home ),
			array( 'About Us', 'page', $about ),
			array( 'All Products', 'archive', 'fd_product' ),
			array( 'Testimonials', 'page', $testi ),
			array( 'Contact Us', 'page', $contact ),
		)
	);
	fd_demo_menu( 'Products', 'footer_2', array_slice( $cat_children, 0, 6 ) );
	$wurl = get_permalink( $whole );
	fd_demo_menu(
		'Business',
		'footer_3',
		array(
			array( 'Wholesale', 'page', $whole ),
			array( 'Become a Dealer', $wurl . '#dealer' ),
			array( 'Become a Distributor', $wurl . '#distributor' ),
			array( 'Bulk Orders', $wurl . '#bulk' ),
			array( 'Trade Enquiry', $wurl . '#enquiry' ),
		)
	);
	$curl = get_permalink( $contact );
	fd_demo_menu(
		'Customer Care',
		'footer_4',
		array(
			array( 'Factory & Showrooms', $curl . '#locations' ),
			array( 'Send an Enquiry', $curl . '#contact-form' ),
			array( 'Write a Review', get_permalink( $testi ) . '#write' ),
			array( 'Browse Categories', 'page', $cats ),
		)
	);

	/* Slides ----------------------------------------------------------- */
	$has_slides = get_posts(
		array(
			'post_type'      => 'fd_slide',
			'post_status'    => 'any',
			'fields'         => 'ids',
			'posts_per_page' => 1,
		)
	);
	if ( ! $has_slides ) {
		$products_url = get_post_type_archive_link( 'fd_product' );
		$slides       = array(
			array( 'Wake Up to Better Mornings', 'Kerala\'s trusted mattress maker since 1996', 'Coir, latex, spring and foam mattresses crafted in our Manjeri factory for perfect sleep.', 'Shop Mattresses', $cat_ids['mattresses'] ? get_term_link( (int) $cat_ids['mattresses'], 'fd_product_cat' ) : $products_url, 'Visit a Showroom', $curl . '#locations', 'mattress', 'latex', array( 'c2185b', 'f06292' ) ),
			array( 'Natural Latex. Naturally Better Sleep.', 'Up to 30% off premium latex', 'Pressure-relieving, breathable and hygienic – made from Kerala\'s finest natural rubber.', 'Explore Latex', add_query_arg( 'fd_type[]', 'latex', $products_url ), 'View Offers', add_query_arg( array( 'offer' => 1, 'sort' => 'discount' ), $products_url ), 'mattress', 'spring', array( 'ad1457', 'ec407a' ) ),
			array( 'Comfort for Homes, Hostels & Hospitals', 'Wholesale & bulk orders', 'Factory-direct prices on mattresses and furniture for institutions, dealers and distributors.', 'Bulk Enquiry', $wurl . '#enquiry', 'Become a Dealer', $wurl . '#dealer', 'sofa', '', array( '880e4f', 'e8457c' ) ),
		);
		foreach ( $slides as $i => $s ) {
			$sid = wp_insert_post(
				array(
					'post_type'   => 'fd_slide',
					'post_status' => 'publish',
					'post_title'  => $s[0],
					'menu_order'  => $i,
				)
			);
			if ( ! $sid || is_wp_error( $sid ) ) {
				continue;
			}
			update_post_meta( $sid, '_fd_demo', 1 );
			update_post_meta( $sid, '_fd_eyebrow', $s[1] );
			update_post_meta( $sid, '_fd_subtitle', $s[2] );
			update_post_meta( $sid, '_fd_btn_text', $s[3] );
			update_post_meta( $sid, '_fd_btn_url', is_wp_error( $s[4] ) ? $products_url : $s[4] );
			update_post_meta( $sid, '_fd_btn2_text', $s[5] );
			update_post_meta( $sid, '_fd_btn2_url', $s[6] );
			update_post_meta( $sid, '_fd_align', 'left' );
			$colors        = fd_demo_colors( $s[7], $s[8], $i );
			$colors['bg1'] = $s[9][0];
			$colors['bg2'] = $s[9][1];
			$img           = fd_demo_image( 'slide-' . ( $i + 1 ), 1920, 760, $s[7], $colors, 'right', $sid );
			if ( $img ) {
				set_post_thumbnail( $sid, $img );
			}
		}
	}

	/* Locations -------------------------------------------------------- */
	$has_locs = get_posts(
		array(
			'post_type'      => 'fd_location',
			'post_status'    => 'any',
			'fields'         => 'ids',
			'posts_per_page' => 1,
		)
	);
	if ( ! $has_locs ) {
		$phone = fd_opt( 'phone' );
		$locs  = array(
			array( 'Fibrodreamz Factory – Manjeri', 'factory', "Industrial Area, Manjeri\nMalappuram, Kerala 676121", 'factory@fibrodreamz.com', 'Mon – Sat: 8:30 AM – 6:00 PM', 'Manjeri, Malappuram, Kerala' ),
			array( 'Fibrodreamz Showroom – Manjeri', 'showroom', "Main Road, Manjeri\nMalappuram, Kerala 676121", 'sales@fibrodreamz.com', 'Mon – Sun: 9:30 AM – 8:30 PM', 'Manjeri Town, Malappuram, Kerala' ),
			array( 'Fibrodreamz Showroom – Malappuram', 'showroom', "Kunnummal, Malappuram\nKerala 676505", 'malappuram@fibrodreamz.com', 'Mon – Sun: 9:30 AM – 8:30 PM', 'Kunnummal, Malappuram, Kerala' ),
		);
		foreach ( $locs as $i => $l ) {
			$lid = wp_insert_post(
				array(
					'post_type'   => 'fd_location',
					'post_status' => 'publish',
					'post_title'  => $l[0],
					'menu_order'  => $i,
				)
			);
			if ( ! $lid || is_wp_error( $lid ) ) {
				continue;
			}
			update_post_meta( $lid, '_fd_demo', 1 );
			update_post_meta( $lid, '_fd_loc_type', $l[1] );
			update_post_meta( $lid, '_fd_address', $l[2] );
			update_post_meta( $lid, '_fd_phones', $phone );
			update_post_meta( $lid, '_fd_emails', $l[3] );
			update_post_meta( $lid, '_fd_hours', $l[4] );
			update_post_meta( $lid, '_fd_map', $l[5] );
		}
	}

	/* Testimonials (samples – replace before launch) -------------------- */
	$has_testi = get_posts(
		array(
			'post_type'      => 'fd_testimonial',
			'post_status'    => 'any',
			'fields'         => 'ids',
			'posts_per_page' => 1,
		)
	);
	if ( ! $has_testi ) {
		$items = array(
			array( 'Sample Customer A', 'Manjeri', 'Teacher', 5, 'We switched to the Orthocare coir mattress and my back pain has reduced a lot. Firm, comfortable and very good quality for the price. The showroom staff explained every option patiently.' ),
			array( 'Sample Customer B', 'Perinthalmanna', 'Hostel Manager', 5, 'We ordered 120 hostel mattresses. Delivery was on time, the quality is consistent and the pricing was better than any other supplier we contacted.' ),
			array( 'Sample Customer C', 'Kozhikode', 'Doctor', 4, 'The hospital bed mattresses are easy to clean and comfortable for patients. A dependable local manufacturer for our clinic.' ),
			array( 'Sample Customer D', 'Malappuram', 'Software Engineer', 5, 'The pure latex mattress is worth every rupee – no more waking up tired. The hanging egg chair is now everyone\'s favourite spot at home!' ),
			array( 'Sample Customer E', 'Tirur', 'Furniture Dealer', 5, 'Being a Fibrodreamz dealer for years has been great. Good margins, quick restocking and products customers come back for.' ),
		);
		foreach ( $items as $i => $t ) {
			$tid = wp_insert_post(
				array(
					'post_type'    => 'fd_testimonial',
					'post_status'  => 'publish',
					'post_title'   => $t[0],
					'post_content' => $t[4],
					'menu_order'   => $i,
				)
			);
			if ( ! $tid || is_wp_error( $tid ) ) {
				continue;
			}
			update_post_meta( $tid, '_fd_demo', 1 );
			update_post_meta( $tid, '_fd_place', $t[1] );
			update_post_meta( $tid, '_fd_job', $t[2] );
			update_post_meta( $tid, '_fd_rating', (string) $t[3] );
		}
	}

	/* About image ------------------------------------------------------ */
	$opts = get_option( 'fd_options', array() );
	$opts = is_array( $opts ) ? $opts : array();
	if ( empty( $opts['about_image'] ) ) {
		$img = fd_demo_image( 'about-fibrodreamz', 900, 945, 'cot', fd_demo_colors( 'cot', '', 4 ) );
		if ( $img ) {
			$opts['about_image'] = $img;
		}
	}
	// Placeholder social links so the icons show – replace in Settings.
	foreach ( array(
		'facebook'  => 'https://www.facebook.com/',
		'instagram' => 'https://www.instagram.com/',
		'youtube'   => 'https://www.youtube.com/',
		'linkedin'  => 'https://www.linkedin.com/',
	) as $k => $url ) {
		if ( empty( $opts[ $k ] ) ) {
			$opts[ $k ] = $url;
		}
	}
	update_option( 'fd_options', $opts );

	delete_transient( 'fd_price_range' );
	flush_rewrite_rules();
}

<?php
/**
 * Product details page.
 *
 * @package Fibrodreamz
 */

get_header();

while ( have_posts() ) :
	the_post();
	$fd_id       = get_the_ID();
	$fd_p        = fd_prices( $fd_id );
	$fd_sku      = get_post_meta( $fd_id, '_fd_sku', true );
	$fd_badge    = get_post_meta( $fd_id, '_fd_badge', true );
	$fd_sizes    = fd_csv( get_post_meta( $fd_id, '_fd_sizes', true ) );
	$fd_warranty = get_post_meta( $fd_id, '_fd_warranty', true );
	$fd_wdetails = get_post_meta( $fd_id, '_fd_warranty_details', true );
	$fd_features = fd_lines( get_post_meta( $fd_id, '_fd_features', true ) );
	$fd_cats     = get_the_terms( $fd_id, 'fd_product_cat' );
	$fd_types    = get_the_terms( $fd_id, 'fd_product_type' );
	$fd_usages   = get_the_terms( $fd_id, 'fd_product_usage' );

	// Images: featured first, then gallery.
	$fd_images = array();
	if ( has_post_thumbnail() ) {
		$fd_images[] = get_post_thumbnail_id();
	}
	foreach ( array_filter( array_map( 'absint', explode( ',', (string) get_post_meta( $fd_id, '_fd_gallery', true ) ) ) ) as $fd_img ) {
		if ( ! in_array( $fd_img, $fd_images, true ) && wp_attachment_is_image( $fd_img ) ) {
			$fd_images[] = $fd_img;
		}
	}

	$fd_wa = fd_whatsapp_url(
		sprintf(
			/* translators: 1: product, 2: SKU, 3: URL */
			__( 'Hi, I would like to enquire about %1$s (SKU: %2$s) – %3$s', 'fibrodreamz' ),
			wp_strip_all_tags( get_the_title() ),
			$fd_sku ? $fd_sku : '-',
			get_permalink()
		)
	);
	$fd_enquire = add_query_arg( 'product', $fd_id, fd_template_url( 'template-contact.php', 'contact' ) ) . '#contact-form';

	// Split features into a spec table and a bullet list.
	$fd_specs   = array();
	$fd_bullets = array();
	foreach ( $fd_features as $fd_line ) {
		if ( 0 === strpos( $fd_line, '#' ) ) {
			$fd_bullets[] = array( 'h', trim( ltrim( $fd_line, '#' ) ) );
		} elseif ( preg_match( '/^([^:]{2,40}):\s*(.+)$/u', $fd_line, $fd_m ) ) {
			$fd_specs[] = array( trim( $fd_m[1] ), trim( $fd_m[2] ) );
		} else {
			$fd_bullets[] = array( 'li', ltrim( $fd_line, "-•* \t" ) );
		}
	}
	?>
	<div class="product-top">
		<div class="container">
			<?php fd_breadcrumbs(); ?>
		</div>
	</div>

	<section class="section section--product">
		<div class="container product">
			<div class="product__gallery" data-gallery>
				<div class="gallery__main">
					<?php if ( $fd_images ) : ?>
						<?php foreach ( $fd_images as $fd_i => $fd_img ) : ?>
							<a class="gallery__slide<?php echo 0 === $fd_i ? ' is-active' : ''; ?>" href="<?php echo esc_url( (string) wp_get_attachment_image_url( $fd_img, 'full' ) ); ?>" target="_blank" rel="noopener" data-gallery-slide="<?php echo esc_attr( (string) $fd_i ); ?>"<?php echo $fd_i ? ' hidden' : ''; ?>>
								<?php
								echo wp_get_attachment_image( // phpcs:ignore WordPress.Security.EscapeOutput
									$fd_img,
									'fd-large',
									false,
									array(
										'loading' => $fd_i ? 'lazy' : 'eager',
										'alt'     => get_the_title() . ( $fd_i ? ' – ' . ( $fd_i + 1 ) : '' ),
									)
								);
								?>
							</a>
						<?php endforeach; ?>
					<?php else : ?>
						<div class="gallery__slide is-active"><?php echo fd_product_image( $fd_id ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
					<?php endif; ?>
					<?php if ( $fd_p['discount'] ) : ?>
						<span class="badge badge--off badge--lg"><?php echo esc_html( sprintf( /* translators: %d percent */ __( '%d%% OFF', 'fibrodreamz' ), $fd_p['discount'] ) ); ?></span>
					<?php endif; ?>
				</div>
				<?php if ( count( $fd_images ) > 1 ) : ?>
					<div class="gallery__thumbs" role="tablist" aria-label="<?php esc_attr_e( 'Product images', 'fibrodreamz' ); ?>">
						<?php foreach ( $fd_images as $fd_i => $fd_img ) : ?>
							<button type="button" role="tab" class="gallery__thumb<?php echo 0 === $fd_i ? ' is-active' : ''; ?>" data-gallery-thumb="<?php echo esc_attr( (string) $fd_i ); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %d image number */ __( 'Image %d', 'fibrodreamz' ), $fd_i + 1 ) ); ?>">
								<?php echo wp_get_attachment_image( $fd_img, 'thumbnail', false, array( 'loading' => 'lazy' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
							</button>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>

			<div class="product__info">
				<div class="product__tags">
					<?php
					foreach ( array( $fd_cats, $fd_types ) as $fd_list ) {
						if ( $fd_list && ! is_wp_error( $fd_list ) ) {
							foreach ( $fd_list as $fd_t ) {
								echo '<a class="chip" href="' . esc_url( get_term_link( $fd_t ) ) . '">' . esc_html( $fd_t->name ) . '</a>';
							}
						}
					}
					if ( $fd_badge ) {
						echo '<span class="chip chip--hot">' . esc_html( $fd_badge ) . '</span>';
					}
					?>
				</div>
				<h1 class="product__title"><?php the_title(); ?></h1>
				<?php if ( $fd_sku ) : ?>
					<p class="product__sku"><?php esc_html_e( 'SKU:', 'fibrodreamz' ); ?> <span><?php echo esc_html( $fd_sku ); ?></span></p>
				<?php endif; ?>

				<div class="product__price">
					<?php if ( $fd_p['price'] ) : ?>
						<div class="price price--lg">
							<span class="price__now"><?php echo esc_html( fd_inr( $fd_p['price'] ) ); ?></span>
							<?php if ( $fd_p['discount'] ) : ?>
								<span class="price__mrp"><?php esc_html_e( 'MRP', 'fibrodreamz' ); ?> <del><?php echo esc_html( fd_inr( $fd_p['mrp'] ) ); ?></del></span>
								<span class="price__pct"><?php echo esc_html( sprintf( /* translators: %d percent */ __( '%d%% off', 'fibrodreamz' ), $fd_p['discount'] ) ); ?></span>
							<?php endif; ?>
						</div>
						<?php if ( $fd_p['discount'] ) : ?>
							<p class="product__save"><?php echo esc_html( sprintf( /* translators: %s amount */ __( 'You save %s', 'fibrodreamz' ), fd_inr( $fd_p['save'] ) ) ); ?></p>
						<?php endif; ?>
						<p class="product__tax"><?php esc_html_e( 'Inclusive of all taxes. Prices may vary by size.', 'fibrodreamz' ); ?></p>
					<?php else : ?>
						<div class="price price--lg"><span class="price__now price__now--ask"><?php esc_html_e( 'Price on request', 'fibrodreamz' ); ?></span></div>
					<?php endif; ?>
				</div>

				<?php if ( has_excerpt() ) : ?>
					<div class="product__short"><?php the_excerpt(); ?></div>
				<?php endif; ?>

				<?php if ( $fd_sizes ) : ?>
					<div class="product__sizes">
						<span class="product__label"><?php echo fd_icon( 'ruler' ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <?php esc_html_e( 'Available sizes', 'fibrodreamz' ); ?></span>
						<ul>
							<?php foreach ( $fd_sizes as $fd_size ) : ?>
								<li><?php echo esc_html( $fd_size ); ?></li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endif; ?>

				<ul class="product__perks">
					<?php if ( $fd_warranty ) : ?>
						<li><?php echo fd_icon( 'shield' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><strong><?php echo esc_html( $fd_warranty ); ?></strong> <?php esc_html_e( 'warranty', 'fibrodreamz' ); ?></span></li>
					<?php endif; ?>
					<li><?php echo fd_icon( 'factory' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php esc_html_e( 'Factory direct from Manjeri', 'fibrodreamz' ); ?></span></li>
					<li><?php echo fd_icon( 'truck' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php esc_html_e( 'Delivery across Kerala', 'fibrodreamz' ); ?></span></li>
					<?php if ( $fd_usages && ! is_wp_error( $fd_usages ) ) : ?>
						<li><?php echo fd_icon( 'home' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( implode( ', ', wp_list_pluck( $fd_usages, 'name' ) ) ); ?></span></li>
					<?php endif; ?>
				</ul>

				<div class="product__cta">
					<?php if ( $fd_wa ) : ?>
						<a class="btn btn--wa btn--lg" href="<?php echo esc_url( $fd_wa ); ?>" target="_blank" rel="noopener" data-track="whatsapp_click"><?php echo fd_icon( 'whatsapp' ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <?php esc_html_e( 'Enquire on WhatsApp', 'fibrodreamz' ); ?></a>
					<?php endif; ?>
					<a class="btn btn--primary btn--lg" href="<?php echo esc_url( $fd_enquire ); ?>"><?php echo fd_icon( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <?php esc_html_e( 'Send enquiry', 'fibrodreamz' ); ?></a>
					<?php if ( fd_opt( 'phone' ) ) : ?>
						<a class="btn btn--outline btn--lg" href="<?php echo esc_url( fd_tel( fd_opt( 'phone' ) ) ); ?>"><?php echo fd_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <?php esc_html_e( 'Call', 'fibrodreamz' ); ?></a>
					<?php endif; ?>
				</div>
				<p class="product__bulk"><?php echo fd_icon( 'package' ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <?php esc_html_e( 'Buying for a hostel, hotel or hospital?', 'fibrodreamz' ); ?> <a href="<?php echo esc_url( fd_template_url( 'template-wholesale.php', 'wholesale' ) ); ?>#enquiry"><?php esc_html_e( 'Get bulk pricing', 'fibrodreamz' ); ?></a></p>
			</div>
		</div>
	</section>

	<section class="section section--details">
		<div class="container">
			<div class="tabs" data-tabs>
				<div class="tabs__list" role="tablist">
					<?php
					$fd_tabs = array();
					if ( $fd_features ) {
						$fd_tabs['features'] = __( 'Features', 'fibrodreamz' );
					}
					if ( trim( get_the_content() ) ) {
						$fd_tabs['description'] = __( 'Description', 'fibrodreamz' );
					}
					if ( $fd_warranty || $fd_wdetails ) {
						$fd_tabs['warranty'] = __( 'Warranty', 'fibrodreamz' );
					}
					$fd_first = true;
					foreach ( $fd_tabs as $fd_k => $fd_label ) :
						?>
						<button type="button" role="tab" id="tab-<?php echo esc_attr( $fd_k ); ?>" aria-controls="panel-<?php echo esc_attr( $fd_k ); ?>" aria-selected="<?php echo $fd_first ? 'true' : 'false'; ?>" class="tabs__tab<?php echo $fd_first ? ' is-active' : ''; ?>" data-tab="<?php echo esc_attr( $fd_k ); ?>"><?php echo esc_html( $fd_label ); ?></button>
						<?php
						$fd_first = false;
					endforeach;
					?>
				</div>

				<?php $fd_first = array_key_first( $fd_tabs ); ?>
				<?php if ( isset( $fd_tabs['features'] ) ) : ?>
					<div class="tabs__panel" role="tabpanel" id="panel-features" aria-labelledby="tab-features"<?php echo 'features' === $fd_first ? '' : ' hidden'; ?>>
						<div class="features">
							<?php if ( $fd_bullets ) : ?>
								<div class="features__list">
									<?php
									$fd_open = false;
									foreach ( $fd_bullets as $fd_b ) {
										if ( 'h' === $fd_b[0] ) {
											if ( $fd_open ) {
												echo '</ul>';
												$fd_open = false;
											}
											echo '<h3>' . esc_html( $fd_b[1] ) . '</h3>';
											continue;
										}
										if ( ! $fd_open ) {
											echo '<ul class="ticks">';
											$fd_open = true;
										}
										echo '<li>' . fd_icon( 'check' ) . '<span>' . esc_html( $fd_b[1] ) . '</span></li>'; // phpcs:ignore WordPress.Security.EscapeOutput
									}
									if ( $fd_open ) {
										echo '</ul>';
									}
									?>
								</div>
							<?php endif; ?>
							<?php if ( $fd_specs ) : ?>
								<table class="specs">
									<caption><?php esc_html_e( 'Specifications', 'fibrodreamz' ); ?></caption>
									<tbody>
										<?php foreach ( $fd_specs as $fd_s ) : ?>
											<tr><th scope="row"><?php echo esc_html( $fd_s[0] ); ?></th><td><?php echo esc_html( $fd_s[1] ); ?></td></tr>
										<?php endforeach; ?>
										<?php if ( $fd_sku ) : ?>
											<tr><th scope="row"><?php esc_html_e( 'SKU', 'fibrodreamz' ); ?></th><td><?php echo esc_html( $fd_sku ); ?></td></tr>
										<?php endif; ?>
									</tbody>
								</table>
							<?php endif; ?>
						</div>
					</div>
				<?php endif; ?>

				<?php if ( isset( $fd_tabs['description'] ) ) : ?>
					<div class="tabs__panel entry-content" role="tabpanel" id="panel-description" aria-labelledby="tab-description"<?php echo 'description' === $fd_first ? '' : ' hidden'; ?>>
						<?php the_content(); ?>
					</div>
				<?php endif; ?>

				<?php if ( isset( $fd_tabs['warranty'] ) ) : ?>
					<div class="tabs__panel" role="tabpanel" id="panel-warranty" aria-labelledby="tab-warranty"<?php echo 'warranty' === $fd_first ? '' : ' hidden'; ?>>
						<div class="warranty-box">
							<span class="warranty-box__icon"><?php echo fd_icon( 'shield' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
							<div>
								<?php if ( $fd_warranty ) : ?>
									<h3><?php echo esc_html( sprintf( /* translators: %s warranty period */ __( '%s Warranty', 'fibrodreamz' ), $fd_warranty ) ); ?></h3>
								<?php endif; ?>
								<?php if ( $fd_wdetails ) : ?>
									<?php echo wp_kses_post( wpautop( esc_html( $fd_wdetails ) ) ); ?>
								<?php endif; ?>
							</div>
						</div>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<?php
	// Related products: hand-picked, otherwise same type in other categories.
	$fd_related_ids = array_filter( array_map( 'absint', explode( ',', (string) get_post_meta( $fd_id, '_fd_related', true ) ) ) );
	$fd_cat_ids     = ( $fd_cats && ! is_wp_error( $fd_cats ) ) ? wp_list_pluck( $fd_cats, 'term_id' ) : array();
	$fd_type_ids    = ( $fd_types && ! is_wp_error( $fd_types ) ) ? wp_list_pluck( $fd_types, 'term_id' ) : array();

	if ( $fd_related_ids ) {
		$fd_related_args = array(
			'post__in' => $fd_related_ids,
			'orderby'  => 'post__in',
		);
	} else {
		// Complementary items (pillows, bolsters…) from other categories.
		$fd_related_args = array(
			'post__not_in' => array( $fd_id ),
			'orderby'      => 'rand',
			'tax_query'    => $fd_cat_ids ? array( // phpcs:ignore WordPress.DB.SlowDBQuery
				array(
					'taxonomy' => 'fd_product_cat',
					'terms'    => $fd_cat_ids,
					'operator' => 'NOT IN',
				),
			) : array(),
		);
	}
	$fd_related_args['posts_per_page'] = 4;
	ob_start();
	$fd_has_related = fd_product_grid( $fd_related_args );
	$fd_related_html = ob_get_clean();
	if ( $fd_has_related ) :
		?>
	<section class="section section--related">
		<div class="container">
			<?php fd_section_head( __( 'Related Products', 'fibrodreamz' ), __( 'Complete your comfort', 'fibrodreamz' ) ); ?>
			<?php echo $fd_related_html; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in template part. ?>
		</div>
	</section>
		<?php
	endif;
	// Similar products: same category (and type when available).
	$fd_tax = array( 'relation' => 'OR' );
	if ( $fd_cat_ids ) {
		$fd_tax[] = array(
			'taxonomy' => 'fd_product_cat',
			'terms'    => $fd_cat_ids,
		);
	}
	if ( $fd_type_ids ) {
		$fd_tax[] = array(
			'taxonomy' => 'fd_product_type',
			'terms'    => $fd_type_ids,
		);
	}
	$fd_similar_html = '';
	if ( count( $fd_tax ) > 1 ) {
		ob_start();
		fd_product_grid(
			array(
				'posts_per_page' => 4,
				'post__not_in'   => array_merge( array( $fd_id ), $fd_related_ids ),
				'tax_query'      => $fd_tax, // phpcs:ignore WordPress.DB.SlowDBQuery
			)
		);
		$fd_similar_html = ob_get_clean();
	}
	if ( $fd_similar_html ) :
		?>
		<section class="section section--similar section--alt">
			<div class="container">
				<?php fd_section_head( __( 'Similar Products', 'fibrodreamz' ), __( 'You may also like', 'fibrodreamz' ), '', $fd_cats && ! is_wp_error( $fd_cats ) ? get_term_link( $fd_cats[0] ) : '', __( 'View category', 'fibrodreamz' ) ); ?>
				<?php echo $fd_similar_html; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in template part. ?>
			</div>
		</section>
	<?php endif; ?>

	<?php
endwhile;

get_footer();

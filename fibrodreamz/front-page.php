<?php
/**
 * Home page.
 *
 * @package Fibrodreamz
 */

get_header();

$fd_slides = get_posts(
	array(
		'post_type'      => 'fd_slide',
		'post_status'    => 'publish',
		'posts_per_page' => 8,
		'orderby'        => array(
			'menu_order' => 'ASC',
			'date'       => 'DESC',
		),
	)
);
if ( ! $fd_slides ) {
	// Built-in fallback slides until real ones are added.
	$fd_slides = array(
		(object) array(
			'ID'         => 0,
			'post_title' => __( 'Wake Up to Better Mornings', 'fibrodreamz' ),
			'eyebrow'    => __( 'Kerala\'s trusted mattress maker since 1996', 'fibrodreamz' ),
			'subtitle'   => __( 'Coir, latex, spring and foam mattresses crafted in our Manjeri factory for perfect sleep.', 'fibrodreamz' ),
			'btn'        => array( __( 'Shop Mattresses', 'fibrodreamz' ), fd_products_url() ),
			'btn2'       => array( __( 'Visit a Showroom', 'fibrodreamz' ), fd_template_url( 'template-contact.php', 'contact' ) ),
		),
		(object) array(
			'ID'         => 0,
			'post_title' => __( 'Comfort for Homes, Hostels & Hospitals', 'fibrodreamz' ),
			'eyebrow'    => __( 'Wholesale & bulk orders', 'fibrodreamz' ),
			'subtitle'   => __( 'Factory-direct prices on mattresses and furniture for institutions and dealers.', 'fibrodreamz' ),
			'btn'        => array( __( 'Bulk Enquiry', 'fibrodreamz' ), fd_template_url( 'template-wholesale.php', 'wholesale' ) ),
			'btn2'       => array( '', '' ),
		),
	);
}
?>

<section class="hero" aria-roledescription="carousel" aria-label="<?php esc_attr_e( 'Featured', 'fibrodreamz' ); ?>" data-slider>
	<div class="hero__track">
		<?php
		foreach ( $fd_slides as $fd_i => $fd_s ) :
			if ( $fd_s->ID ) {
				$fd_img      = get_the_post_thumbnail_url( $fd_s->ID, 'fd-slide' );
				$fd_eyebrow  = get_post_meta( $fd_s->ID, '_fd_eyebrow', true );
				$fd_sub      = get_post_meta( $fd_s->ID, '_fd_subtitle', true );
				$fd_btn      = array( get_post_meta( $fd_s->ID, '_fd_btn_text', true ), get_post_meta( $fd_s->ID, '_fd_btn_url', true ) );
				$fd_btn2     = array( get_post_meta( $fd_s->ID, '_fd_btn2_text', true ), get_post_meta( $fd_s->ID, '_fd_btn2_url', true ) );
				$fd_align    = get_post_meta( $fd_s->ID, '_fd_align', true );
			} else {
				$fd_img     = '';
				$fd_eyebrow = $fd_s->eyebrow;
				$fd_sub     = $fd_s->subtitle;
				$fd_btn     = $fd_s->btn;
				$fd_btn2    = $fd_s->btn2;
				$fd_align   = 'left';
			}
			?>
			<div class="hero__slide hero__slide--<?php echo esc_attr( $fd_align ? $fd_align : 'left' ); ?><?php echo 0 === $fd_i ? ' is-active' : ''; ?><?php echo $fd_img ? '' : ' hero__slide--plain'; ?>" role="group" aria-roledescription="slide" aria-label="<?php echo esc_attr( ( $fd_i + 1 ) . ' / ' . count( $fd_slides ) ); ?>"<?php echo $fd_i ? ' aria-hidden="true"' : ''; ?>>
				<?php if ( $fd_img ) : ?>
					<img class="hero__bg" src="<?php echo esc_url( $fd_img ); ?>" alt="" <?php echo $fd_i ? 'loading="lazy"' : 'fetchpriority="high"'; ?>>
				<?php endif; ?>
				<div class="container hero__content">
					<?php if ( $fd_eyebrow ) : ?>
						<span class="hero__eyebrow"><?php echo esc_html( $fd_eyebrow ); ?></span>
					<?php endif; ?>
					<<?php echo 0 === $fd_i ? 'h1' : 'h2'; ?> class="hero__title"><?php echo esc_html( $fd_s->post_title ); ?></<?php echo 0 === $fd_i ? 'h1' : 'h2'; ?>>
					<?php if ( $fd_sub ) : ?>
						<p class="hero__text"><?php echo esc_html( $fd_sub ); ?></p>
					<?php endif; ?>
					<div class="hero__buttons">
						<?php if ( $fd_btn[0] && $fd_btn[1] ) : ?>
							<a class="btn btn--primary btn--lg" href="<?php echo esc_url( $fd_btn[1] ); ?>"><?php echo esc_html( $fd_btn[0] ); ?></a>
						<?php endif; ?>
						<?php if ( $fd_btn2[0] && $fd_btn2[1] ) : ?>
							<a class="btn btn--light btn--lg" href="<?php echo esc_url( $fd_btn2[1] ); ?>"><?php echo esc_html( $fd_btn2[0] ); ?></a>
						<?php endif; ?>
					</div>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
	<?php if ( count( $fd_slides ) > 1 ) : ?>
		<button class="hero__arrow hero__arrow--prev" type="button" data-slider-prev aria-label="<?php esc_attr_e( 'Previous slide', 'fibrodreamz' ); ?>"><?php echo fd_icon( 'chevron-left' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
		<button class="hero__arrow hero__arrow--next" type="button" data-slider-next aria-label="<?php esc_attr_e( 'Next slide', 'fibrodreamz' ); ?>"><?php echo fd_icon( 'chevron-right' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
		<div class="hero__dots" role="tablist">
			<?php foreach ( $fd_slides as $fd_i => $fd_s ) : ?>
				<button type="button" role="tab" class="<?php echo 0 === $fd_i ? 'is-active' : ''; ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %d slide number */ __( 'Go to slide %d', 'fibrodreamz' ), $fd_i + 1 ) ); ?>" data-slider-dot="<?php echo esc_attr( (string) $fd_i ); ?>"></button>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</section>

<?php $fd_trust = fd_pairs( fd_opt( 'trust_items' ) ); ?>
<?php if ( $fd_trust ) : ?>
<section class="trust">
	<div class="container trust__grid">
		<?php
		$fd_trust_icons = array( 'award', 'shield', 'truck', 'factory', 'heart', 'tag' );
		foreach ( $fd_trust as $fd_i => $fd_t ) :
			?>
			<div class="trust__item">
				<span class="trust__icon"><?php echo fd_icon( $fd_trust_icons[ $fd_i % count( $fd_trust_icons ) ] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
				<span><strong><?php echo esc_html( $fd_t[0] ); ?></strong><small><?php echo esc_html( $fd_t[1] ); ?></small></span>
			</div>
		<?php endforeach; ?>
	</div>
</section>
<?php endif; ?>

<?php
$fd_cats = get_terms(
	array(
		'taxonomy'   => 'fd_product_cat',
		'hide_empty' => false,
		'parent'     => 0,
		'orderby'    => 'term_id',
	)
);
if ( ! is_wp_error( $fd_cats ) && $fd_cats ) :
	// 1 large tile + small tiles + an "all categories" tile: keep the mosaic free of gaps.
	$fd_total = count( $fd_cats );
	$fd_cats  = array_slice( $fd_cats, 0, $fd_total >= 8 ? 8 : ( $fd_total >= 4 ? 4 : $fd_total ) );
	?>
<section class="section section--cats">
	<div class="container">
		<?php fd_section_head( __( 'Shop by Category', 'fibrodreamz' ), __( 'Explore our range', 'fibrodreamz' ), __( 'From orthopaedic coir mattresses to cosy bean bags – everything for better rest.', 'fibrodreamz' ), fd_template_url( 'template-categories.php', 'categories' ), __( 'All categories', 'fibrodreamz' ) ); ?>
		<div class="cat-banners">
			<?php
			foreach ( $fd_cats as $fd_i => $fd_cat ) :
				$fd_img = fd_term_image_url( $fd_cat, 0 === $fd_i ? 'banner' : 'thumb', 0 === $fd_i ? 'fd-banner' : 'fd-card' );
				$fd_tag = get_term_meta( $fd_cat->term_id, 'fd_tagline', true );
				?>
				<a class="cat-banner<?php echo 0 === $fd_i ? ' cat-banner--wide' : ''; ?>" href="<?php echo esc_url( get_term_link( $fd_cat ) ); ?>">
					<?php if ( $fd_img ) : ?>
						<img src="<?php echo esc_url( $fd_img ); ?>" alt="" loading="lazy">
					<?php endif; ?>
					<span class="cat-banner__body">
						<span class="cat-banner__name"><?php echo esc_html( $fd_cat->name ); ?></span>
						<?php if ( $fd_tag ) : ?>
							<span class="cat-banner__tag"><?php echo esc_html( $fd_tag ); ?></span>
						<?php endif; ?>
						<span class="cat-banner__cta"><?php esc_html_e( 'Shop now', 'fibrodreamz' ); ?> <?php echo fd_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
					</span>
				</a>
			<?php endforeach; ?>
			<a class="cat-banner cat-banner--all" href="<?php echo esc_url( fd_template_url( 'template-categories.php', 'categories' ) ); ?>">
				<span class="cat-banner__body">
					<span class="cat-banner__name"><?php esc_html_e( 'All Categories', 'fibrodreamz' ); ?></span>
					<span class="cat-banner__cta">
						<?php
						/* translators: %d number of categories */
						echo esc_html( sprintf( _n( '%d category', '%d categories', $fd_total, 'fibrodreamz' ), $fd_total ) );
						?>
						<?php echo fd_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					</span>
				</span>
			</a>
		</div>
	</div>
</section>
<?php endif; ?>

<section class="section section--offers">
	<div class="container">
		<?php fd_section_head( fd_opt( 'offers_title' ), __( 'Limited period deals', 'fibrodreamz' ), '', add_query_arg( array( 'offer' => 1, 'sort' => 'discount' ), fd_products_url() ), __( 'All offers', 'fibrodreamz' ) ); ?>
		<div class="offers">
			<?php
			for ( $fd_i = 1; $fd_i <= 3; $fd_i++ ) :
				$fd_title = fd_opt( 'offer' . $fd_i . '_title' );
				if ( ! $fd_title ) {
					continue;
				}
				$fd_link = fd_opt( 'offer' . $fd_i . '_link' );
				$fd_link = $fd_link ? $fd_link : add_query_arg( array( 'offer' => 1, 'sort' => 'discount' ), fd_products_url() );
				$fd_img  = (int) fd_opt( 'offer' . $fd_i . '_image' );
				$fd_src  = $fd_img ? wp_get_attachment_image_url( $fd_img, 'fd-banner' ) : '';
				?>
				<a class="offer offer--<?php echo esc_attr( (string) $fd_i ); ?>" href="<?php echo esc_url( $fd_link ); ?>">
					<?php if ( $fd_src ) : ?>
						<img src="<?php echo esc_url( $fd_src ); ?>" alt="" loading="lazy">
					<?php endif; ?>
					<span class="offer__body">
						<?php if ( fd_opt( 'offer' . $fd_i . '_badge' ) ) : ?>
							<span class="offer__badge"><?php echo esc_html( fd_opt( 'offer' . $fd_i . '_badge' ) ); ?></span>
						<?php endif; ?>
						<span class="offer__title"><?php echo esc_html( $fd_title ); ?></span>
						<span class="offer__text"><?php echo esc_html( fd_opt( 'offer' . $fd_i . '_text' ) ); ?></span>
						<span class="offer__cta"><?php esc_html_e( 'Grab the deal', 'fibrodreamz' ); ?> <?php echo fd_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
					</span>
				</a>
			<?php endfor; ?>
		</div>
		<?php
		fd_product_grid(
			array(
				'posts_per_page' => 4,
				'meta_key'       => '_fd_discount', // phpcs:ignore WordPress.DB.SlowDBQuery
				'orderby'        => 'meta_value_num',
				'order'          => 'DESC',
				'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery
					array(
						'key'     => '_fd_discount',
						'value'   => 0,
						'compare' => '>',
						'type'    => 'NUMERIC',
					),
				),
			),
			'product-grid--deals'
		);
		?>
	</div>
</section>

<section class="section section--featured">
	<div class="container">
		<?php fd_section_head( fd_opt( 'featured_title' ), __( 'Customer favourites', 'fibrodreamz' ), '', fd_products_url(), __( 'View all products', 'fibrodreamz' ) ); ?>
		<?php
		$fd_shown = fd_product_grid(
			array(
				'posts_per_page' => 8,
				'meta_key'       => '_fd_featured', // phpcs:ignore WordPress.DB.SlowDBQuery
				'meta_value'     => '1', // phpcs:ignore WordPress.DB.SlowDBQuery
				'orderby'        => array(
					'menu_order' => 'ASC',
					'date'       => 'DESC',
				),
			)
		);
		if ( ! $fd_shown ) {
			$fd_shown = fd_product_grid( array( 'posts_per_page' => 8 ) );
		}
		if ( ! $fd_shown ) {
			echo '<p class="empty">' . esc_html__( 'Products will appear here once added (Products → Add New) or after importing demo content (Fibrodreamz → Setup & Demo Content).', 'fibrodreamz' ) . '</p>';
		}
		?>
	</div>
</section>

<section class="section section--why">
	<div class="container why">
		<div class="why__intro">
			<span class="eyebrow"><?php esc_html_e( 'The FibroDreamz promise', 'fibrodreamz' ); ?></span>
			<h2 class="section-title"><?php echo esc_html( fd_opt( 'why_title' ) ); ?></h2>
			<p class="section-intro"><?php echo esc_html( fd_opt( 'why_intro' ) ); ?></p>
			<div class="why__stats">
				<div><strong><?php echo esc_html( max( 1, (int) wp_date( 'Y' ) - (int) fd_opt( 'about_established' ) ) ); ?>+</strong><span><?php esc_html_e( 'Years of craftsmanship', 'fibrodreamz' ); ?></span></div>
				<div><strong><?php echo esc_html( (string) count( fd_csv( fd_opt( 'about_segments' ) ) ) ); ?></strong><span><?php echo esc_html( implode( ' · ', fd_csv( fd_opt( 'about_segments' ) ) ) ); ?></span></div>
				<div><strong>4</strong><span><?php esc_html_e( 'Mattress technologies', 'fibrodreamz' ); ?></span></div>
			</div>
			<a class="btn btn--primary" href="<?php echo esc_url( fd_template_url( 'template-about.php', 'about-us' ) ); ?>"><?php esc_html_e( 'Our story', 'fibrodreamz' ); ?></a>
		</div>
		<div class="why__grid">
			<?php foreach ( fd_pairs( fd_opt( 'why_items' ) ) as $fd_i => $fd_w ) : ?>
				<div class="why__item">
					<span class="why__icon"><?php echo fd_icon( fd_cycle_icon( $fd_i ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
					<h3><?php echo esc_html( $fd_w[0] ); ?></h3>
					<p><?php echo esc_html( $fd_w[1] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php
$fd_tq = new WP_Query(
	array(
		'post_type'      => 'fd_testimonial',
		'post_status'    => 'publish',
		'posts_per_page' => 3,
		'no_found_rows'  => true,
		'orderby'        => array(
			'menu_order' => 'ASC',
			'date'       => 'DESC',
		),
	)
);
if ( $fd_tq->have_posts() ) :
	?>
<section class="section section--testimonials">
	<div class="container">
		<?php fd_section_head( __( 'What Our Customers Say', 'fibrodreamz' ), __( 'Testimonials', 'fibrodreamz' ), '', fd_template_url( 'template-testimonials.php', 'testimonials' ), __( 'Read all reviews', 'fibrodreamz' ) ); ?>
		<div class="testimonial-grid">
			<?php
			while ( $fd_tq->have_posts() ) :
				$fd_tq->the_post();
				get_template_part( 'template-parts/testimonial-card' );
			endwhile;
			wp_reset_postdata();
			?>
		</div>
	</div>
</section>
<?php endif; ?>

<section class="section section--tight">
	<div class="container">
		<div class="cta-band">
			<div>
				<span class="eyebrow eyebrow--light"><?php esc_html_e( 'For dealers, hotels, hostels & hospitals', 'fibrodreamz' ); ?></span>
				<h2><?php esc_html_e( 'Partner with Fibrodreamz', 'fibrodreamz' ); ?></h2>
				<p><?php esc_html_e( 'Become a dealer or distributor, or get special pricing on bulk orders direct from our factory.', 'fibrodreamz' ); ?></p>
			</div>
			<a class="btn btn--light btn--lg" href="<?php echo esc_url( fd_template_url( 'template-wholesale.php', 'wholesale' ) ); ?>"><?php esc_html_e( 'Wholesale enquiry', 'fibrodreamz' ); ?></a>
		</div>
	</div>
</section>

<?php
get_footer();

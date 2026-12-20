<?php
/**
 * Template Name: Categories
 *
 * @package Fibrodreamz
 */

get_header();

while ( have_posts() ) :
	the_post();
	fd_page_hero( get_the_title(), has_excerpt() ? get_the_excerpt() : __( 'Browse our complete range of mattresses, sleep accessories and furniture.', 'fibrodreamz' ) );
	$fd_parents = get_terms(
		array(
			'taxonomy'   => 'fd_product_cat',
			'hide_empty' => false,
			'parent'     => 0,
			'orderby'    => 'term_id',
		)
	);
	?>
	<section class="section">
		<div class="container">
			<?php if ( trim( get_the_content() ) ) : ?>
				<div class="entry-content entry-content--intro"><?php the_content(); ?></div>
			<?php endif; ?>

			<?php if ( ! is_wp_error( $fd_parents ) && $fd_parents ) : ?>
				<div class="cat-grid">
					<?php
					foreach ( $fd_parents as $fd_cat ) :
						$fd_img      = fd_term_image_url( $fd_cat, 'thumb', 'fd-card' );
						$fd_children = get_terms(
							array(
								'taxonomy'   => 'fd_product_cat',
								'hide_empty' => false,
								'parent'     => $fd_cat->term_id,
							)
						);
						$fd_desc     = $fd_cat->description ? $fd_cat->description : get_term_meta( $fd_cat->term_id, 'fd_tagline', true );
						?>
						<article class="cat-card">
							<a class="cat-card__media" href="<?php echo esc_url( get_term_link( $fd_cat ) ); ?>" tabindex="-1" aria-hidden="true">
								<?php if ( $fd_img ) : ?>
									<img src="<?php echo esc_url( $fd_img ); ?>" alt="" loading="lazy">
								<?php else : ?>
									<span class="img-placeholder"><?php echo fd_icon( 'moon' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
								<?php endif; ?>
							</a>
							<div class="cat-card__body">
								<h2 class="cat-card__title"><a href="<?php echo esc_url( get_term_link( $fd_cat ) ); ?>"><?php echo esc_html( $fd_cat->name ); ?></a></h2>
								<p class="cat-card__count">
									<?php
									/* translators: %d count */
									echo esc_html( sprintf( _n( '%d product', '%d products', (int) $fd_cat->count, 'fibrodreamz' ), (int) $fd_cat->count ) );
									?>
								</p>
								<?php if ( $fd_desc ) : ?>
									<p class="cat-card__desc"><?php echo esc_html( wp_trim_words( $fd_desc, 22 ) ); ?></p>
								<?php endif; ?>
								<?php if ( ! is_wp_error( $fd_children ) && $fd_children ) : ?>
									<ul class="cat-card__subs">
										<?php foreach ( $fd_children as $fd_child ) : ?>
											<li><a href="<?php echo esc_url( get_term_link( $fd_child ) ); ?>"><?php echo esc_html( $fd_child->name ); ?></a></li>
										<?php endforeach; ?>
									</ul>
								<?php endif; ?>
								<a class="link-arrow" href="<?php echo esc_url( get_term_link( $fd_cat ) ); ?>"><?php esc_html_e( 'View products', 'fibrodreamz' ); ?> <?php echo fd_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			<?php else : ?>
				<p class="empty"><?php esc_html_e( 'No categories yet. Add them under Products → Categories.', 'fibrodreamz' ); ?></p>
			<?php endif; ?>

			<?php
			$fd_types = get_terms(
				array(
					'taxonomy'   => 'fd_product_type',
					'hide_empty' => true,
				)
			);
			if ( ! is_wp_error( $fd_types ) && $fd_types ) :
				?>
				<div class="type-strip">
					<h2><?php esc_html_e( 'Shop by mattress type', 'fibrodreamz' ); ?></h2>
					<div class="type-strip__list">
						<?php foreach ( $fd_types as $fd_t ) : ?>
							<a class="chip chip--lg" href="<?php echo esc_url( get_term_link( $fd_t ) ); ?>"><?php echo esc_html( $fd_t->name ); ?> <small><?php echo esc_html( (string) $fd_t->count ); ?></small></a>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</section>
	<?php
endwhile;

get_footer();

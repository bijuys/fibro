<?php
/**
 * Template Name: Testimonials
 *
 * @package Fibrodreamz
 */

get_header();

while ( have_posts() ) :
	the_post();
	fd_page_hero( get_the_title(), __( 'Real stories from families, institutions and partners who sleep on Fibrodreamz.', 'fibrodreamz' ) );
	$fd_state = fd_form_state( 'testimonial' );
	$fd_paged = max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );
	$fd_q     = new WP_Query(
		array(
			'post_type'      => 'fd_testimonial',
			'post_status'    => 'publish',
			'posts_per_page' => 12,
			'paged'          => $fd_paged,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			),
		)
	);
	?>
	<section class="section">
		<div class="container">
			<?php if ( trim( get_the_content() ) ) : ?>
				<div class="entry-content entry-content--intro"><?php the_content(); ?></div>
			<?php endif; ?>

			<?php if ( $fd_q->have_posts() ) : ?>
				<div class="testimonial-grid testimonial-grid--masonry">
					<?php
					while ( $fd_q->have_posts() ) :
						$fd_q->the_post();
						get_template_part( 'template-parts/testimonial-card' );
					endwhile;
					wp_reset_postdata();
					?>
				</div>
				<?php
				$fd_links = paginate_links(
					array(
						'total'     => $fd_q->max_num_pages,
						'current'   => $fd_paged,
						'prev_text' => '‹',
						'next_text' => '›',
					)
				);
				if ( $fd_links ) {
					echo '<nav class="pagination"><div class="nav-links">' . wp_kses_post( $fd_links ) . '</div></nav>';
				}
				?>
			<?php else : ?>
				<p class="empty"><?php esc_html_e( 'Be the first to share your experience!', 'fibrodreamz' ); ?></p>
			<?php endif; ?>
		</div>
	</section>

	<section class="section section--alt" id="write">
		<div class="container form-layout">
			<div class="form-layout__aside">
				<span class="eyebrow"><?php esc_html_e( 'Share your story', 'fibrodreamz' ); ?></span>
				<h2 class="section-title"><?php esc_html_e( 'Write a testimonial', 'fibrodreamz' ); ?></h2>
				<p><?php esc_html_e( 'Sleeping better on a Fibrodreamz mattress? We\'d love to hear from you. Your testimonial will appear here after a quick review by our team.', 'fibrodreamz' ); ?></p>
			</div>
			<div class="form-card">
				<?php fd_form_notice( $fd_state, __( 'Thank you for your testimonial! It will be published after review.', 'fibrodreamz' ) ); ?>
				<?php fd_form_open( 'testimonial', true ); ?>
				<div class="form-grid">
					<?php
					$fd_opts = array( 'form' => 'tm' );
					fd_input( 'name', __( 'Name', 'fibrodreamz' ), $fd_state, $fd_opts + array( 'required' => true, 'half' => true ) );
					fd_input( 'place', __( 'Place', 'fibrodreamz' ), $fd_state, $fd_opts + array( 'required' => true, 'half' => true ) );
					fd_input( 'job', __( 'Job / Designation', 'fibrodreamz' ), $fd_state, $fd_opts + array( 'half' => true ) );
					fd_input( 'email', __( 'Email (not published)', 'fibrodreamz' ), $fd_state, $fd_opts + array( 'type' => 'email', 'half' => true ) );
					$fd_rating = isset( $fd_state['old']['rating'] ) && $fd_state['old']['rating'] ? (int) $fd_state['old']['rating'] : 5;
					?>
					<fieldset class="form-row form-row--half">
						<legend><?php esc_html_e( 'Rating', 'fibrodreamz' ); ?></legend>
						<div class="rate">
							<?php for ( $fd_r = 5; $fd_r >= 1; $fd_r-- ) : ?>
								<input type="radio" id="fd-rate-<?php echo esc_attr( (string) $fd_r ); ?>" name="rating" value="<?php echo esc_attr( (string) $fd_r ); ?>" <?php checked( $fd_rating, $fd_r ); ?>>
								<label for="fd-rate-<?php echo esc_attr( (string) $fd_r ); ?>" title="<?php echo esc_attr( sprintf( /* translators: %d stars */ _n( '%d star', '%d stars', $fd_r, 'fibrodreamz' ), $fd_r ) ); ?>">★</label>
							<?php endfor; ?>
						</div>
					</fieldset>
					<div class="form-row form-row--half">
						<label for="fd-tm-photo"><?php esc_html_e( 'Your photo (optional)', 'fibrodreamz' ); ?></label>
						<label class="file-input">
							<input type="file" id="fd-tm-photo" name="photo" accept="image/jpeg,image/png,image/webp" data-file-input>
							<span class="file-input__btn"><?php echo fd_icon( 'upload' ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <?php esc_html_e( 'Choose image', 'fibrodreamz' ); ?></span>
							<span class="file-input__name" data-file-name><?php esc_html_e( 'JPG / PNG, max 2 MB', 'fibrodreamz' ); ?></span>
						</label>
					</div>
					<?php
					fd_input( 'testimonial', __( 'Your testimonial', 'fibrodreamz' ), $fd_state, $fd_opts + array( 'type' => 'textarea', 'required' => true, 'rows' => 5 ) );
					fd_captcha_field();
					?>
				</div>
				<button type="submit" class="btn btn--primary btn--lg"><?php echo fd_icon( 'send' ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <?php esc_html_e( 'Submit testimonial', 'fibrodreamz' ); ?></button>
				</form>
			</div>
		</div>
	</section>
	<?php
endwhile;

get_footer();

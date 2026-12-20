<?php
/**
 * Testimonial card (inside the loop).
 *
 * @package Fibrodreamz
 */

$fd_id     = get_the_ID();
$fd_place  = get_post_meta( $fd_id, '_fd_place', true );
$fd_job    = get_post_meta( $fd_id, '_fd_job', true );
$fd_rating = (int) get_post_meta( $fd_id, '_fd_rating', true );
$fd_meta   = implode( ' · ', array_filter( array( $fd_job, $fd_place ) ) );
?>
<figure class="testimonial">
	<span class="testimonial__quote" aria-hidden="true"><?php echo fd_icon( 'quote' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
	<?php if ( $fd_rating ) : ?>
		<?php echo fd_stars( $fd_rating ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
	<?php endif; ?>
	<blockquote class="testimonial__text"><?php echo wp_kses_post( wpautop( get_the_content() ) ); ?></blockquote>
	<figcaption class="testimonial__author">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( 'thumbnail', array( 'class' => 'testimonial__photo', 'loading' => 'lazy' ) ); ?>
		<?php else : ?>
			<span class="testimonial__photo testimonial__photo--initials" aria-hidden="true"><?php echo esc_html( fd_initials( get_the_title() ) ); ?></span>
		<?php endif; ?>
		<span>
			<strong><?php the_title(); ?></strong>
			<?php if ( $fd_meta ) : ?>
				<small><?php echo esc_html( $fd_meta ); ?></small>
			<?php endif; ?>
		</span>
	</figcaption>
</figure>

<?php
/**
 * Single post.
 *
 * @package Fibrodreamz
 */

get_header();

while ( have_posts() ) :
	the_post();
	fd_page_hero( get_the_title(), esc_html( get_the_date() ) );
	?>
	<section class="section">
		<div class="container container--narrow">
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="single-media"><?php the_post_thumbnail( 'fd-banner' ); ?></div>
			<?php endif; ?>
			<article <?php post_class( 'entry-content' ); ?>>
				<?php
				the_content();
				wp_link_pages();
				?>
			</article>
			<nav class="post-nav">
				<?php
				previous_post_link( '<div class="post-nav__prev">%link</div>' );
				next_post_link( '<div class="post-nav__next">%link</div>' );
				?>
			</nav>
		</div>
	</section>
	<?php
endwhile;

get_footer();

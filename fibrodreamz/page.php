<?php
/**
 * Default page.
 *
 * @package Fibrodreamz
 */

get_header();

while ( have_posts() ) :
	the_post();
	fd_page_hero( get_the_title(), has_excerpt() ? get_the_excerpt() : '', (int) get_post_thumbnail_id() );
	?>
	<section class="section">
		<div class="container container--narrow">
			<article <?php post_class( 'entry-content' ); ?>>
				<?php
				the_content();
				wp_link_pages();
				?>
			</article>
		</div>
	</section>
	<?php
endwhile;

get_footer();

<?php
/**
 * Blog / generic archive.
 *
 * @package Fibrodreamz
 */

get_header();

$fd_title = is_home() ? single_post_title( '', false ) : wp_strip_all_tags( get_the_archive_title() );
fd_page_hero( $fd_title ? $fd_title : __( 'News & Updates', 'fibrodreamz' ) );
?>
<section class="section">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<div class="post-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/post-card' );
				endwhile;
				?>
			</div>
			<?php the_posts_pagination( array( 'mid_size' => 1 ) ); ?>
		<?php else : ?>
			<p class="empty"><?php esc_html_e( 'Nothing to show yet.', 'fibrodreamz' ); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();

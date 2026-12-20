<?php
/**
 * Site-wide search (product searches use archive-fd_product.php).
 *
 * @package Fibrodreamz
 */

get_header();

/* translators: %s search query */
fd_page_hero( sprintf( __( 'Search results for "%s"', 'fibrodreamz' ), get_search_query() ) );

$fd_products = new WP_Query(
	array(
		'post_type'      => 'fd_product',
		'post_status'    => 'publish',
		's'              => get_search_query(),
		'posts_per_page' => 8,
	)
);
?>
<section class="section">
	<div class="container">
		<?php if ( $fd_products->have_posts() ) : ?>
			<?php fd_section_head( __( 'Products', 'fibrodreamz' ), '', '', add_query_arg( array( 's' => get_search_query(), 'post_type' => 'fd_product' ), home_url( '/' ) ), __( 'All matching products', 'fibrodreamz' ) ); ?>
			<div class="product-grid">
				<?php
				while ( $fd_products->have_posts() ) :
					$fd_products->the_post();
					fd_product_card( get_the_ID() );
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		<?php endif; ?>

		<?php
		$fd_other = false;
		if ( have_posts() ) :
			ob_start();
			while ( have_posts() ) :
				the_post();
				if ( 'fd_product' === get_post_type() ) {
					continue;
				}
				$fd_other = true;
				get_template_part( 'template-parts/post-card' );
			endwhile;
			$fd_html = ob_get_clean();
			if ( $fd_other ) :
				?>
				<h2 class="section-title section-title--sm"><?php esc_html_e( 'Pages & articles', 'fibrodreamz' ); ?></h2>
				<div class="post-grid"><?php echo $fd_html; // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
				<?php
			endif;
		endif;

		if ( ! $fd_products->have_posts() && ! $fd_other ) :
			?>
			<div class="empty-state">
				<span class="empty-state__icon"><?php echo fd_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
				<h2><?php esc_html_e( 'Nothing found', 'fibrodreamz' ); ?></h2>
				<p><?php esc_html_e( 'Try another word, or browse all products.', 'fibrodreamz' ); ?></p>
				<?php get_search_form(); ?>
			</div>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();

<?php
/**
 * Not found.
 *
 * @package Fibrodreamz
 */

get_header();
?>
<section class="section">
	<div class="container">
		<div class="empty-state empty-state--404">
			<span class="empty-state__big">404</span>
			<h1><?php esc_html_e( 'This page is fast asleep', 'fibrodreamz' ); ?></h1>
			<p><?php esc_html_e( 'The page you are looking for doesn\'t exist or has moved. Try a search or explore our products.', 'fibrodreamz' ); ?></p>
			<?php get_search_form(); ?>
			<p><a class="btn btn--primary" href="<?php echo esc_url( fd_products_url() ); ?>"><?php esc_html_e( 'Browse products', 'fibrodreamz' ); ?></a></p>
		</div>
	</div>
</section>
<?php
get_footer();

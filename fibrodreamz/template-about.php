<?php
/**
 * Template Name: About Us
 *
 * @package Fibrodreamz
 */

get_header();

while ( have_posts() ) :
	the_post();
	$fd_year   = fd_opt( 'about_established' );
	$fd_years  = max( 1, (int) wp_date( 'Y' ) - (int) $fd_year );
	$fd_img_id = (int) fd_opt( 'about_image' );
	$fd_img_id = $fd_img_id ? $fd_img_id : get_post_thumbnail_id();
	fd_page_hero( get_the_title(), __( 'A Kerala family business crafting comfort since', 'fibrodreamz' ) . ' ' . $fd_year );
	?>

	<section class="section">
		<div class="container about-intro">
			<div class="about-intro__media">
				<?php if ( $fd_img_id ) : ?>
					<?php echo wp_get_attachment_image( $fd_img_id, 'fd-large', false, array( 'loading' => 'lazy' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<?php else : ?>
					<div class="about-intro__art" aria-hidden="true"><?php echo fd_icon( 'moon' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
				<?php endif; ?>
				<div class="about-intro__badge"><strong><?php echo esc_html( (string) $fd_years ); ?>+</strong><span><?php esc_html_e( 'years of better sleep', 'fibrodreamz' ); ?></span></div>
			</div>
			<div class="about-intro__text">
				<span class="eyebrow"><?php esc_html_e( 'Who we are', 'fibrodreamz' ); ?></span>
				<h2 class="section-title"><?php esc_html_e( 'Leading mattress & furniture manufacturer from Kerala', 'fibrodreamz' ); ?></h2>
				<div class="entry-content"><?php the_content(); ?></div>
				<dl class="facts">
					<div><dt><?php esc_html_e( 'Company', 'fibrodreamz' ); ?></dt><dd><?php echo esc_html( get_bloginfo( 'name' ) ); ?></dd></div>
					<div><dt><?php esc_html_e( 'Established', 'fibrodreamz' ); ?></dt><dd><?php echo esc_html( $fd_year ); ?></dd></div>
					<div><dt><?php esc_html_e( 'Location', 'fibrodreamz' ); ?></dt><dd><?php echo esc_html( fd_opt( 'about_location' ) ); ?></dd></div>
					<div><dt><?php esc_html_e( 'Made for', 'fibrodreamz' ); ?></dt><dd><?php echo esc_html( implode( ', ', fd_csv( fd_opt( 'about_segments' ) ) ) ); ?></dd></div>
				</dl>
			</div>
		</div>
	</section>

	<section class="section section--alt">
		<div class="container vm">
			<div class="vm__card">
				<span class="vm__icon"><?php echo fd_icon( 'sparkle' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
				<h2><?php esc_html_e( 'Our Vision', 'fibrodreamz' ); ?></h2>
				<p><?php echo esc_html( fd_opt( 'about_vision' ) ); ?></p>
			</div>
			<div class="vm__card">
				<span class="vm__icon"><?php echo fd_icon( 'heart' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
				<h2><?php esc_html_e( 'Our Mission', 'fibrodreamz' ); ?></h2>
				<p><?php echo esc_html( fd_opt( 'about_mission' ) ); ?></p>
			</div>
		</div>
	</section>

	<section class="section">
		<div class="container">
			<?php fd_section_head( __( 'Our Core Values', 'fibrodreamz' ), __( 'What drives us', 'fibrodreamz' ) ); ?>
			<ul class="values">
				<?php
				$fd_value_icons = array( 'award', 'heart', 'shield', 'sparkle', 'users' );
				foreach ( fd_csv( fd_opt( 'about_values' ) ) as $fd_i => $fd_v ) :
					?>
					<li><span class="values__icon"><?php echo fd_icon( $fd_value_icons[ $fd_i % count( $fd_value_icons ) ] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span><?php echo esc_html( $fd_v ); ?></li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>

	<section class="section section--alt">
		<div class="container">
			<?php fd_section_head( __( 'What We Manufacture', 'fibrodreamz' ), __( 'In-house, in Manjeri', 'fibrodreamz' ), __( 'Coir, latex, spring and foam beds for home, institution and medical use.', 'fibrodreamz' ), fd_products_url(), __( 'Browse products', 'fibrodreamz' ) ); ?>
			<div class="make-grid">
				<?php foreach ( fd_pairs( fd_opt( 'about_manufacture' ) ) as $fd_i => $fd_m ) : ?>
					<div class="make">
						<span class="make__num"><?php echo esc_html( str_pad( (string) ( $fd_i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
						<h3><?php echo esc_html( $fd_m[0] ); ?></h3>
						<p><?php echo esc_html( $fd_m[1] ); ?></p>
					</div>
				<?php endforeach; ?>
			</div>
			<div class="segments">
				<?php
				$fd_seg_icons = array( 'home', 'building', 'hospital' );
				foreach ( fd_csv( fd_opt( 'about_segments' ) ) as $fd_i => $fd_seg ) :
					?>
					<div class="segment"><?php echo fd_icon( $fd_seg_icons[ $fd_i % 3 ] ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( $fd_seg ); ?></span></div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="section">
		<div class="container range">
			<div class="range__col">
				<h2><?php esc_html_e( 'Related Products', 'fibrodreamz' ); ?></h2>
				<ul class="pill-list">
					<?php foreach ( fd_csv( fd_opt( 'about_related' ) ) as $fd_item ) : ?>
						<li><?php echo esc_html( $fd_item ); ?></li>
					<?php endforeach; ?>
				</ul>
			</div>
			<div class="range__col">
				<h2><?php esc_html_e( 'Other Products', 'fibrodreamz' ); ?></h2>
				<ul class="pill-list">
					<?php foreach ( fd_csv( fd_opt( 'about_other' ) ) as $fd_item ) : ?>
						<li><?php echo esc_html( $fd_item ); ?></li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
	</section>

	<section class="section section--tight">
		<div class="container">
			<div class="cta-band">
				<div>
					<h2><?php esc_html_e( 'Visit our factory or showroom', 'fibrodreamz' ); ?></h2>
					<p><?php esc_html_e( 'Feel the difference before you buy. Our team will help you pick the perfect mattress.', 'fibrodreamz' ); ?></p>
				</div>
				<a class="btn btn--light btn--lg" href="<?php echo esc_url( fd_template_url( 'template-contact.php', 'contact' ) ); ?>#locations"><?php esc_html_e( 'Find us', 'fibrodreamz' ); ?></a>
			</div>
		</div>
	</section>
	<?php
endwhile;

get_footer();

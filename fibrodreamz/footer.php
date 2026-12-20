<?php
/**
 * Site footer.
 *
 * @package Fibrodreamz
 */

$fd_phone = fd_opt( 'phone' );
?>
</main>

<section class="footer-cta">
	<div class="container footer-cta__inner">
		<div>
			<h2><?php esc_html_e( 'Need help choosing the right mattress?', 'fibrodreamz' ); ?></h2>
			<p><?php esc_html_e( 'Talk to our sleep experts or visit a showroom near you.', 'fibrodreamz' ); ?></p>
		</div>
		<div class="footer-cta__actions">
			<?php if ( $fd_phone ) : ?>
				<a class="btn btn--light" href="<?php echo esc_url( fd_tel( $fd_phone ) ); ?>"><?php echo fd_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <?php echo esc_html( $fd_phone ); ?></a>
			<?php endif; ?>
			<?php if ( fd_whatsapp_url() ) : ?>
				<a class="btn btn--wa" href="<?php echo esc_url( fd_whatsapp_url() ); ?>" target="_blank" rel="noopener" data-track="whatsapp_click"><?php echo fd_icon( 'whatsapp' ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <?php esc_html_e( 'WhatsApp us', 'fibrodreamz' ); ?></a>
			<?php endif; ?>
		</div>
	</div>
</section>

<footer class="site-footer">
	<div class="container footer__grid">
		<div class="footer__brand">
			<?php fd_brand( true ); ?>
			<p class="footer__about"><?php echo esc_html( fd_opt( 'footer_about' ) ); ?></p>
			<ul class="footer__contact">
				<?php if ( fd_opt( 'address_short' ) ) : ?>
					<li><?php echo fd_icon( 'map-pin' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( fd_opt( 'address_short' ) ); ?></span></li>
				<?php endif; ?>
				<?php if ( $fd_phone ) : ?>
					<li><?php echo fd_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><a href="<?php echo esc_url( fd_tel( $fd_phone ) ); ?>"><?php echo esc_html( $fd_phone ); ?></a>
					<?php if ( fd_opt( 'phone_alt' ) ) : ?>
						, <a href="<?php echo esc_url( fd_tel( fd_opt( 'phone_alt' ) ) ); ?>"><?php echo esc_html( fd_opt( 'phone_alt' ) ); ?></a>
					<?php endif; ?>
					</li>
				<?php endif; ?>
				<?php if ( fd_opt( 'email' ) ) : ?>
					<li><?php echo fd_icon( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><a href="<?php echo esc_url( 'mailto:' . fd_opt( 'email' ) ); ?>"><?php echo esc_html( fd_opt( 'email' ) ); ?></a></li>
				<?php endif; ?>
			</ul>
			<?php fd_social_links( 'social social--footer' ); ?>
		</div>
		<?php
		for ( $fd_col = 1; $fd_col <= 4; $fd_col++ ) {
			fd_footer_column( $fd_col );
		}
		?>
	</div>
	<div class="footer__bottom">
		<div class="container footer__bottom-inner">
			<p><?php echo esc_html( str_replace( '{year}', wp_date( 'Y' ), (string) fd_opt( 'copyright' ) ) ); ?></p>
			<p>
				<?php
				/* translators: 1: year, 2: place */
				echo esc_html( sprintf( __( 'Crafting comfort since %1$s · %2$s', 'fibrodreamz' ), fd_opt( 'about_established' ), fd_opt( 'about_location' ) ) );
				?>
			</p>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>

<?php
/**
 * Template Name: Contact
 *
 * @package Fibrodreamz
 */

get_header();

while ( have_posts() ) :
	the_post();
	fd_page_hero( get_the_title(), __( 'Visit our factory and showrooms, call us, or send a message – we\'re happy to help.', 'fibrodreamz' ) );
	$fd_state = fd_form_state( 'contact' );

	// Prefill subject when coming from a product page.
	$fd_subject = '';
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$fd_pid = isset( $_GET['product'] ) ? absint( $_GET['product'] ) : 0;
	if ( $fd_pid && 'fd_product' === get_post_type( $fd_pid ) && 'publish' === get_post_status( $fd_pid ) ) {
		$fd_sku     = get_post_meta( $fd_pid, '_fd_sku', true );
		/* translators: %s product */
		$fd_subject = sprintf( __( 'Enquiry: %s', 'fibrodreamz' ), get_the_title( $fd_pid ) ) . ( $fd_sku ? ' (' . $fd_sku . ')' : '' );
	}

	$fd_locs = get_posts(
		array(
			'post_type'      => 'fd_location',
			'post_status'    => 'publish',
			'posts_per_page' => 50,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'title'      => 'ASC',
			),
		)
	);
	$fd_types = array(
		'factory'  => __( 'Factory', 'fibrodreamz' ),
		'showroom' => __( 'Showroom', 'fibrodreamz' ),
		'office'   => __( 'Office', 'fibrodreamz' ),
	);
	$fd_present = array_unique(
		array_map(
			function ( $l ) {
				return get_post_meta( $l->ID, '_fd_loc_type', true );
			},
			$fd_locs
		)
	);
	?>

	<section class="section section--tight">
		<div class="container quick-contact">
			<?php if ( fd_opt( 'phone' ) ) : ?>
				<a class="quick-contact__item" href="<?php echo esc_url( fd_tel( fd_opt( 'phone' ) ) ); ?>">
					<span class="quick-contact__icon"><?php echo fd_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
					<span><small><?php esc_html_e( 'Call us', 'fibrodreamz' ); ?></small><strong><?php echo esc_html( fd_opt( 'phone' ) ); ?></strong></span>
				</a>
			<?php endif; ?>
			<?php if ( fd_whatsapp_url() ) : ?>
				<a class="quick-contact__item" href="<?php echo esc_url( fd_whatsapp_url() ); ?>" target="_blank" rel="noopener" data-track="whatsapp_click">
					<span class="quick-contact__icon quick-contact__icon--wa"><?php echo fd_icon( 'whatsapp' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
					<span><small><?php esc_html_e( 'WhatsApp', 'fibrodreamz' ); ?></small><strong><?php esc_html_e( 'Chat with us', 'fibrodreamz' ); ?></strong></span>
				</a>
			<?php endif; ?>
			<?php if ( fd_opt( 'email' ) ) : ?>
				<a class="quick-contact__item" href="<?php echo esc_url( 'mailto:' . fd_opt( 'email' ) ); ?>">
					<span class="quick-contact__icon"><?php echo fd_icon( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
					<span><small><?php esc_html_e( 'Email', 'fibrodreamz' ); ?></small><strong><?php echo esc_html( fd_opt( 'email' ) ); ?></strong></span>
				</a>
			<?php endif; ?>
			<div class="quick-contact__item">
				<span class="quick-contact__icon"><?php echo fd_icon( 'clock' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
				<span><small><?php esc_html_e( 'Working hours', 'fibrodreamz' ); ?></small><strong><?php echo esc_html( fd_opt( 'hours' ) ); ?></strong></span>
			</div>
		</div>
	</section>

	<section class="section" id="locations">
		<div class="container">
			<?php fd_section_head( __( 'Our Factory & Showrooms', 'fibrodreamz' ), __( 'Find us', 'fibrodreamz' ) ); ?>
			<?php if ( $fd_locs ) : ?>
				<?php if ( count( array_filter( $fd_present ) ) > 1 ) : ?>
					<div class="loc-tabs" role="tablist" data-loc-tabs>
						<button type="button" role="tab" class="chip is-active" data-loc-filter="all" aria-selected="true"><?php esc_html_e( 'All', 'fibrodreamz' ); ?></button>
						<?php foreach ( $fd_types as $fd_k => $fd_label ) : ?>
							<?php if ( in_array( $fd_k, $fd_present, true ) ) : ?>
								<button type="button" role="tab" class="chip" data-loc-filter="<?php echo esc_attr( $fd_k ); ?>" aria-selected="false"><?php echo esc_html( $fd_label ); ?></button>
							<?php endif; ?>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
				<div class="locations">
					<?php
					foreach ( $fd_locs as $fd_loc ) :
						$fd_t      = get_post_meta( $fd_loc->ID, '_fd_loc_type', true );
						$fd_t      = $fd_t ? $fd_t : 'showroom';
						$fd_addr   = get_post_meta( $fd_loc->ID, '_fd_address', true );
						$fd_phones = fd_lines( get_post_meta( $fd_loc->ID, '_fd_phones', true ) );
						$fd_emails = fd_lines( get_post_meta( $fd_loc->ID, '_fd_emails', true ) );
						$fd_hours  = get_post_meta( $fd_loc->ID, '_fd_hours', true );
						$fd_embed  = get_post_meta( $fd_loc->ID, '_fd_map_embed', true );
						$fd_mapq   = get_post_meta( $fd_loc->ID, '_fd_map', true );
						$fd_mapq   = $fd_mapq ? $fd_mapq : preg_replace( '/\s+/', ' ', $fd_addr );
						if ( ! $fd_embed && $fd_mapq ) {
							$fd_embed = 'https://maps.google.com/maps?q=' . rawurlencode( $fd_mapq ) . '&z=15&output=embed';
						}
						$fd_dir = $fd_mapq ? 'https://www.google.com/maps/dir/?api=1&destination=' . rawurlencode( $fd_mapq ) : '';
						?>
						<article class="location" data-loc-type="<?php echo esc_attr( $fd_t ); ?>">
							<?php if ( $fd_embed ) : ?>
								<div class="location__map">
									<iframe src="<?php echo esc_url( $fd_embed ); ?>" title="<?php echo esc_attr( sprintf( /* translators: %s location */ __( 'Map: %s', 'fibrodreamz' ), $fd_loc->post_title ) ); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
								</div>
							<?php endif; ?>
							<div class="location__body">
								<span class="location__type location__type--<?php echo esc_attr( $fd_t ); ?>"><?php echo fd_icon( 'factory' === $fd_t ? 'factory' : ( 'office' === $fd_t ? 'building' : 'store' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php echo esc_html( isset( $fd_types[ $fd_t ] ) ? $fd_types[ $fd_t ] : ucfirst( $fd_t ) ); ?></span>
								<h3 class="location__name"><?php echo esc_html( $fd_loc->post_title ); ?></h3>
								<ul class="contact-list">
									<?php if ( $fd_addr ) : ?>
										<li><?php echo fd_icon( 'map-pin' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><address><?php echo nl2br( esc_html( $fd_addr ) ); ?></address></li>
									<?php endif; ?>
									<?php if ( $fd_phones ) : ?>
										<li><?php echo fd_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span>
											<?php
											echo implode( // phpcs:ignore WordPress.Security.EscapeOutput
												', ',
												array_map(
													function ( $p ) {
														return '<a href="' . esc_url( fd_tel( $p ) ) . '">' . esc_html( $p ) . '</a>';
													},
													$fd_phones
												)
											);
											?>
										</span></li>
									<?php endif; ?>
									<?php if ( $fd_emails ) : ?>
										<li><?php echo fd_icon( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span>
											<?php
											echo implode( // phpcs:ignore WordPress.Security.EscapeOutput
												', ',
												array_map(
													function ( $e ) {
														return '<a href="' . esc_url( 'mailto:' . $e ) . '">' . esc_html( $e ) . '</a>';
													},
													$fd_emails
												)
											);
											?>
										</span></li>
									<?php endif; ?>
									<?php if ( $fd_hours ) : ?>
										<li><?php echo fd_icon( 'clock' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( $fd_hours ); ?></span></li>
									<?php endif; ?>
								</ul>
								<?php if ( $fd_dir ) : ?>
									<a class="link-arrow" href="<?php echo esc_url( $fd_dir ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Get directions', 'fibrodreamz' ); ?> <?php echo fd_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
								<?php endif; ?>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			<?php else : ?>
				<p class="empty"><?php esc_html_e( 'Add your factory and showrooms under "Locations" in the admin.', 'fibrodreamz' ); ?></p>
			<?php endif; ?>
		</div>
	</section>

	<section class="section section--alt" id="contact-form">
		<div class="container form-layout">
			<div class="form-layout__aside">
				<span class="eyebrow"><?php esc_html_e( 'Send a message', 'fibrodreamz' ); ?></span>
				<h2 class="section-title"><?php esc_html_e( 'We\'d love to hear from you', 'fibrodreamz' ); ?></h2>
				<div class="entry-content"><?php the_content(); ?></div>
				<?php if ( fd_socials() ) : ?>
					<h3 class="follow-title"><?php esc_html_e( 'Follow us', 'fibrodreamz' ); ?></h3>
					<?php fd_social_links( 'social social--lg' ); ?>
				<?php endif; ?>
			</div>
			<div class="form-card">
				<?php fd_form_notice( $fd_state, __( 'Thank you! Your message has been sent. We will get back to you soon.', 'fibrodreamz' ) ); ?>
				<?php fd_form_open( 'contact' ); ?>
				<div class="form-grid">
					<?php
					$fd_opts = array( 'form' => 'ct' );
					fd_input( 'name', __( 'Name', 'fibrodreamz' ), $fd_state, $fd_opts + array( 'required' => true, 'half' => true ) );
					fd_input( 'phone', __( 'Phone', 'fibrodreamz' ), $fd_state, $fd_opts + array( 'type' => 'tel', 'required' => true, 'half' => true ) );
					fd_input( 'email', __( 'Email', 'fibrodreamz' ), $fd_state, $fd_opts + array( 'type' => 'email', 'required' => true, 'half' => true ) );
					if ( $fd_locs ) {
						$fd_loc_opts = array( '' => __( '— Any —', 'fibrodreamz' ) );
						foreach ( $fd_locs as $fd_loc ) {
							$fd_loc_opts[ $fd_loc->post_title ] = $fd_loc->post_title;
						}
						fd_input( 'location', __( 'Nearest showroom', 'fibrodreamz' ), $fd_state, $fd_opts + array( 'type' => 'select', 'options' => $fd_loc_opts, 'half' => true ) );
					}
					fd_input( 'subject', __( 'Subject', 'fibrodreamz' ), $fd_state, $fd_opts + array( 'value' => $fd_subject ) );
					fd_input( 'message', __( 'Message', 'fibrodreamz' ), $fd_state, $fd_opts + array( 'type' => 'textarea', 'required' => true ) );
					fd_captcha_field();
					?>
				</div>
				<button type="submit" class="btn btn--primary btn--lg"><?php echo fd_icon( 'send' ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <?php esc_html_e( 'Send message', 'fibrodreamz' ); ?></button>
				</form>
			</div>
		</div>
	</section>
	<?php
endwhile;

get_footer();

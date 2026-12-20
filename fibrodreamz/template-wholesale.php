<?php
/**
 * Template Name: Wholesale
 *
 * @package Fibrodreamz
 */

get_header();

while ( have_posts() ) :
	the_post();
	fd_page_hero( get_the_title(), __( 'Become a dealer or distributor, or order in bulk – direct from our factory.', 'fibrodreamz' ) );
	$fd_state = fd_form_state( 'wholesale' );
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$fd_type = isset( $_GET['type'] ) ? sanitize_key( $_GET['type'] ) : '';

	$fd_paths = array(
		'dealer'      => array(
			'icon'  => 'store',
			'title' => __( 'Become a Dealer', 'fibrodreamz' ),
			'text'  => __( 'Own a furniture or mattress store? Stock Fibrodreamz products with attractive margins.', 'fibrodreamz' ),
			'items' => array(
				__( 'Attractive dealer margins & schemes', 'fibrodreamz' ),
				__( 'Display units & marketing support', 'fibrodreamz' ),
				__( 'Fast restocking from Manjeri factory', 'fibrodreamz' ),
			),
		),
		'distributor' => array(
			'icon'  => 'truck',
			'title' => __( 'Become a Distributor', 'fibrodreamz' ),
			'text'  => __( 'Represent Fibrodreamz in your district and build a dealer network across your region.', 'fibrodreamz' ),
			'items' => array(
				__( 'Exclusive territory options', 'fibrodreamz' ),
				__( 'Volume-based pricing', 'fibrodreamz' ),
				__( 'Dedicated account manager', 'fibrodreamz' ),
			),
		),
		'bulk'        => array(
			'icon'  => 'building',
			'title' => __( 'Bulk Orders', 'fibrodreamz' ),
			'text'  => __( 'Hostels, hotels, hospitals, resorts, schools and offices – mattresses and furniture in any quantity.', 'fibrodreamz' ),
			'items' => array(
				__( 'Custom sizes, thickness & fabrics', 'fibrodreamz' ),
				__( 'Hospital & medical grade options', 'fibrodreamz' ),
				__( 'Factory-direct institutional pricing', 'fibrodreamz' ),
			),
		),
	);
	?>
	<section class="section">
		<div class="container">
			<?php if ( trim( get_the_content() ) ) : ?>
				<div class="entry-content entry-content--intro"><?php the_content(); ?></div>
			<?php endif; ?>
			<div class="paths">
				<?php foreach ( $fd_paths as $fd_key => $fd_path ) : ?>
					<article class="path" id="<?php echo esc_attr( $fd_key ); ?>">
						<span class="path__icon"><?php echo fd_icon( $fd_path['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
						<h2><?php echo esc_html( $fd_path['title'] ); ?></h2>
						<p><?php echo esc_html( $fd_path['text'] ); ?></p>
						<ul class="ticks">
							<?php foreach ( $fd_path['items'] as $fd_item ) : ?>
								<li><?php echo fd_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( $fd_item ); ?></span></li>
							<?php endforeach; ?>
						</ul>
						<a class="btn btn--outline" href="<?php echo esc_url( add_query_arg( 'type', $fd_key, get_permalink() ) ); ?>#enquiry" data-wholesale-type="<?php echo esc_attr( $fd_key ); ?>"><?php esc_html_e( 'Enquire now', 'fibrodreamz' ); ?></a>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="section section--alt">
		<div class="container">
			<?php fd_section_head( __( 'How It Works', 'fibrodreamz' ), __( '4 simple steps', 'fibrodreamz' ) ); ?>
			<ol class="steps">
				<li><span class="steps__num">1</span><h3><?php esc_html_e( 'Send your enquiry', 'fibrodreamz' ); ?></h3><p><?php esc_html_e( 'Fill in the form below with your requirement or business details.', 'fibrodreamz' ); ?></p></li>
				<li><span class="steps__num">2</span><h3><?php esc_html_e( 'We call you', 'fibrodreamz' ); ?></h3><p><?php esc_html_e( 'Our sales team contacts you within one working day to understand your needs.', 'fibrodreamz' ); ?></p></li>
				<li><span class="steps__num">3</span><h3><?php esc_html_e( 'Quote & samples', 'fibrodreamz' ); ?></h3><p><?php esc_html_e( 'Receive a tailored quotation. Visit our factory to see samples and quality.', 'fibrodreamz' ); ?></p></li>
				<li><span class="steps__num">4</span><h3><?php esc_html_e( 'Order & delivery', 'fibrodreamz' ); ?></h3><p><?php esc_html_e( 'Confirm your order – we manufacture and deliver on schedule.', 'fibrodreamz' ); ?></p></li>
			</ol>
		</div>
	</section>

	<section class="section" id="enquiry">
		<div class="container form-layout">
			<div class="form-layout__aside">
				<span class="eyebrow"><?php esc_html_e( 'Trade enquiry', 'fibrodreamz' ); ?></span>
				<h2 class="section-title"><?php esc_html_e( 'Let\'s grow together', 'fibrodreamz' ); ?></h2>
				<p><?php esc_html_e( 'Tell us about your business or requirement. Our wholesale team will get back to you with pricing and terms.', 'fibrodreamz' ); ?></p>
				<ul class="contact-list">
					<?php if ( fd_opt( 'phone' ) ) : ?>
						<li><?php echo fd_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><a href="<?php echo esc_url( fd_tel( fd_opt( 'phone' ) ) ); ?>"><?php echo esc_html( fd_opt( 'phone' ) ); ?></a></li>
					<?php endif; ?>
					<?php if ( fd_opt( 'email' ) ) : ?>
						<li><?php echo fd_icon( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><a href="<?php echo esc_url( 'mailto:' . fd_opt( 'email' ) ); ?>"><?php echo esc_html( fd_opt( 'email' ) ); ?></a></li>
					<?php endif; ?>
					<?php if ( fd_whatsapp_url() ) : ?>
						<li><?php echo fd_icon( 'whatsapp' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><a href="<?php echo esc_url( fd_whatsapp_url( __( 'Hi, I have a wholesale / bulk order enquiry.', 'fibrodreamz' ) ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Chat on WhatsApp', 'fibrodreamz' ); ?></a></li>
					<?php endif; ?>
				</ul>
			</div>

			<div class="form-card">
				<?php fd_form_notice( $fd_state, __( 'Thank you! Your enquiry has been sent. Our wholesale team will contact you shortly.', 'fibrodreamz' ) ); ?>
				<?php fd_form_open( 'wholesale' ); ?>
				<div class="form-grid">
					<?php
					$fd_opts = array( 'form' => 'ws' );
					fd_input( 'enquiry_type', __( 'I want to', 'fibrodreamz' ), $fd_state, $fd_opts + array( 'type' => 'select', 'options' => fd_wholesale_types(), 'value' => $fd_type, 'half' => true ) );
					fd_input( 'name', __( 'Name', 'fibrodreamz' ), $fd_state, $fd_opts + array( 'required' => true, 'half' => true ) );
					fd_input( 'email', __( 'Email', 'fibrodreamz' ), $fd_state, $fd_opts + array( 'type' => 'email', 'required' => true, 'half' => true ) );
					fd_input( 'phone', __( 'Phone', 'fibrodreamz' ), $fd_state, $fd_opts + array( 'type' => 'tel', 'required' => true, 'half' => true ) );
					fd_input( 'business', __( 'Business / Institution name', 'fibrodreamz' ), $fd_state, $fd_opts + array( 'half' => true ) );
					fd_input( 'city', __( 'City / District', 'fibrodreamz' ), $fd_state, $fd_opts + array( 'half' => true ) );
					fd_input( 'product', __( 'Products', 'fibrodreamz' ), $fd_state, $fd_opts + array( 'type' => 'select', 'options' => fd_product_options(), 'required' => true, 'half' => true ) );
					fd_input( 'quantity', __( 'Approx. quantity', 'fibrodreamz' ), $fd_state, $fd_opts + array( 'half' => true, 'placeholder' => __( 'e.g. 50 mattresses', 'fibrodreamz' ) ) );
					fd_input( 'message', __( 'Message', 'fibrodreamz' ), $fd_state, $fd_opts + array( 'type' => 'textarea', 'required' => true ) );
					fd_captcha_field();
					?>
				</div>
				<button type="submit" class="btn btn--primary btn--lg"><?php echo fd_icon( 'send' ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <?php esc_html_e( 'Send enquiry', 'fibrodreamz' ); ?></button>
				</form>
			</div>
		</div>
	</section>
	<?php
endwhile;

get_footer();

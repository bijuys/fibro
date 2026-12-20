<?php
/**
 * Google Analytics, WhatsApp button, support chat window and structured data.
 *
 * @package Fibrodreamz
 */

defined( 'ABSPATH' ) || exit;

// Google Analytics 4.
add_action(
	'wp_head',
	function () {
		$id = trim( (string) fd_opt( 'ga4_id' ) );
		if ( ! $id || ! preg_match( '/^(G|UA|GT|AW)-[A-Z0-9\-]+$/i', $id ) ) {
			return;
		}
		if ( is_user_logged_in() && current_user_can( 'edit_posts' ) ) {
			return; // Don't track staff.
		}
		?>
<script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo esc_attr( $id ); ?>"></script>
<script>
window.dataLayer = window.dataLayer || [];
function gtag(){dataLayer.push(arguments);}
gtag('js', new Date());
gtag('config', '<?php echo esc_js( $id ); ?>');
</script>
		<?php
	},
	1
);

// Organization / LocalBusiness schema.
add_action(
	'wp_head',
	function () {
		if ( ! is_front_page() ) {
			return;
		}
		$logo_id = get_theme_mod( 'custom_logo' );
		$data    = array(
			'@context'     => 'https://schema.org',
			'@type'        => 'FurnitureStore',
			'name'         => get_bloginfo( 'name' ),
			'url'          => home_url( '/' ),
			'telephone'    => fd_opt( 'phone' ),
			'email'        => fd_opt( 'email' ),
			'foundingDate' => fd_opt( 'about_established' ),
			'address'      => array(
				'@type'           => 'PostalAddress',
				'addressLocality' => 'Manjeri',
				'addressRegion'   => 'Kerala',
				'addressCountry'  => 'IN',
			),
			'sameAs'       => array_values( wp_list_pluck( fd_socials(), 'url' ) ),
		);
		if ( $logo_id ) {
			$data['logo'] = wp_get_attachment_image_url( $logo_id, 'full' );
		}
		echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
	}
);

// Product schema.
add_action(
	'wp_head',
	function () {
		if ( ! is_singular( 'fd_product' ) ) {
			return;
		}
		$id   = get_queried_object_id();
		$p    = fd_prices( $id );
		$data = array(
			'@context'    => 'https://schema.org',
			'@type'       => 'Product',
			'name'        => get_the_title( $id ),
			'sku'         => get_post_meta( $id, '_fd_sku', true ),
			'description' => wp_strip_all_tags( get_the_excerpt( $id ) ),
			'brand'       => array(
				'@type' => 'Brand',
				'name'  => get_bloginfo( 'name' ),
			),
			'image'       => get_the_post_thumbnail_url( $id, 'full' ),
		);
		if ( $p['price'] ) {
			$data['offers'] = array(
				'@type'         => 'Offer',
				'priceCurrency' => 'INR',
				'price'         => $p['price'],
				'availability'  => 'https://schema.org/InStock',
				'url'           => get_permalink( $id ),
			);
		}
		echo '<script type="application/ld+json">' . wp_json_encode( array_filter( $data ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
	}
);

// Floating WhatsApp button + support chat window + third-party chat code.
add_action(
	'wp_footer',
	function () {
		$script = (string) fd_opt( 'chat_script' );
		if ( trim( $script ) ) {
			echo $script . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput -- admin-provided embed code (saved only by users with unfiltered_html).
		}
		$wa      = fd_whatsapp_url();
		$builtin = fd_opt( 'chat_enabled' ) && ! trim( $script );

		echo '<div class="fd-float">';
		if ( $wa && fd_opt( 'whatsapp_float' ) ) {
			echo '<a class="fd-float__btn fd-float__btn--wa" href="' . esc_url( $wa ) . '" target="_blank" rel="noopener" aria-label="' . esc_attr__( 'Chat on WhatsApp', 'fibrodreamz' ) . '" data-track="whatsapp_click">' . fd_icon( 'whatsapp' ) . '<span class="fd-float__label">' . esc_html__( 'WhatsApp', 'fibrodreamz' ) . '</span></a>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		if ( $builtin ) {
			echo '<button type="button" class="fd-float__btn fd-float__btn--chat" aria-controls="fd-chat" aria-expanded="false" data-chat-open>' . fd_icon( 'chat' ) . '<span class="fd-float__label">' . esc_html__( 'Chat with us', 'fibrodreamz' ) . '</span></button>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo '</div>';

		if ( ! $builtin ) {
			return;
		}
		$topics = array(
			__( 'Which mattress is right for me?', 'fibrodreamz' ),
			__( 'Price & offers', 'fibrodreamz' ),
			__( 'Custom size mattress', 'fibrodreamz' ),
			__( 'Bulk / institution order', 'fibrodreamz' ),
			__( 'Showroom location', 'fibrodreamz' ),
		);
		?>
<section id="fd-chat" class="fd-chat" hidden aria-label="<?php esc_attr_e( 'Customer support chat', 'fibrodreamz' ); ?>">
	<header class="fd-chat__head">
		<span class="fd-chat__avatar"><?php echo fd_icon( 'moon' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
		<div>
			<strong><?php echo esc_html( fd_opt( 'chat_title' ) ); ?></strong>
			<span class="fd-chat__status"><?php esc_html_e( 'Typically replies within minutes', 'fibrodreamz' ); ?></span>
		</div>
		<button type="button" class="fd-chat__close" data-chat-close aria-label="<?php esc_attr_e( 'Close chat', 'fibrodreamz' ); ?>"><?php echo fd_icon( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
	</header>
	<div class="fd-chat__body" data-chat-log aria-live="polite">
		<div class="fd-chat__msg fd-chat__msg--bot"><?php echo esc_html( fd_opt( 'chat_greeting' ) ); ?></div>
		<div class="fd-chat__chips">
			<?php foreach ( $topics as $t ) : ?>
				<button type="button" class="fd-chat__chip" data-chat-topic="<?php echo esc_attr( $t ); ?>"><?php echo esc_html( $t ); ?></button>
			<?php endforeach; ?>
		</div>
	</div>
	<form class="fd-chat__form" data-chat-form novalidate>
		<div class="fd-hp" aria-hidden="true"><input type="text" name="fd_website" tabindex="-1" autocomplete="off"></div>
		<input type="hidden" name="fd_ts" value="">
		<div class="fd-chat__fields">
			<input type="text" name="name" placeholder="<?php esc_attr_e( 'Your name', 'fibrodreamz' ); ?>" required autocomplete="name">
			<input type="tel" name="phone" placeholder="<?php esc_attr_e( 'Phone number', 'fibrodreamz' ); ?>" required autocomplete="tel">
		</div>
		<textarea name="message" rows="2" placeholder="<?php esc_attr_e( 'Type your message…', 'fibrodreamz' ); ?>" required></textarea>
		<div class="fd-chat__actions">
			<?php if ( $wa ) : ?>
				<button type="button" class="btn btn--wa btn--sm" data-chat-wa><?php echo fd_icon( 'whatsapp' ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <?php esc_html_e( 'Send on WhatsApp', 'fibrodreamz' ); ?></button>
			<?php endif; ?>
			<button type="submit" class="btn btn--primary btn--sm"><?php echo fd_icon( 'send' ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <?php esc_html_e( 'Request call back', 'fibrodreamz' ); ?></button>
		</div>
	</form>
	<footer class="fd-chat__foot">
		<a href="<?php echo esc_url( fd_tel( fd_opt( 'phone' ) ) ); ?>"><?php echo fd_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <?php echo esc_html( fd_opt( 'phone' ) ); ?></a>
		<span><?php echo esc_html( fd_opt( 'hours' ) ); ?></span>
	</footer>
</section>
		<?php
	},
	5 // Before footer scripts (priority 20) so main.js finds the markup.
);

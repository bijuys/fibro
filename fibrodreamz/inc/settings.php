<?php
/**
 * "Fibrodreamz" settings page.
 *
 * @package Fibrodreamz
 */

defined( 'ABSPATH' ) || exit;

/**
 * Settings tabs and fields.
 *
 * @return array
 */
function fd_settings_schema() {
	$offers = array();
	for ( $i = 1; $i <= 3; $i++ ) {
		/* translators: %d: offer number */
		$offers[ 'offer' . $i . '_badge' ] = array( 'label' => sprintf( __( 'Offer %d – badge', 'fibrodreamz' ), $i ), 'type' => 'text', 'half' => true );
		/* translators: %d: offer number */
		$offers[ 'offer' . $i . '_title' ] = array( 'label' => sprintf( __( 'Offer %d – title', 'fibrodreamz' ), $i ), 'type' => 'text', 'half' => true );
		/* translators: %d: offer number */
		$offers[ 'offer' . $i . '_text' ]  = array( 'label' => sprintf( __( 'Offer %d – text', 'fibrodreamz' ), $i ), 'type' => 'text' );
		/* translators: %d: offer number */
		$offers[ 'offer' . $i . '_link' ]  = array( 'label' => sprintf( __( 'Offer %d – link', 'fibrodreamz' ), $i ), 'type' => 'url', 'help' => __( 'Leave empty to link to all discounted products.', 'fibrodreamz' ) );
		/* translators: %d: offer number */
		$offers[ 'offer' . $i . '_image' ] = array( 'label' => sprintf( __( 'Offer %d – background image', 'fibrodreamz' ), $i ), 'type' => 'image' );
	}

	return array(
		'general'      => array(
			'label'  => __( 'General', 'fibrodreamz' ),
			'intro'  => __( 'Upload the company logo under Appearance → Customize → Site Identity. These details appear in the header, footer and contact areas.', 'fibrodreamz' ),
			'fields' => array(
				'tagline'       => array( 'label' => __( 'Tagline (under text logo)', 'fibrodreamz' ), 'type' => 'text' ),
				'phone'         => array( 'label' => __( 'Main phone', 'fibrodreamz' ), 'type' => 'text', 'half' => true ),
				'phone_alt'     => array( 'label' => __( 'Second phone', 'fibrodreamz' ), 'type' => 'text', 'half' => true ),
				'email'         => array( 'label' => __( 'Public email', 'fibrodreamz' ), 'type' => 'text', 'half' => true ),
				'whatsapp'      => array( 'label' => __( 'WhatsApp number', 'fibrodreamz' ), 'type' => 'text', 'half' => true, 'help' => __( 'With country code, digits only. e.g. 919876543210', 'fibrodreamz' ) ),
				'address_short' => array( 'label' => __( 'Short address', 'fibrodreamz' ), 'type' => 'text', 'half' => true ),
				'hours'         => array( 'label' => __( 'Working hours', 'fibrodreamz' ), 'type' => 'text', 'half' => true ),
				'footer_about'  => array( 'label' => __( 'Footer about text', 'fibrodreamz' ), 'type' => 'textarea' ),
				'copyright'     => array( 'label' => __( 'Copyright line', 'fibrodreamz' ), 'type' => 'text', 'help' => __( '{year} is replaced with the current year.', 'fibrodreamz' ) ),
				'products_banner' => array( 'label' => __( 'Products page banner', 'fibrodreamz' ), 'type' => 'image', 'help' => __( 'Background image for the top of the Products page and product search results. Category pages use their own banner (Products → Categories).', 'fibrodreamz' ) ),
			),
		),
		'social'       => array(
			'label'  => __( 'Social Media', 'fibrodreamz' ),
			'intro'  => __( 'Full profile URLs. Empty ones are hidden.', 'fibrodreamz' ),
			'fields' => array(
				'facebook'  => array( 'label' => 'Facebook', 'type' => 'url' ),
				'instagram' => array( 'label' => 'Instagram', 'type' => 'url' ),
				'youtube'   => array( 'label' => 'YouTube', 'type' => 'url' ),
				'linkedin'  => array( 'label' => 'LinkedIn', 'type' => 'url' ),
			),
		),
		'home'         => array(
			'label'  => __( 'Home Page', 'fibrodreamz' ),
			'intro'  => __( 'Hero slides are managed under "Hero Slides". Featured products are ticked on each product. Category tiles use the images set on each product category.', 'fibrodreamz' ),
			'fields' => array_merge(
				array(
					'trust_items'    => array( 'label' => __( 'Trust strip under slider', 'fibrodreamz' ), 'type' => 'textarea', 'help' => __( 'One per line: Title | Small text', 'fibrodreamz' ) ),
					'offers_title'   => array( 'label' => __( 'Offers section title', 'fibrodreamz' ), 'type' => 'text' ),
				),
				$offers,
				array(
					'featured_title' => array( 'label' => __( 'Featured products title', 'fibrodreamz' ), 'type' => 'text' ),
					'why_title'      => array( 'label' => __( '"Why choose" title', 'fibrodreamz' ), 'type' => 'text' ),
					'why_intro'      => array( 'label' => __( '"Why choose" intro', 'fibrodreamz' ), 'type' => 'textarea', 'rows' => 2 ),
					'why_items'      => array( 'label' => __( '"Why choose" points', 'fibrodreamz' ), 'type' => 'textarea', 'rows' => 7, 'help' => __( 'One per line: Title | Description', 'fibrodreamz' ) ),
				)
			),
		),
		'about'        => array(
			'label'  => __( 'About Us', 'fibrodreamz' ),
			'intro'  => __( 'Used by the "About Us" page template. The page editor content is shown as the introduction.', 'fibrodreamz' ),
			'fields' => array(
				'about_established' => array( 'label' => __( 'Established (year)', 'fibrodreamz' ), 'type' => 'text', 'half' => true ),
				'about_location'    => array( 'label' => __( 'Location', 'fibrodreamz' ), 'type' => 'text', 'half' => true ),
				'about_vision'      => array( 'label' => __( 'Vision', 'fibrodreamz' ), 'type' => 'textarea', 'rows' => 2 ),
				'about_mission'     => array( 'label' => __( 'Mission', 'fibrodreamz' ), 'type' => 'textarea', 'rows' => 2 ),
				'about_values'      => array( 'label' => __( 'Core values', 'fibrodreamz' ), 'type' => 'text', 'help' => __( 'Comma separated.', 'fibrodreamz' ) ),
				'about_manufacture' => array( 'label' => __( 'What we manufacture', 'fibrodreamz' ), 'type' => 'textarea', 'rows' => 5, 'help' => __( 'One per line: Title | Description', 'fibrodreamz' ) ),
				'about_segments'    => array( 'label' => __( 'Made for', 'fibrodreamz' ), 'type' => 'text', 'help' => __( 'Comma separated, e.g. Home, Institution, Medical', 'fibrodreamz' ) ),
				'about_related'     => array( 'label' => __( 'Related products', 'fibrodreamz' ), 'type' => 'text', 'help' => __( 'Comma separated.', 'fibrodreamz' ) ),
				'about_other'       => array( 'label' => __( 'Other products', 'fibrodreamz' ), 'type' => 'text', 'help' => __( 'Comma separated.', 'fibrodreamz' ) ),
				'about_image'       => array( 'label' => __( 'About image', 'fibrodreamz' ), 'type' => 'image' ),
			),
		),
		'forms'        => array(
			'label'  => __( 'Forms & Email', 'fibrodreamz' ),
			'intro'  => __( 'Where form submissions are emailed. Every submission is also saved under "Enquiries". Leave "To" empty to use the site admin email. Separate multiple CC addresses with commas. For reliable delivery install an SMTP plugin (e.g. WP Mail SMTP).', 'fibrodreamz' ),
			'fields' => array(
				'contact_to'       => array( 'label' => __( 'Contact form – send to', 'fibrodreamz' ), 'type' => 'text', 'half' => true ),
				'contact_cc'       => array( 'label' => __( 'Contact form – CC', 'fibrodreamz' ), 'type' => 'text', 'half' => true ),
				'wholesale_to'     => array( 'label' => __( 'Wholesale form – send to', 'fibrodreamz' ), 'type' => 'text', 'half' => true ),
				'wholesale_cc'     => array( 'label' => __( 'Wholesale form – CC', 'fibrodreamz' ), 'type' => 'text', 'half' => true ),
				'testimonial_to'   => array( 'label' => __( 'New testimonial notifications – send to', 'fibrodreamz' ), 'type' => 'text', 'half' => true ),
				'chat_to'          => array( 'label' => __( 'Chat messages – send to', 'fibrodreamz' ), 'type' => 'text', 'half' => true ),
				'auto_reply'       => array( 'label' => __( 'Send an automatic "thank you" email to the customer', 'fibrodreamz' ), 'type' => 'checkbox' ),
				'captcha_mode'     => array(
					'label'   => __( 'Captcha', 'fibrodreamz' ),
					'type'    => 'select',
					'options' => array(
						'math'      => __( 'Built-in math captcha (no setup needed)', 'fibrodreamz' ),
						'recaptcha' => __( 'Google reCAPTCHA v2 checkbox', 'fibrodreamz' ),
					),
				),
				'recaptcha_site'   => array( 'label' => __( 'reCAPTCHA site key', 'fibrodreamz' ), 'type' => 'text', 'half' => true ),
				'recaptcha_secret' => array( 'label' => __( 'reCAPTCHA secret key', 'fibrodreamz' ), 'type' => 'text', 'half' => true, 'help' => __( 'Create keys (v2 "I\'m not a robot") at google.com/recaptcha/admin. Falls back to the math captcha if keys are missing.', 'fibrodreamz' ) ),
			),
		),
		'integrations' => array(
			'label'  => __( 'Chat, WhatsApp & Analytics', 'fibrodreamz' ),
			'fields' => array(
				'ga4_id'           => array( 'label' => __( 'Google Analytics 4 Measurement ID', 'fibrodreamz' ), 'type' => 'text', 'placeholder' => 'G-XXXXXXXXXX' ),
				'whatsapp_float'   => array( 'label' => __( 'Show floating WhatsApp button', 'fibrodreamz' ), 'type' => 'checkbox' ),
				'whatsapp_message' => array( 'label' => __( 'Default WhatsApp message', 'fibrodreamz' ), 'type' => 'text' ),
				'chat_enabled'     => array( 'label' => __( 'Show the built-in support chat window', 'fibrodreamz' ), 'type' => 'checkbox' ),
				'chat_title'       => array( 'label' => __( 'Chat window title', 'fibrodreamz' ), 'type' => 'text' ),
				'chat_greeting'    => array( 'label' => __( 'Chat greeting', 'fibrodreamz' ), 'type' => 'textarea', 'rows' => 2 ),
				'chat_script'      => array( 'label' => __( 'Live chat embed code (optional)', 'fibrodreamz' ), 'type' => 'code', 'help' => __( 'Paste a live-chat service snippet (e.g. Tawk.to, Crisp, Zoho SalesIQ) to use it instead of the built-in chat window. Only administrators can save scripts.', 'fibrodreamz' ) ),
			),
		),
	);
}

add_action(
	'admin_menu',
	function () {
		add_menu_page( __( 'Fibrodreamz', 'fibrodreamz' ), __( 'Fibrodreamz', 'fibrodreamz' ), 'manage_options', 'fibrodreamz', 'fd_render_settings_page', 'dashicons-heart', 2 );
		add_submenu_page( 'fibrodreamz', __( 'Fibrodreamz Settings', 'fibrodreamz' ), __( 'Settings', 'fibrodreamz' ), 'manage_options', 'fibrodreamz', 'fd_render_settings_page' );
	}
);

add_action(
	'admin_init',
	function () {
		register_setting(
			'fd_options_group',
			'fd_options',
			array(
				'type'              => 'array',
				'sanitize_callback' => 'fd_sanitize_options',
				'default'           => array(),
			)
		);
	}
);

/**
 * Sanitize settings (only the submitted tab is changed).
 *
 * @param array $input Input.
 * @return array
 */
function fd_sanitize_options( $input ) {
	$current = get_option( 'fd_options', array() );
	$current = is_array( $current ) ? $current : array();
	if ( ! is_array( $input ) ) {
		return $current;
	}
	$schema = fd_settings_schema();
	$tab    = isset( $input['_tab'] ) ? sanitize_key( $input['_tab'] ) : '';
	if ( ! isset( $schema[ $tab ] ) ) {
		// Programmatic update (e.g. demo importer) – value is already trusted.
		return $input;
	}
	foreach ( $schema[ $tab ]['fields'] as $key => $f ) {
		$raw = isset( $input[ $key ] ) ? $input[ $key ] : '';
		switch ( $f['type'] ) {
			case 'code':
				$raw = (string) $raw;
				$current[ $key ] = current_user_can( 'unfiltered_html' ) ? $raw : wp_kses_post( $raw );
				break;
			case 'checkbox':
				$current[ $key ] = $raw ? 1 : 0;
				break;
			case 'image':
				$current[ $key ] = absint( $raw );
				break;
			case 'url':
				$current[ $key ] = esc_url_raw( trim( (string) $raw ) );
				break;
			case 'textarea':
				$current[ $key ] = sanitize_textarea_field( (string) $raw );
				break;
			case 'select':
				$current[ $key ] = array_key_exists( (string) $raw, $f['options'] ) ? (string) $raw : (string) array_key_first( $f['options'] );
				break;
			default:
				$current[ $key ] = sanitize_text_field( (string) $raw );
		}
	}
	return $current;
}

/**
 * Render the settings page.
 */
function fd_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$schema = fd_settings_schema();
	$tab    = isset( $_GET['tab'] ) ? sanitize_key( $_GET['tab'] ) : 'general'; // phpcs:ignore WordPress.Security.NonceVerification
	if ( ! isset( $schema[ $tab ] ) ) {
		$tab = 'general';
	}
	echo '<div class="wrap fd-settings"><h1>' . esc_html__( 'Fibrodreamz Settings', 'fibrodreamz' ) . '</h1>';
	settings_errors();
	echo '<nav class="nav-tab-wrapper">';
	foreach ( $schema as $key => $section ) {
		printf(
			'<a href="%1$s" class="nav-tab%2$s">%3$s</a>',
			esc_url( admin_url( 'admin.php?page=fibrodreamz&tab=' . $key ) ),
			$key === $tab ? ' nav-tab-active' : '',
			esc_html( $section['label'] )
		);
	}
	printf( '<a href="%1$s" class="nav-tab">%2$s</a>', esc_url( admin_url( 'admin.php?page=fibrodreamz-setup' ) ), esc_html__( 'Setup & Demo Content', 'fibrodreamz' ) );
	echo '</nav>';

	$section = $schema[ $tab ];
	echo '<form method="post" action="options.php" class="fd-settings__form">';
	settings_fields( 'fd_options_group' );
	echo '<input type="hidden" name="fd_options[_tab]" value="' . esc_attr( $tab ) . '">';
	if ( ! empty( $section['intro'] ) ) {
		echo '<p class="fd-settings__intro">' . esc_html( $section['intro'] ) . '</p>';
	}
	echo '<div class="fd-fields">';
	foreach ( $section['fields'] as $key => $f ) {
		$value = fd_opt( $key );
		if ( 'code' === $f['type'] ) {
			echo '<div class="fd-field fd-field--code"><label for="fd_' . esc_attr( $key ) . '">' . esc_html( $f['label'] ) . '</label>';
			echo '<textarea id="fd_' . esc_attr( $key ) . '" name="fd_options[' . esc_attr( $key ) . ']" rows="6" class="widefat code">' . esc_textarea( (string) $value ) . '</textarea>';
			echo '<p class="description">' . esc_html( $f['help'] ) . '</p></div>';
			continue;
		}
		fd_render_field( 'fd_options[' . $key . ']', 'fd_' . $key, $f, $value );
	}
	echo '</div>';
	submit_button();
	echo '</form></div>';
}

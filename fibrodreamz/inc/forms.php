<?php
/**
 * Front-end forms: contact, wholesale, testimonial, chat.
 * Includes captcha (built-in math or Google reCAPTCHA v2), honeypot and rate limiting.
 *
 * @package Fibrodreamz
 */

defined( 'ABSPATH' ) || exit;

/* -------------------------------------------------------------------------
 * Captcha.
 * ---------------------------------------------------------------------- */

/**
 * Whether Google reCAPTCHA is configured and active.
 *
 * @return bool
 */
function fd_use_recaptcha() {
	return 'recaptcha' === fd_opt( 'captcha_mode' ) && fd_opt( 'recaptcha_site' ) && fd_opt( 'recaptcha_secret' );
}

/**
 * Create a new math challenge.
 *
 * @return array{question:string,token:string}
 */
function fd_captcha_new() {
	$a = wp_rand( 2, 9 );
	$b = wp_rand( 1, 9 );
	if ( wp_rand( 0, 1 ) && $a > $b ) {
		$q   = $a . ' − ' . $b;
		$ans = $a - $b;
	} else {
		$q   = $a . ' + ' . $b;
		$ans = $a + $b;
	}
	$exp   = time() + 6 * HOUR_IN_SECONDS;
	$rand  = wp_generate_password( 10, false );
	$token = $exp . '.' . $rand . '.' . hash_hmac( 'sha256', $ans . '|' . $exp . '|' . $rand, wp_salt( 'nonce' ) );
	return array(
		'question' => $q,
		'token'    => $token,
	);
}

/**
 * Verify a math answer.
 *
 * @param string $token Token.
 * @param string $answer Answer.
 * @return bool
 */
function fd_captcha_check_math( $token, $answer ) {
	$parts = explode( '.', (string) $token );
	if ( 3 !== count( $parts ) || (int) $parts[0] < time() ) {
		return false;
	}
	$answer = trim( (string) $answer );
	if ( ! preg_match( '/^-?\d+$/', $answer ) ) {
		return false;
	}
	$expected = hash_hmac( 'sha256', (int) $answer . '|' . $parts[0] . '|' . $parts[1], wp_salt( 'nonce' ) );
	if ( ! hash_equals( $expected, $parts[2] ) ) {
		return false;
	}
	// Single use.
	$key = 'fd_cap_' . md5( $token );
	if ( get_transient( $key ) ) {
		return false;
	}
	set_transient( $key, 1, 7 * HOUR_IN_SECONDS );
	return true;
}

/**
 * Verify the captcha for the current request.
 *
 * @return bool
 */
function fd_captcha_verify() {
	// phpcs:disable WordPress.Security.NonceVerification.Missing
	if ( fd_use_recaptcha() ) {
		$resp = isset( $_POST['g-recaptcha-response'] ) ? sanitize_text_field( wp_unslash( $_POST['g-recaptcha-response'] ) ) : '';
		if ( ! $resp ) {
			return false;
		}
		$r = wp_remote_post(
			'https://www.google.com/recaptcha/api/siteverify',
			array(
				'timeout' => 10,
				'body'    => array(
					'secret'   => fd_opt( 'recaptcha_secret' ),
					'response' => $resp,
					'remoteip' => fd_client_ip(),
				),
			)
		);
		if ( is_wp_error( $r ) ) {
			return false;
		}
		$body = json_decode( wp_remote_retrieve_body( $r ), true );
		return ! empty( $body['success'] );
	}
	$token  = isset( $_POST['fd_cap_token'] ) ? sanitize_text_field( wp_unslash( $_POST['fd_cap_token'] ) ) : '';
	$answer = isset( $_POST['fd_cap_answer'] ) ? sanitize_text_field( wp_unslash( $_POST['fd_cap_answer'] ) ) : '';
	// phpcs:enable
	return fd_captcha_check_math( $token, $answer );
}

/**
 * Print the captcha field.
 */
function fd_captcha_field() {
	if ( fd_use_recaptcha() ) {
		echo '<div class="form-row form-row--captcha"><div class="g-recaptcha" data-sitekey="' . esc_attr( fd_opt( 'recaptcha_site' ) ) . '"></div></div>';
		return;
	}
	$c  = fd_captcha_new();
	$id = 'fd-cap-' . wp_rand( 1000, 9999 );
	echo '<div class="form-row form-row--captcha fd-captcha" data-captcha>';
	echo '<label for="' . esc_attr( $id ) . '">' . esc_html__( 'Security check', 'fibrodreamz' ) . ' <span class="req">*</span></label>';
	echo '<div class="fd-captcha__row">';
	echo '<span class="fd-captcha__q" aria-live="polite"><span data-captcha-q>' . esc_html( $c['question'] ) . '</span> =</span>';
	echo '<input type="text" inputmode="numeric" id="' . esc_attr( $id ) . '" name="fd_cap_answer" required autocomplete="off" class="fd-captcha__a" placeholder="?">';
	echo '<input type="hidden" name="fd_cap_token" value="' . esc_attr( $c['token'] ) . '" data-captcha-token>';
	echo '<button type="button" class="fd-captcha__refresh" data-captcha-refresh aria-label="' . esc_attr__( 'New question', 'fibrodreamz' ) . '">' . fd_icon( 'refresh' ) . '</button>'; // phpcs:ignore WordPress.Security.EscapeOutput
	echo '</div></div>';
}

/**
 * AJAX: fresh captcha (keeps forms working on cached pages).
 */
function fd_ajax_captcha() {
	nocache_headers();
	wp_send_json_success( fd_captcha_new() );
}
add_action( 'wp_ajax_fd_captcha', 'fd_ajax_captcha' );
add_action( 'wp_ajax_nopriv_fd_captcha', 'fd_ajax_captcha' );

/**
 * Honeypot field (bots fill it, humans never see it).
 */
function fd_honeypot_field() {
	echo '<div class="fd-hp" aria-hidden="true"><label>' . esc_html__( 'Leave this empty', 'fibrodreamz' ) . '<input type="text" name="fd_website" tabindex="-1" autocomplete="off"></label></div>';
	echo '<input type="hidden" name="fd_ts" value="' . esc_attr( (string) time() ) . '">';
}

/**
 * Client IP (best effort).
 *
 * @return string
 */
function fd_client_ip() {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	return filter_var( $ip, FILTER_VALIDATE_IP ) ? $ip : '0.0.0.0';
}

/**
 * Simple per-IP rate limit.
 *
 * @param string $bucket Name.
 * @param int    $max Max hits.
 * @param int    $window Seconds.
 * @return bool True if allowed.
 */
function fd_rate_ok( $bucket, $max = 5, $window = 600 ) {
	$key  = 'fd_rl_' . $bucket . '_' . md5( fd_client_ip() );
	$hits = (int) get_transient( $key );
	if ( $hits >= $max ) {
		return false;
	}
	set_transient( $key, $hits + 1, $window );
	return true;
}

/**
 * Spam checks shared by all forms.
 *
 * @return string Empty if fine, error message otherwise.
 */
function fd_spam_check() {
	// phpcs:disable WordPress.Security.NonceVerification.Missing
	if ( ! empty( $_POST['fd_website'] ) ) {
		return __( 'Your message could not be sent.', 'fibrodreamz' );
	}
	$ts = isset( $_POST['fd_ts'] ) ? (int) $_POST['fd_ts'] : 0;
	// phpcs:enable
	if ( $ts && time() - $ts < 3 ) {
		return __( 'That was a little too fast – please try again.', 'fibrodreamz' );
	}
	return '';
}

/* -------------------------------------------------------------------------
 * Form definitions.
 * ---------------------------------------------------------------------- */

/**
 * Fields per form. Each: label, type, required.
 *
 * @param string $form Form key.
 * @return array
 */
function fd_form_fields( $form ) {
	switch ( $form ) {
		case 'contact':
			return array(
				'name'     => array( 'label' => __( 'Name', 'fibrodreamz' ), 'type' => 'text', 'required' => true ),
				'email'    => array( 'label' => __( 'Email', 'fibrodreamz' ), 'type' => 'email', 'required' => true ),
				'phone'    => array( 'label' => __( 'Phone', 'fibrodreamz' ), 'type' => 'tel', 'required' => true ),
				'location' => array( 'label' => __( 'Nearest showroom', 'fibrodreamz' ), 'type' => 'text' ),
				'subject'  => array( 'label' => __( 'Subject', 'fibrodreamz' ), 'type' => 'text' ),
				'message'  => array( 'label' => __( 'Message', 'fibrodreamz' ), 'type' => 'textarea', 'required' => true ),
			);
		case 'wholesale':
			return array(
				'name'          => array( 'label' => __( 'Name', 'fibrodreamz' ), 'type' => 'text', 'required' => true ),
				'email'         => array( 'label' => __( 'Email', 'fibrodreamz' ), 'type' => 'email', 'required' => true ),
				'phone'         => array( 'label' => __( 'Phone', 'fibrodreamz' ), 'type' => 'tel', 'required' => true ),
				'enquiry_type'  => array( 'label' => __( 'I want to', 'fibrodreamz' ), 'type' => 'text' ),
				'business'      => array( 'label' => __( 'Business / Institution name', 'fibrodreamz' ), 'type' => 'text' ),
				'city'          => array( 'label' => __( 'City / District', 'fibrodreamz' ), 'type' => 'text' ),
				'product'       => array( 'label' => __( 'Products', 'fibrodreamz' ), 'type' => 'text', 'required' => true ),
				'quantity'      => array( 'label' => __( 'Approx. quantity', 'fibrodreamz' ), 'type' => 'text' ),
				'message'       => array( 'label' => __( 'Message', 'fibrodreamz' ), 'type' => 'textarea', 'required' => true ),
			);
		case 'testimonial':
			return array(
				'name'        => array( 'label' => __( 'Name', 'fibrodreamz' ), 'type' => 'text', 'required' => true ),
				'place'       => array( 'label' => __( 'Place', 'fibrodreamz' ), 'type' => 'text', 'required' => true ),
				'job'         => array( 'label' => __( 'Job / Designation', 'fibrodreamz' ), 'type' => 'text' ),
				'email'       => array( 'label' => __( 'Email (not published)', 'fibrodreamz' ), 'type' => 'email' ),
				'rating'      => array( 'label' => __( 'Rating', 'fibrodreamz' ), 'type' => 'text' ),
				'testimonial' => array( 'label' => __( 'Your testimonial', 'fibrodreamz' ), 'type' => 'textarea', 'required' => true ),
			);
	}
	return array();
}

/**
 * Wholesale enquiry types.
 *
 * @return array
 */
function fd_wholesale_types() {
	return array(
		'dealer'      => __( 'Become a Dealer', 'fibrodreamz' ),
		'distributor' => __( 'Become a Distributor', 'fibrodreamz' ),
		'bulk'        => __( 'Place a Bulk Order', 'fibrodreamz' ),
		'other'       => __( 'Other / General', 'fibrodreamz' ),
	);
}

/* -------------------------------------------------------------------------
 * Submission handling.
 * ---------------------------------------------------------------------- */

/**
 * Redirect back to the form with a status.
 *
 * @param string $form Form key.
 * @param string $status ok|error.
 * @param string $error Error message.
 * @param array  $old Old input.
 */
function fd_form_redirect( $form, $status, $error = '', $old = array() ) {
	$back = wp_get_referer();
	$back = $back ? $back : home_url( '/' );
	$back = remove_query_arg( array( 'fd_form', 'fd_status', 'fd_k' ), $back );
	$back = strtok( $back, '#' );
	$args = array(
		'fd_form'   => $form,
		'fd_status' => $status,
	);
	if ( 'error' === $status ) {
		$k = wp_generate_password( 12, false );
		set_transient(
			'fd_old_' . $k,
			array(
				'error' => $error,
				'old'   => $old,
			),
			10 * MINUTE_IN_SECONDS
		);
		$args['fd_k'] = $k;
	}
	$anchor = array(
		'contact'     => '#contact-form',
		'wholesale'   => '#enquiry',
		'testimonial' => '#write',
	);
	wp_safe_redirect( add_query_arg( $args, $back ) . ( isset( $anchor[ $form ] ) ? $anchor[ $form ] : '' ) );
	exit;
}

/**
 * Previous (failed) input & error for re-displaying the form.
 *
 * @param string $form Form key.
 * @return array{status:string,error:string,old:array}
 */
function fd_form_state( $form ) {
	// phpcs:disable WordPress.Security.NonceVerification.Recommended
	$state = array(
		'status' => '',
		'error'  => '',
		'old'    => array(),
	);
	if ( ! isset( $_GET['fd_form'] ) || $form !== $_GET['fd_form'] ) {
		return $state;
	}
	$state['status'] = isset( $_GET['fd_status'] ) && 'ok' === $_GET['fd_status'] ? 'ok' : 'error';
	if ( 'error' === $state['status'] && isset( $_GET['fd_k'] ) ) {
		$data = get_transient( 'fd_old_' . sanitize_key( wp_unslash( $_GET['fd_k'] ) ) );
		if ( is_array( $data ) ) {
			$state['error'] = $data['error'];
			$state['old']   = $data['old'];
		}
	}
	// phpcs:enable
	if ( 'error' === $state['status'] && ! $state['error'] ) {
		$state['error'] = __( 'Please check the form and try again.', 'fibrodreamz' );
	}
	return $state;
}

/**
 * Print the success / error notice for a form.
 *
 * @param array  $state From fd_form_state().
 * @param string $success Success message.
 */
function fd_form_notice( $state, $success ) {
	if ( 'ok' === $state['status'] ) {
		echo '<div class="notice notice--success" role="status">' . fd_icon( 'check' ) . '<span>' . esc_html( $success ) . '</span></div>'; // phpcs:ignore WordPress.Security.EscapeOutput
	} elseif ( 'error' === $state['status'] ) {
		echo '<div class="notice notice--error" role="alert"><span>' . esc_html( $state['error'] ) . '</span></div>';
	}
}

/**
 * Parse an email list setting.
 *
 * @param string $list Comma separated emails.
 * @return string[]
 */
function fd_email_list( $list ) {
	return array_values( array_filter( array_map( 'trim', explode( ',', (string) $list ) ), 'is_email' ) );
}

/**
 * Send a notification email and log the enquiry.
 *
 * @param string $form Form key.
 * @param array  $data Label => value.
 * @param string $reply_to Visitor email.
 * @param string $reply_name Visitor name.
 * @return bool Mail sent.
 */
function fd_notify( $form, $data, $reply_to = '', $reply_name = '' ) {
	$to_key = array(
		'contact'     => array( 'contact_to', 'contact_cc' ),
		'wholesale'   => array( 'wholesale_to', 'wholesale_cc' ),
		'testimonial' => array( 'testimonial_to', '' ),
		'chat'        => array( 'chat_to', '' ),
	);
	$keys = isset( $to_key[ $form ] ) ? $to_key[ $form ] : array( 'contact_to', 'contact_cc' );
	$to   = fd_email_list( fd_opt( $keys[0] ) );
	if ( ! $to && 'chat' === $form ) {
		$to = fd_email_list( fd_opt( 'contact_to' ) );
	}
	if ( ! $to ) {
		$to = array( get_option( 'admin_email' ) );
	}
	$cc = $keys[1] ? fd_email_list( fd_opt( $keys[1] ) ) : array();

	$titles  = array(
		'contact'     => __( 'New contact enquiry', 'fibrodreamz' ),
		'wholesale'   => __( 'New wholesale / dealer enquiry', 'fibrodreamz' ),
		'testimonial' => __( 'New testimonial awaiting approval', 'fibrodreamz' ),
		'chat'        => __( 'New chat message', 'fibrodreamz' ),
	);
	$title   = isset( $titles[ $form ] ) ? $titles[ $form ] : __( 'New enquiry', 'fibrodreamz' );
	$subject = '[' . wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) . '] ' . $title . ( $reply_name ? ' – ' . $reply_name : '' );

	$rows = '';
	foreach ( $data as $label => $val ) {
		$rows .= '<tr><th align="left" style="padding:8px 12px;background:#fdf0f5;border-bottom:1px solid #f6d5e2;width:170px;vertical-align:top">' . esc_html( $label ) . '</th><td style="padding:8px 12px;border-bottom:1px solid #f6d5e2">' . nl2br( esc_html( (string) $val ) ) . '</td></tr>';
	}
	$body = '<div style="font-family:Arial,sans-serif;max-width:640px;margin:auto;border:1px solid #f6d5e2;border-radius:8px;overflow:hidden">'
		. '<div style="background:#e8457c;color:#fff;padding:16px 20px;font-size:18px;font-weight:bold">' . esc_html( $title ) . '</div>'
		. '<table cellspacing="0" cellpadding="0" style="width:100%;border-collapse:collapse;font-size:14px">' . $rows . '</table>'
		. '<p style="padding:12px 20px;color:#777;font-size:12px">' . esc_html__( 'Sent from', 'fibrodreamz' ) . ' ' . esc_html( home_url( '/' ) ) . ' · ' . esc_html( wp_date( 'd M Y, h:i A' ) ) . '</p></div>';

	$headers = array( 'Content-Type: text/html; charset=UTF-8' );
	foreach ( $cc as $c ) {
		$headers[] = 'Cc: ' . $c;
	}
	if ( $reply_to && is_email( $reply_to ) ) {
		$headers[] = 'Reply-To: ' . ( $reply_name ? str_replace( array( "\r", "\n", '"' ), '', $reply_name ) . ' <' . $reply_to . '>' : $reply_to );
	}
	$sent = wp_mail( $to, $subject, $body, $headers );

	// Log as an enquiry (testimonials are stored as testimonials instead).
	if ( 'testimonial' !== $form ) {
		$post_id = wp_insert_post(
			array(
				'post_type'   => 'fd_enquiry',
				'post_status' => 'private',
				'post_title'  => $reply_name ? $reply_name : __( 'Visitor', 'fibrodreamz' ),
			)
		);
		if ( $post_id && ! is_wp_error( $post_id ) ) {
			update_post_meta( $post_id, '_fd_form', $form );
			update_post_meta( $post_id, '_fd_data', $data );
			update_post_meta( $post_id, '_fd_email', $reply_to );
			$phone_label = __( 'Phone', 'fibrodreamz' );
			update_post_meta( $post_id, '_fd_phone', isset( $data[ $phone_label ] ) ? $data[ $phone_label ] : '' );
			update_post_meta( $post_id, '_fd_mail_sent', $sent ? 1 : 0 );
		}
	}

	// Optional thank-you email to the visitor.
	if ( $reply_to && is_email( $reply_to ) && fd_opt( 'auto_reply' ) && 'chat' !== $form ) {
		$site = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
		$msg  = '<div style="font-family:Arial,sans-serif;max-width:600px;margin:auto">'
			/* translators: %s: name */
			. '<p>' . esc_html( sprintf( __( 'Dear %s,', 'fibrodreamz' ), $reply_name ) ) . '</p>'
			. '<p>' . esc_html__( 'Thank you for contacting Fibrodreamz. We have received your message and our team will get back to you shortly.', 'fibrodreamz' ) . '</p>'
			/* translators: %s: phone */
			. '<p>' . esc_html( sprintf( __( 'For urgent queries call us on %s.', 'fibrodreamz' ), fd_opt( 'phone' ) ) ) . '</p>'
			. '<p>' . esc_html__( 'Warm regards,', 'fibrodreamz' ) . '<br>' . esc_html( $site ) . '</p></div>';
		wp_mail( $reply_to, sprintf( /* translators: %s site */ __( 'Thank you for contacting %s', 'fibrodreamz' ), $site ), $msg, array( 'Content-Type: text/html; charset=UTF-8' ) );
	}
	return $sent;
}

/**
 * Handle a posted form (admin-post.php?action=fd_form).
 */
function fd_handle_form() {
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- public forms are protected by captcha + honeypot.
	$form   = isset( $_POST['fd_form'] ) ? sanitize_key( $_POST['fd_form'] ) : '';
	$fields = fd_form_fields( $form );
	if ( ! $fields ) {
		wp_safe_redirect( home_url( '/' ) );
		exit;
	}

	$old = array();
	foreach ( $fields as $key => $f ) {
		$raw         = isset( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		$old[ $key ] = 'textarea' === $f['type'] ? sanitize_textarea_field( (string) $raw ) : sanitize_text_field( (string) $raw );
	}
	// phpcs:enable

	$spam = fd_spam_check();
	if ( $spam ) {
		fd_form_redirect( $form, 'error', $spam, $old );
	}
	foreach ( $fields as $key => $f ) {
		if ( ! empty( $f['required'] ) && '' === $old[ $key ] ) {
			/* translators: %s: field label */
			fd_form_redirect( $form, 'error', sprintf( __( 'Please fill in: %s', 'fibrodreamz' ), $f['label'] ), $old );
		}
		if ( 'email' === $f['type'] && '' !== $old[ $key ] && ! is_email( $old[ $key ] ) ) {
			fd_form_redirect( $form, 'error', __( 'Please enter a valid email address.', 'fibrodreamz' ), $old );
		}
		if ( 'tel' === $f['type'] && '' !== $old[ $key ] && ! preg_match( '/^[0-9+\-\s()]{7,20}$/', $old[ $key ] ) ) {
			fd_form_redirect( $form, 'error', __( 'Please enter a valid phone number.', 'fibrodreamz' ), $old );
		}
	}
	if ( ! fd_captcha_verify() ) {
		fd_form_redirect( $form, 'error', __( 'The security check answer was not correct. Please try again.', 'fibrodreamz' ), $old );
	}
	if ( ! fd_rate_ok( $form ) ) {
		fd_form_redirect( $form, 'error', __( 'Too many submissions. Please wait a few minutes or call us directly.', 'fibrodreamz' ), $old );
	}

	if ( 'wholesale' === $form ) {
		$types               = fd_wholesale_types();
		$old['enquiry_type'] = isset( $types[ $old['enquiry_type'] ] ) ? $types[ $old['enquiry_type'] ] : $old['enquiry_type'];
	}

	if ( 'testimonial' === $form ) {
		fd_save_testimonial_submission( $old );
	}

	$data = array();
	foreach ( $fields as $key => $f ) {
		if ( '' !== $old[ $key ] ) {
			$data[ $f['label'] ] = $old[ $key ];
		}
	}
	$ref = wp_get_referer();
	if ( $ref ) {
		$data[ __( 'Page', 'fibrodreamz' ) ] = esc_url_raw( strtok( $ref, '?' ) );
	}

	fd_notify( $form, $data, isset( $old['email'] ) ? $old['email'] : '', $old['name'] );
	fd_form_redirect( $form, 'ok' );
}
add_action( 'admin_post_fd_form', 'fd_handle_form' );
add_action( 'admin_post_nopriv_fd_form', 'fd_handle_form' );

/**
 * Create a pending testimonial (with optional photo).
 *
 * @param array $old Clean input.
 */
function fd_save_testimonial_submission( &$old ) {
	$rating = max( 1, min( 5, (int) $old['rating'] ) );
	$old['rating'] = (string) $rating;
	$post_id = wp_insert_post(
		array(
			'post_type'    => 'fd_testimonial',
			'post_status'  => 'pending',
			'post_title'   => $old['name'],
			'post_content' => $old['testimonial'],
		)
	);
	if ( ! $post_id || is_wp_error( $post_id ) ) {
		return;
	}
	update_post_meta( $post_id, '_fd_place', $old['place'] );
	update_post_meta( $post_id, '_fd_job', $old['job'] );
	update_post_meta( $post_id, '_fd_rating', (string) $rating );
	if ( $old['email'] ) {
		update_post_meta( $post_id, '_fd_email', $old['email'] );
	}

	// Optional photo: images only, max 2 MB.
	if ( ! empty( $_FILES['photo']['name'] ) && empty( $_FILES['photo']['error'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
		$size = isset( $_FILES['photo']['size'] ) ? (int) $_FILES['photo']['size'] : 0;
		$tmp  = isset( $_FILES['photo']['tmp_name'] ) ? $_FILES['photo']['tmp_name'] : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput, WordPress.Security.NonceVerification.Missing
		$name = sanitize_file_name( wp_unslash( $_FILES['photo']['name'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
		$check = wp_check_filetype_and_ext( $tmp, $name, array(
			'jpg|jpeg' => 'image/jpeg',
			'png'      => 'image/png',
			'webp'     => 'image/webp',
		) );
		if ( $size > 0 && $size <= 2 * MB_IN_BYTES && ! empty( $check['type'] ) && @getimagesize( $tmp ) ) { // phpcs:ignore WordPress.PHP.NoSilencedErrors
			require_once ABSPATH . 'wp-admin/includes/file.php';
			require_once ABSPATH . 'wp-admin/includes/media.php';
			require_once ABSPATH . 'wp-admin/includes/image.php';
			$att = media_handle_upload(
				'photo',
				$post_id,
				array(),
				array(
					'test_form' => false,
					'mimes'     => array(
						'jpg|jpeg' => 'image/jpeg',
						'png'      => 'image/png',
						'webp'     => 'image/webp',
					),
				)
			);
			if ( ! is_wp_error( $att ) ) {
				set_post_thumbnail( $post_id, $att );
				$old['photo'] = wp_get_attachment_url( $att );
			}
		}
	}
	$old['testimonial'] .= "\n\n" . __( 'Approve it here:', 'fibrodreamz' ) . ' ' . admin_url( 'post.php?post=' . $post_id . '&action=edit' );
}

/**
 * AJAX: chat window message.
 */
function fd_ajax_chat() {
	// phpcs:disable WordPress.Security.NonceVerification.Missing
	$spam = fd_spam_check();
	if ( $spam ) {
		wp_send_json_error( array( 'message' => $spam ) );
	}
	$name    = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$phone   = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
	$message = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';
	$page    = isset( $_POST['page'] ) ? esc_url_raw( wp_unslash( $_POST['page'] ) ) : '';
	// phpcs:enable
	if ( ! $name || ! $message || ! preg_match( '/^[0-9+\-\s()]{7,20}$/', $phone ) ) {
		wp_send_json_error( array( 'message' => __( 'Please enter your name, a valid phone number and a message.', 'fibrodreamz' ) ) );
	}
	if ( ! fd_rate_ok( 'chat', 6, 900 ) ) {
		wp_send_json_error( array( 'message' => __( 'Too many messages. Please call or WhatsApp us instead.', 'fibrodreamz' ) ) );
	}
	fd_notify(
		'chat',
		array(
			__( 'Name', 'fibrodreamz' )    => $name,
			__( 'Phone', 'fibrodreamz' )   => $phone,
			__( 'Message', 'fibrodreamz' ) => $message,
			__( 'Page', 'fibrodreamz' )    => $page,
		),
		'',
		$name
	);
	wp_send_json_success(
		array(
			/* translators: %s: name */
			'message' => sprintf( __( 'Thanks %s! Our team will call you back shortly. For a faster reply, continue on WhatsApp.', 'fibrodreamz' ), $name ),
		)
	);
}
add_action( 'wp_ajax_fd_chat', 'fd_ajax_chat' );
add_action( 'wp_ajax_nopriv_fd_chat', 'fd_ajax_chat' );

/* -------------------------------------------------------------------------
 * Form field rendering helpers (front end).
 * ---------------------------------------------------------------------- */

/**
 * Print a front-end input row.
 *
 * @param string $name Field name.
 * @param string $label Label.
 * @param array  $state Form state (old values).
 * @param array  $opts type, required, placeholder, half, value, options, rows.
 */
function fd_input( $name, $label, $state, $opts = array() ) {
	$opts  = wp_parse_args(
		$opts,
		array(
			'type'        => 'text',
			'required'    => false,
			'placeholder' => '',
			'half'        => false,
			'value'       => '',
			'options'     => array(),
			'rows'        => 5,
			'form'        => 'form',
		)
	);
	$value = isset( $state['old'][ $name ] ) && '' !== $state['old'][ $name ] ? $state['old'][ $name ] : $opts['value'];
	$id    = 'fd-' . $opts['form'] . '-' . $name;
	$req   = $opts['required'] ? ' required' : '';
	echo '<div class="form-row' . ( $opts['half'] ? ' form-row--half' : '' ) . '">';
	echo '<label for="' . esc_attr( $id ) . '">' . esc_html( $label ) . ( $opts['required'] ? ' <span class="req">*</span>' : '' ) . '</label>';
	$ph = $opts['placeholder'] ? ' placeholder="' . esc_attr( $opts['placeholder'] ) . '"' : '';
	switch ( $opts['type'] ) {
		case 'textarea':
			echo '<textarea id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" rows="' . (int) $opts['rows'] . '"' . $req . $ph . '>' . esc_textarea( $value ) . '</textarea>'; // phpcs:ignore WordPress.Security.EscapeOutput
			break;
		case 'select':
			echo '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '"' . $req . '>'; // phpcs:ignore WordPress.Security.EscapeOutput
			foreach ( $opts['options'] as $k => $v ) {
				if ( is_array( $v ) ) {
					echo '<optgroup label="' . esc_attr( $k ) . '">';
					foreach ( $v as $k2 => $v2 ) {
						echo '<option value="' . esc_attr( $k2 ) . '" ' . selected( $value, $k2, false ) . '>' . esc_html( $v2 ) . '</option>';
					}
					echo '</optgroup>';
				} else {
					echo '<option value="' . esc_attr( $k ) . '" ' . selected( $value, $k, false ) . '>' . esc_html( $v ) . '</option>';
				}
			}
			echo '</select>';
			break;
		default:
			$auto = array(
				'name'  => 'name',
				'email' => 'email',
				'phone' => 'tel',
			);
			$ac   = isset( $auto[ $name ] ) ? ' autocomplete="' . $auto[ $name ] . '"' : '';
			echo '<input type="' . esc_attr( $opts['type'] ) . '" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $value ) . '"' . $req . $ph . $ac . '>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
	echo '</div>';
}

/**
 * Open a front-end form.
 *
 * @param string $form Form key.
 * @param bool   $files Allow uploads.
 */
function fd_form_open( $form, $files = false ) {
	echo '<form class="fd-form" method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"' . ( $files ? ' enctype="multipart/form-data"' : '' ) . ' data-fd-form>';
	echo '<input type="hidden" name="action" value="fd_form"><input type="hidden" name="fd_form" value="' . esc_attr( $form ) . '">';
	fd_honeypot_field();
}

/**
 * Product options for dropdowns (categories with products).
 *
 * @return array
 */
function fd_product_options() {
	$opts  = array( '' => __( '— Select products —', 'fibrodreamz' ) );
	$terms = get_terms(
		array(
			'taxonomy'   => 'fd_product_cat',
			'hide_empty' => false,
		)
	);
	if ( ! is_wp_error( $terms ) && $terms ) {
		$group = array();
		foreach ( $terms as $t ) {
			$group[ $t->name ] = $t->name;
		}
		$opts[ __( 'Categories', 'fibrodreamz' ) ] = $group;
	}
	$products = get_posts(
		array(
			'post_type'      => 'fd_product',
			'post_status'    => 'publish',
			'posts_per_page' => 100,
			'orderby'        => 'title',
			'order'          => 'ASC',
		)
	);
	if ( $products ) {
		$group = array();
		foreach ( $products as $p ) {
			$group[ $p->post_title ] = $p->post_title;
		}
		$opts[ __( 'Individual products', 'fibrodreamz' ) ] = $group;
	}
	$opts[ __( 'Other', 'fibrodreamz' ) ] = array( 'Mixed / multiple products' => __( 'Mixed / multiple products', 'fibrodreamz' ) );
	return $opts;
}

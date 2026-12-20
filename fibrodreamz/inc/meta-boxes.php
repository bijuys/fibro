<?php
/**
 * Admin meta boxes and term fields.
 *
 * @package Fibrodreamz
 */

defined( 'ABSPATH' ) || exit;

/**
 * Field definitions per post type.
 *
 * @return array
 */
function fd_meta_fields() {
	return array(
		'fd_product'     => array(
			'title'  => __( 'Product Details', 'fibrodreamz' ),
			'fields' => array(
				'_fd_sku'              => array( 'label' => __( 'SKU', 'fibrodreamz' ), 'type' => 'text', 'placeholder' => 'FD-ORTHO-001' ),
				'_fd_mrp'              => array( 'label' => __( 'MRP (₹)', 'fibrodreamz' ), 'type' => 'number', 'half' => true ),
				'_fd_price'            => array( 'label' => __( 'Selling price (₹)', 'fibrodreamz' ), 'type' => 'number', 'half' => true, 'help' => __( 'The offer percentage is calculated automatically from MRP and selling price.', 'fibrodreamz' ) ),
				'_fd_badge'            => array( 'label' => __( 'Badge / offer label', 'fibrodreamz' ), 'type' => 'text', 'placeholder' => __( 'e.g. Bestseller, Combo Offer', 'fibrodreamz' ) ),
				'_fd_featured'         => array( 'label' => __( 'Show in "Featured Products" on the home page', 'fibrodreamz' ), 'type' => 'checkbox' ),
				'_fd_sizes'            => array( 'label' => __( 'Available sizes', 'fibrodreamz' ), 'type' => 'text', 'placeholder' => __( 'Single, Double, Queen, King, Custom', 'fibrodreamz' ), 'help' => __( 'Comma separated.', 'fibrodreamz' ) ),
				'_fd_features'         => array( 'label' => __( 'Features', 'fibrodreamz' ), 'type' => 'textarea', 'rows' => 8, 'help' => __( 'One per line. "Label: Value" lines become a specification table (e.g. "Thickness: 6 inch"); other lines become a ticked feature list. Start a line with # for a sub-heading.', 'fibrodreamz' ) ),
				'_fd_warranty'         => array( 'label' => __( 'Warranty', 'fibrodreamz' ), 'type' => 'text', 'placeholder' => __( 'e.g. 10 Years', 'fibrodreamz' ) ),
				'_fd_warranty_details' => array( 'label' => __( 'Warranty details', 'fibrodreamz' ), 'type' => 'textarea', 'rows' => 4 ),
				'_fd_gallery'          => array( 'label' => __( 'Gallery images', 'fibrodreamz' ), 'type' => 'gallery', 'help' => __( 'The main product image (featured image) is shown first, followed by these.', 'fibrodreamz' ) ),
				'_fd_related'          => array( 'label' => __( 'Related products', 'fibrodreamz' ), 'type' => 'products', 'help' => __( 'Hand-pick complementary products (e.g. pillows for a mattress). Leave empty to show products of the same type automatically.', 'fibrodreamz' ) ),
			),
		),
		'fd_testimonial' => array(
			'title'  => __( 'Customer Details', 'fibrodreamz' ),
			'fields' => array(
				'_fd_place'  => array( 'label' => __( 'Place', 'fibrodreamz' ), 'type' => 'text', 'placeholder' => 'Manjeri' ),
				'_fd_job'    => array( 'label' => __( 'Job / Designation', 'fibrodreamz' ), 'type' => 'text' ),
				'_fd_rating' => array(
					'label'   => __( 'Rating', 'fibrodreamz' ),
					'type'    => 'select',
					'options' => array( '5' => '★★★★★', '4' => '★★★★', '3' => '★★★', '2' => '★★', '1' => '★' ),
				),
				'_fd_email'  => array( 'label' => __( 'Email (not shown publicly)', 'fibrodreamz' ), 'type' => 'text' ),
			),
			'note'   => __( 'Title = customer name, editor = testimonial text, featured image = optional photo.', 'fibrodreamz' ),
		),
		'fd_location'    => array(
			'title'  => __( 'Location Details', 'fibrodreamz' ),
			'fields' => array(
				'_fd_loc_type'  => array(
					'label'   => __( 'Type', 'fibrodreamz' ),
					'type'    => 'select',
					'options' => array(
						'factory'  => __( 'Factory', 'fibrodreamz' ),
						'showroom' => __( 'Showroom', 'fibrodreamz' ),
						'office'   => __( 'Office', 'fibrodreamz' ),
					),
				),
				'_fd_address'   => array( 'label' => __( 'Address', 'fibrodreamz' ), 'type' => 'textarea', 'rows' => 3 ),
				'_fd_phones'    => array( 'label' => __( 'Phone numbers', 'fibrodreamz' ), 'type' => 'textarea', 'rows' => 2, 'help' => __( 'One per line.', 'fibrodreamz' ) ),
				'_fd_emails'    => array( 'label' => __( 'Email addresses', 'fibrodreamz' ), 'type' => 'textarea', 'rows' => 2, 'help' => __( 'One per line.', 'fibrodreamz' ) ),
				'_fd_hours'     => array( 'label' => __( 'Opening hours', 'fibrodreamz' ), 'type' => 'text' ),
				'_fd_map'       => array( 'label' => __( 'Map location', 'fibrodreamz' ), 'type' => 'text', 'placeholder' => '11.1203,76.1199  or  Fibrodreamz, Manjeri', 'help' => __( 'Latitude,longitude or a place name / address that Google Maps can find.', 'fibrodreamz' ) ),
				'_fd_map_embed' => array( 'label' => __( 'Custom Google Maps embed URL (optional)', 'fibrodreamz' ), 'type' => 'url', 'help' => __( 'Google Maps → Share → Embed a map → copy only the src="…" URL. Overrides the map location above.', 'fibrodreamz' ) ),
			),
		),
		'fd_slide'       => array(
			'title'  => __( 'Slide Content', 'fibrodreamz' ),
			'fields' => array(
				'_fd_eyebrow'   => array( 'label' => __( 'Small heading', 'fibrodreamz' ), 'type' => 'text', 'placeholder' => __( 'Since 1996', 'fibrodreamz' ) ),
				'_fd_subtitle'  => array( 'label' => __( 'Description', 'fibrodreamz' ), 'type' => 'textarea', 'rows' => 3 ),
				'_fd_btn_text'  => array( 'label' => __( 'Button 1 text', 'fibrodreamz' ), 'type' => 'text', 'half' => true ),
				'_fd_btn_url'   => array( 'label' => __( 'Button 1 link', 'fibrodreamz' ), 'type' => 'url', 'half' => true ),
				'_fd_btn2_text' => array( 'label' => __( 'Button 2 text', 'fibrodreamz' ), 'type' => 'text', 'half' => true ),
				'_fd_btn2_url'  => array( 'label' => __( 'Button 2 link', 'fibrodreamz' ), 'type' => 'url', 'half' => true ),
				'_fd_align'     => array(
					'label'   => __( 'Text position', 'fibrodreamz' ),
					'type'    => 'select',
					'options' => array(
						'left'   => __( 'Left', 'fibrodreamz' ),
						'center' => __( 'Center', 'fibrodreamz' ),
					),
				),
			),
			'note'   => __( 'Title = main heading. Use "Order" (Page Attributes) to sort slides.', 'fibrodreamz' ),
		),
	);
}

add_action(
	'add_meta_boxes',
	function () {
		foreach ( fd_meta_fields() as $type => $box ) {
			add_meta_box( 'fd_meta_' . $type, $box['title'], 'fd_render_meta_box', $type, 'normal', 'high', array( 'type' => $type ) );
		}
		add_meta_box( 'fd_enquiry_details', __( 'Enquiry Details', 'fibrodreamz' ), 'fd_render_enquiry_box', 'fd_enquiry', 'normal', 'high' );
	}
);

/**
 * Render a meta box from the field definitions.
 *
 * @param WP_Post $post Post.
 * @param array   $box Box args.
 */
function fd_render_meta_box( $post, $box ) {
	$def = fd_meta_fields()[ $box['args']['type'] ];
	wp_nonce_field( 'fd_save_meta', 'fd_meta_nonce' );
	if ( ! empty( $def['note'] ) ) {
		echo '<p class="description" style="margin-bottom:12px">' . esc_html( $def['note'] ) . '</p>';
	}
	echo '<div class="fd-fields">';
	foreach ( $def['fields'] as $key => $f ) {
		$value = get_post_meta( $post->ID, $key, true );
		fd_render_field( $key, $key, $f, $value );
	}
	echo '</div>';
}

/**
 * Render a single admin field.
 *
 * @param string $name Input name.
 * @param string $id Input id.
 * @param array  $f Field definition.
 * @param mixed  $value Current value.
 */
function fd_render_field( $name, $id, $f, $value ) {
	$type  = $f['type'];
	$class = 'fd-field fd-field--' . $type . ( ! empty( $f['half'] ) ? ' fd-field--half' : '' );
	echo '<div class="' . esc_attr( $class ) . '">';
	if ( 'checkbox' !== $type ) {
		echo '<label for="' . esc_attr( $id ) . '">' . esc_html( $f['label'] ) . '</label>';
	}
	$ph = isset( $f['placeholder'] ) ? ' placeholder="' . esc_attr( $f['placeholder'] ) . '"' : '';
	switch ( $type ) {
		case 'textarea':
			printf( '<textarea id="%1$s" name="%2$s" rows="%3$d" class="widefat"%4$s>%5$s</textarea>', esc_attr( $id ), esc_attr( $name ), isset( $f['rows'] ) ? (int) $f['rows'] : 4, $ph, esc_textarea( (string) $value ) ); // phpcs:ignore WordPress.Security.EscapeOutput
			break;
		case 'checkbox':
			printf( '<label><input type="checkbox" id="%1$s" name="%2$s" value="1" %3$s> %4$s</label>', esc_attr( $id ), esc_attr( $name ), checked( (bool) $value, true, false ), esc_html( $f['label'] ) );
			break;
		case 'select':
			echo '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '">';
			foreach ( $f['options'] as $k => $label ) {
				echo '<option value="' . esc_attr( $k ) . '" ' . selected( (string) $value, (string) $k, false ) . '>' . esc_html( $label ) . '</option>';
			}
			echo '</select>';
			break;
		case 'number':
			printf( '<input type="number" step="0.01" min="0" id="%1$s" name="%2$s" value="%3$s" class="widefat"%4$s>', esc_attr( $id ), esc_attr( $name ), esc_attr( (string) $value ), $ph ); // phpcs:ignore WordPress.Security.EscapeOutput
			break;
		case 'image':
			$value = (int) $value;
			$src   = $value ? wp_get_attachment_image_url( $value, 'thumbnail' ) : '';
			echo '<div class="fd-media" data-multiple="0">';
			echo '<input type="hidden" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $value ? (string) $value : '' ) . '">';
			echo '<div class="fd-media__preview">' . ( $src ? '<img src="' . esc_url( $src ) . '" alt="">' : '' ) . '</div>';
			echo '<button type="button" class="button fd-media__pick">' . esc_html__( 'Select image', 'fibrodreamz' ) . '</button> ';
			echo '<button type="button" class="button-link-delete fd-media__clear"' . ( $value ? '' : ' hidden' ) . '>' . esc_html__( 'Remove', 'fibrodreamz' ) . '</button>';
			echo '</div>';
			break;
		case 'gallery':
			$ids = array_filter( array_map( 'absint', explode( ',', (string) $value ) ) );
			echo '<div class="fd-media" data-multiple="1">';
			echo '<input type="hidden" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( implode( ',', $ids ) ) . '">';
			echo '<div class="fd-media__preview">';
			foreach ( $ids as $img ) {
				$src = wp_get_attachment_image_url( $img, 'thumbnail' );
				if ( $src ) {
					echo '<img src="' . esc_url( $src ) . '" alt="">';
				}
			}
			echo '</div>';
			echo '<button type="button" class="button fd-media__pick">' . esc_html__( 'Select / edit gallery', 'fibrodreamz' ) . '</button> ';
			echo '<button type="button" class="button-link-delete fd-media__clear"' . ( $ids ? '' : ' hidden' ) . '>' . esc_html__( 'Clear', 'fibrodreamz' ) . '</button>';
			echo '</div>';
			break;
		case 'products':
			$selected = array_filter( array_map( 'absint', explode( ',', (string) $value ) ) );
			$products = get_posts(
				array(
					'post_type'      => 'fd_product',
					'post_status'    => 'publish',
					'posts_per_page' => 300,
					'orderby'        => 'title',
					'order'          => 'ASC',
					'post__not_in'   => array( get_the_ID() ),
				)
			);
			echo '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '[]" multiple size="6" class="widefat">';
			foreach ( $products as $p ) {
				echo '<option value="' . esc_attr( (string) $p->ID ) . '" ' . selected( in_array( $p->ID, $selected, true ), true, false ) . '>' . esc_html( $p->post_title ) . '</option>';
			}
			echo '</select>';
			echo '<p class="description">' . esc_html__( 'Hold Ctrl (Cmd on Mac) to select several.', 'fibrodreamz' ) . '</p>';
			break;
		default:
			printf( '<input type="%1$s" id="%2$s" name="%3$s" value="%4$s" class="widefat"%5$s>', 'url' === $type ? 'url' : 'text', esc_attr( $id ), esc_attr( $name ), esc_attr( (string) $value ), $ph ); // phpcs:ignore WordPress.Security.EscapeOutput
	}
	if ( ! empty( $f['help'] ) ) {
		echo '<p class="description">' . esc_html( $f['help'] ) . '</p>';
	}
	echo '</div>';
}

/**
 * Sanitize a field value by type.
 *
 * @param array $f Field.
 * @param mixed $raw Raw value.
 * @return mixed
 */
function fd_sanitize_field( $f, $raw ) {
	switch ( $f['type'] ) {
		case 'textarea':
			return sanitize_textarea_field( wp_unslash( (string) $raw ) );
		case 'checkbox':
			return $raw ? 1 : '';
		case 'number':
			return '' === $raw ? '' : (string) max( 0, (float) $raw );
		case 'url':
			return esc_url_raw( wp_unslash( (string) $raw ) );
		case 'image':
			return absint( $raw ) ? absint( $raw ) : '';
		case 'gallery':
			return implode( ',', array_filter( array_map( 'absint', explode( ',', (string) $raw ) ) ) );
		case 'products':
			return implode( ',', array_filter( array_map( 'absint', (array) $raw ) ) );
		case 'select':
			$raw = sanitize_key( (string) $raw );
			return array_key_exists( $raw, $f['options'] ) ? $raw : (string) array_key_first( $f['options'] );
		default:
			return sanitize_text_field( wp_unslash( (string) $raw ) );
	}
}

add_action(
	'save_post',
	function ( $post_id, $post ) {
		$defs = fd_meta_fields();
		if ( ! isset( $defs[ $post->post_type ] ) ) {
			return;
		}
		if ( ! isset( $_POST['fd_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['fd_meta_nonce'] ) ), 'fd_save_meta' ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		foreach ( $defs[ $post->post_type ]['fields'] as $key => $f ) {
			$raw = isset( $_POST[ $key ] ) ? $_POST[ $key ] : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- sanitized below.
			$val = fd_sanitize_field( $f, $raw );
			if ( '' === $val ) {
				delete_post_meta( $post_id, $key );
			} else {
				update_post_meta( $post_id, $key, $val );
			}
		}
		if ( 'fd_product' === $post->post_type ) {
			fd_sync_product_meta( $post_id );
		}
	},
	10,
	2
);

/**
 * Store derived values used for sorting (effective price, discount).
 *
 * @param int $post_id Product id.
 */
function fd_sync_product_meta( $post_id ) {
	$p = fd_prices( $post_id );
	update_post_meta( $post_id, '_fd_sort_price', $p['price'] );
	update_post_meta( $post_id, '_fd_discount', $p['discount'] );
	delete_transient( 'fd_price_range' );
}

/**
 * Enquiry viewer.
 *
 * @param WP_Post $post Enquiry.
 */
function fd_render_enquiry_box( $post ) {
	$data = get_post_meta( $post->ID, '_fd_data', true );
	if ( ! is_array( $data ) ) {
		$data = array();
	}
	echo '<table class="widefat striped"><tbody>';
	echo '<tr><th style="width:180px">' . esc_html__( 'Form', 'fibrodreamz' ) . '</th><td>' . esc_html( ucfirst( (string) get_post_meta( $post->ID, '_fd_form', true ) ) ) . '</td></tr>';
	foreach ( $data as $label => $val ) {
		$val = (string) $val;
		if ( is_email( $val ) ) {
			$out = '<a href="mailto:' . esc_attr( $val ) . '">' . esc_html( $val ) . '</a>';
		} else {
			$out = nl2br( esc_html( $val ) );
		}
		echo '<tr><th>' . esc_html( $label ) . '</th><td>' . $out . '</td></tr>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
	echo '<tr><th>' . esc_html__( 'Email notification', 'fibrodreamz' ) . '</th><td>' . ( get_post_meta( $post->ID, '_fd_mail_sent', true ) ? esc_html__( 'Sent', 'fibrodreamz' ) : esc_html__( 'Failed / not sent – check your mail settings (an SMTP plugin is recommended).', 'fibrodreamz' ) ) . '</td></tr>';
	echo '</tbody></table>';
}

/* -------------------------------------------------------------------------
 * Product category term fields: thumbnail + banner.
 * ---------------------------------------------------------------------- */

/**
 * Term image fields definition.
 *
 * @return array
 */
function fd_term_fields() {
	return array(
		'fd_thumb_id'  => array( 'label' => __( 'Thumbnail (square)', 'fibrodreamz' ), 'type' => 'image', 'help' => __( 'Shown in category grids. Recommended 600×600.', 'fibrodreamz' ) ),
		'fd_banner_id' => array( 'label' => __( 'Banner (wide)', 'fibrodreamz' ), 'type' => 'image', 'help' => __( 'Shown on the home page and at the top of the category page. Recommended 1200×600.', 'fibrodreamz' ) ),
		'fd_tagline'   => array( 'label' => __( 'Short tagline', 'fibrodreamz' ), 'type' => 'text' ),
	);
}

add_action(
	'fd_product_cat_add_form_fields',
	function () {
		wp_nonce_field( 'fd_save_term', 'fd_term_nonce' );
		foreach ( fd_term_fields() as $key => $f ) {
			echo '<div class="form-field">';
			fd_render_field( $key, $key, $f, '' );
			echo '</div>';
		}
	}
);

add_action(
	'fd_product_cat_edit_form_fields',
	function ( $term ) {
		wp_nonce_field( 'fd_save_term', 'fd_term_nonce' );
		foreach ( fd_term_fields() as $key => $f ) {
			$label = $f['label'];
			$f['label'] = '';
			echo '<tr class="form-field"><th scope="row">' . esc_html( $label ) . '</th><td>';
			fd_render_field( $key, $key, $f, get_term_meta( $term->term_id, $key, true ) );
			echo '</td></tr>';
		}
	}
);

/**
 * Save term fields.
 *
 * @param int $term_id Term id.
 */
function fd_save_term_fields( $term_id ) {
	if ( ! isset( $_POST['fd_term_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['fd_term_nonce'] ) ), 'fd_save_term' ) ) {
		return;
	}
	if ( ! current_user_can( 'manage_categories' ) ) {
		return;
	}
	foreach ( fd_term_fields() as $key => $f ) {
		$val = fd_sanitize_field( $f, isset( $_POST[ $key ] ) ? $_POST[ $key ] : '' ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		if ( '' === $val ) {
			delete_term_meta( $term_id, $key );
		} else {
			update_term_meta( $term_id, $key, $val );
		}
	}
}
add_action( 'created_fd_product_cat', 'fd_save_term_fields' );
add_action( 'edited_fd_product_cat', 'fd_save_term_fields' );

add_filter(
	'manage_edit-fd_product_cat_columns',
	function ( $cols ) {
		return array_slice( $cols, 0, 1, true ) + array( 'fd_thumb' => __( 'Image', 'fibrodreamz' ) ) + array_slice( $cols, 1, null, true );
	}
);

add_filter(
	'manage_fd_product_cat_custom_column',
	function ( $out, $col, $term_id ) {
		if ( 'fd_thumb' === $col ) {
			$id = (int) get_term_meta( $term_id, 'fd_thumb_id', true );
			$id = $id ? $id : (int) get_term_meta( $term_id, 'fd_banner_id', true );
			$out = $id ? wp_get_attachment_image( $id, array( 48, 48 ) ) : '';
		}
		return $out;
	},
	10,
	3
);

/* -------------------------------------------------------------------------
 * Admin assets.
 * ---------------------------------------------------------------------- */

add_action(
	'admin_enqueue_scripts',
	function ( $hook ) {
		$screen = get_current_screen();
		$types  = array( 'fd_product', 'fd_testimonial', 'fd_location', 'fd_slide', 'fd_enquiry' );
		$is_fd  = $screen && ( in_array( $screen->post_type, $types, true ) || 'fd_product_cat' === $screen->taxonomy || false !== strpos( (string) $hook, 'fibrodreamz' ) );
		if ( ! $is_fd ) {
			return;
		}
		wp_enqueue_media();
		wp_enqueue_style( 'fd-admin', FD_URI . '/assets/css/admin.css', array(), FD_VERSION );
		wp_enqueue_script( 'fd-admin', FD_URI . '/assets/js/admin.js', array( 'jquery' ), FD_VERSION, true );
	}
);

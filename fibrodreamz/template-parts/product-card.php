<?php
/**
 * Product card.
 *
 * @package Fibrodreamz
 */

$fd_id     = (int) get_query_var( 'fd_card_id' );
$fd_id     = $fd_id ? $fd_id : get_the_ID();
$fd_p      = fd_prices( $fd_id );
$fd_badge  = get_post_meta( $fd_id, '_fd_badge', true );
$fd_terms  = get_the_terms( $fd_id, 'fd_product_cat' );
$fd_cat    = ( $fd_terms && ! is_wp_error( $fd_terms ) ) ? $fd_terms[0]->name : '';
$fd_link   = get_permalink( $fd_id );
$fd_title  = get_the_title( $fd_id );
$fd_wa_url = fd_whatsapp_url( sprintf( /* translators: 1: product, 2: url */ __( 'Hi, I am interested in %1$s – %2$s', 'fibrodreamz' ), wp_strip_all_tags( $fd_title ), $fd_link ) );
?>
<article class="product-card">
	<a class="product-card__media" href="<?php echo esc_url( $fd_link ); ?>" tabindex="-1" aria-hidden="true">
		<?php echo fd_product_image( $fd_id ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<?php if ( $fd_p['discount'] ) : ?>
			<span class="badge badge--off"><?php echo esc_html( sprintf( /* translators: %d percent */ __( '%d%% OFF', 'fibrodreamz' ), $fd_p['discount'] ) ); ?></span>
		<?php endif; ?>
		<?php if ( $fd_badge ) : ?>
			<span class="badge badge--label"><?php echo esc_html( $fd_badge ); ?></span>
		<?php endif; ?>
	</a>
	<div class="product-card__body">
		<?php if ( $fd_cat ) : ?>
			<span class="product-card__cat"><?php echo esc_html( $fd_cat ); ?></span>
		<?php endif; ?>
		<h3 class="product-card__title"><a href="<?php echo esc_url( $fd_link ); ?>"><?php echo esc_html( $fd_title ); ?></a></h3>
		<div class="price">
			<?php if ( $fd_p['price'] ) : ?>
				<span class="price__now"><?php echo esc_html( fd_inr( $fd_p['price'] ) ); ?></span>
				<?php if ( $fd_p['discount'] ) : ?>
					<span class="price__mrp"><span class="screen-reader-text"><?php esc_html_e( 'MRP', 'fibrodreamz' ); ?></span><del><?php echo esc_html( fd_inr( $fd_p['mrp'] ) ); ?></del></span>
					<span class="price__off"><?php echo esc_html( sprintf( /* translators: %s amount */ __( 'Save %s', 'fibrodreamz' ), fd_inr( $fd_p['save'] ) ) ); ?></span>
				<?php endif; ?>
			<?php else : ?>
				<span class="price__now price__now--ask"><?php esc_html_e( 'Price on request', 'fibrodreamz' ); ?></span>
			<?php endif; ?>
		</div>
		<div class="product-card__actions">
			<a class="btn btn--outline btn--sm" href="<?php echo esc_url( $fd_link ); ?>"><?php esc_html_e( 'View details', 'fibrodreamz' ); ?></a>
			<?php if ( $fd_wa_url ) : ?>
				<a class="btn btn--wa btn--sm btn--icon" href="<?php echo esc_url( $fd_wa_url ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( sprintf( /* translators: %s product */ __( 'Enquire about %s on WhatsApp', 'fibrodreamz' ), $fd_title ) ); ?>" data-track="whatsapp_click"><?php echo fd_icon( 'whatsapp' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
			<?php endif; ?>
		</div>
	</div>
</article>

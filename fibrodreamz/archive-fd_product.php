<?php
/**
 * Product listing: /products/, category / type / usage pages and product search.
 *
 * @package Fibrodreamz
 */

get_header();

global $wp_query;
$fd_f       = fd_current_filters();
$fd_term    = is_tax() ? get_queried_object() : null;
$fd_action  = fd_products_url();
$fd_title   = __( 'Our Products', 'fibrodreamz' );
$fd_sub     = __( 'Mattresses, pillows and furniture made in Kerala – compare prices and offers.', 'fibrodreamz' );
$fd_banner  = (int) fd_opt( 'products_banner' );
if ( $fd_term instanceof WP_Term ) {
	$fd_title  = $fd_term->name;
	$fd_sub    = $fd_term->description ? $fd_term->description : get_term_meta( $fd_term->term_id, 'fd_tagline', true );
	$fd_term_banner = (int) get_term_meta( $fd_term->term_id, 'fd_banner_id', true );
	if ( $fd_term_banner ) {
		$fd_banner = $fd_term_banner; // Otherwise fall back to the Products page banner.
	}
	// Pre-tick the current term in the filters.
	$fd_map = array(
		'fd_product_cat'   => 'cat',
		'fd_product_type'  => 'type',
		'fd_product_usage' => 'usage',
	);
	if ( isset( $fd_map[ $fd_term->taxonomy ] ) && ! in_array( $fd_term->slug, $fd_f[ $fd_map[ $fd_term->taxonomy ] ], true ) ) {
		$fd_f[ $fd_map[ $fd_term->taxonomy ] ][] = $fd_term->slug;
	}
}
if ( $fd_f['s'] ) {
	/* translators: %s search */
	$fd_title = sprintf( __( 'Search results for "%s"', 'fibrodreamz' ), $fd_f['s'] );
	$fd_sub   = '';
}
fd_page_hero( $fd_title, $fd_sub, $fd_banner );

$fd_groups = array(
	'fd_cat'   => array( 'fd_product_cat', __( 'Category', 'fibrodreamz' ), 'cat' ),
	'fd_type'  => array( 'fd_product_type', __( 'Type / Material', 'fibrodreamz' ), 'type' ),
	'fd_usage' => array( 'fd_product_usage', __( 'Usage', 'fibrodreamz' ), 'usage' ),
);
list( $fd_lo, $fd_hi ) = fd_price_range();
?>

<section class="section section--listing">
	<div class="container listing">
		<aside class="filters" id="filters" aria-label="<?php esc_attr_e( 'Product filters', 'fibrodreamz' ); ?>">
			<form method="get" action="<?php echo esc_url( $fd_action ); ?>" class="filters__form" data-filters>
				<div class="filters__head">
					<h2><?php echo fd_icon( 'filter' ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <?php esc_html_e( 'Filters', 'fibrodreamz' ); ?></h2>
					<button type="button" class="filters__close" data-filters-close aria-label="<?php esc_attr_e( 'Close filters', 'fibrodreamz' ); ?>"><?php echo fd_icon( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
				</div>

				<div class="filters__group">
					<label class="filters__label" for="fd-filter-s"><?php esc_html_e( 'Search', 'fibrodreamz' ); ?></label>
					<div class="filters__search">
						<input type="search" id="fd-filter-s" name="s" value="<?php echo esc_attr( $fd_f['s'] ); ?>" placeholder="<?php esc_attr_e( 'Name or SKU', 'fibrodreamz' ); ?>">
					</div>
					<?php if ( $fd_f['s'] ) : ?>
						<input type="hidden" name="post_type" value="fd_product">
					<?php endif; ?>
				</div>

				<?php
				foreach ( $fd_groups as $fd_param => $fd_g ) :
					$fd_terms = get_terms(
						array(
							'taxonomy'   => $fd_g[0],
							'hide_empty' => true,
						)
					);
					if ( is_wp_error( $fd_terms ) || ! $fd_terms ) {
						continue;
					}
					?>
					<fieldset class="filters__group">
						<legend class="filters__label"><?php echo esc_html( $fd_g[1] ); ?></legend>
						<ul class="filters__list">
							<?php foreach ( $fd_terms as $fd_t ) : ?>
								<li>
									<label class="check">
										<input type="checkbox" name="<?php echo esc_attr( $fd_param ); ?>[]" value="<?php echo esc_attr( $fd_t->slug ); ?>" <?php checked( in_array( $fd_t->slug, $fd_f[ $fd_g[2] ], true ) ); ?> data-autosubmit>
										<span><?php echo esc_html( $fd_t->name ); ?></span>
										<small>(<?php echo esc_html( (string) $fd_t->count ); ?>)</small>
									</label>
								</li>
							<?php endforeach; ?>
						</ul>
					</fieldset>
				<?php endforeach; ?>

				<fieldset class="filters__group">
					<legend class="filters__label"><?php esc_html_e( 'Price (₹)', 'fibrodreamz' ); ?></legend>
					<div class="filters__price">
						<input type="number" name="min" min="0" step="100" inputmode="numeric" value="<?php echo esc_attr( (string) $fd_f['min'] ); ?>" placeholder="<?php echo esc_attr( $fd_lo ? (string) floor( $fd_lo ) : __( 'Min', 'fibrodreamz' ) ); ?>" aria-label="<?php esc_attr_e( 'Minimum price', 'fibrodreamz' ); ?>">
						<span>–</span>
						<input type="number" name="max" min="0" step="100" inputmode="numeric" value="<?php echo esc_attr( (string) $fd_f['max'] ); ?>" placeholder="<?php echo esc_attr( $fd_hi ? (string) ceil( $fd_hi ) : __( 'Max', 'fibrodreamz' ) ); ?>" aria-label="<?php esc_attr_e( 'Maximum price', 'fibrodreamz' ); ?>">
					</div>
					<div class="filters__presets">
						<?php
						foreach ( array( array( 0, 5000 ), array( 5000, 15000 ), array( 15000, 30000 ), array( 30000, '' ) ) as $fd_r ) :
							$fd_label = '' === $fd_r[1] ? sprintf( /* translators: %s amount */ __( 'Above %s', 'fibrodreamz' ), fd_inr( $fd_r[0] ) ) : ( $fd_r[0] ? fd_inr( $fd_r[0] ) . ' – ' . fd_inr( $fd_r[1] ) : sprintf( /* translators: %s amount */ __( 'Under %s', 'fibrodreamz' ), fd_inr( $fd_r[1] ) ) );
							?>
							<button type="button" class="chip" data-price="<?php echo esc_attr( $fd_r[0] . '-' . $fd_r[1] ); ?>"><?php echo esc_html( $fd_label ); ?></button>
						<?php endforeach; ?>
					</div>
				</fieldset>

				<div class="filters__group">
					<label class="check check--switch">
						<input type="checkbox" name="offer" value="1" <?php checked( $fd_f['offer'] ); ?> data-autosubmit>
						<span><?php esc_html_e( 'Only products on offer', 'fibrodreamz' ); ?></span>
					</label>
				</div>

				<input type="hidden" name="sort" value="<?php echo esc_attr( $fd_f['sort'] ); ?>" data-sort-hidden>

				<div class="filters__buttons">
					<button type="submit" class="btn btn--primary btn--block"><?php esc_html_e( 'Apply filters', 'fibrodreamz' ); ?></button>
					<a class="btn btn--ghost btn--block" href="<?php echo esc_url( $fd_action ); ?>"><?php esc_html_e( 'Clear all', 'fibrodreamz' ); ?></a>
				</div>
			</form>
		</aside>

		<div class="listing__main">
			<div class="toolbar">
				<button type="button" class="btn btn--outline btn--sm toolbar__filter" data-filters-open aria-controls="filters"><?php echo fd_icon( 'filter' ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <?php esc_html_e( 'Filters', 'fibrodreamz' ); ?></button>
				<p class="toolbar__count">
					<?php
					$fd_total = (int) $wp_query->found_posts;
					/* translators: %s number */
					echo esc_html( sprintf( _n( '%s product', '%s products', $fd_total, 'fibrodreamz' ), number_format_i18n( $fd_total ) ) );
					?>
				</p>
				<label class="toolbar__sort">
					<span><?php esc_html_e( 'Sort by', 'fibrodreamz' ); ?></span>
					<select data-sort>
						<?php foreach ( fd_sort_options() as $fd_k => $fd_label ) : ?>
							<option value="<?php echo esc_attr( $fd_k ); ?>" <?php selected( $fd_f['sort'], $fd_k ); ?>><?php echo esc_html( $fd_label ); ?></option>
						<?php endforeach; ?>
					</select>
				</label>
			</div>

			<?php
			// Active filter chips.
			$fd_chips = array();
			foreach ( $fd_groups as $fd_param => $fd_g ) {
				foreach ( $fd_f[ $fd_g[2] ] as $fd_slug ) {
					$fd_t = get_term_by( 'slug', $fd_slug, $fd_g[0] );
					if ( $fd_t && ! ( $fd_term && $fd_term->term_id === $fd_t->term_id ) ) {
						$fd_chips[] = $fd_t->name;
					}
				}
			}
			if ( '' !== $fd_f['min'] || '' !== $fd_f['max'] ) {
				$fd_chips[] = ( '' !== $fd_f['min'] ? fd_inr( $fd_f['min'] ) : fd_inr( 0 ) ) . ' – ' . ( '' !== $fd_f['max'] ? fd_inr( $fd_f['max'] ) : '∞' );
			}
			if ( $fd_f['offer'] ) {
				$fd_chips[] = __( 'On offer', 'fibrodreamz' );
			}
			if ( $fd_chips ) :
				?>
				<div class="active-filters">
					<?php foreach ( $fd_chips as $fd_chip ) : ?>
						<span class="chip chip--active"><?php echo esc_html( $fd_chip ); ?></span>
					<?php endforeach; ?>
					<a class="active-filters__clear" href="<?php echo esc_url( $fd_term ? get_term_link( $fd_term ) : $fd_action ); ?>"><?php esc_html_e( 'Clear filters', 'fibrodreamz' ); ?></a>
				</div>
			<?php endif; ?>

			<?php if ( have_posts() ) : ?>
				<div class="product-grid product-grid--3">
					<?php
					while ( have_posts() ) :
						the_post();
						fd_product_card( get_the_ID() );
					endwhile;
					?>
				</div>
				<?php
				the_posts_pagination(
					array(
						'mid_size'  => 1,
						'prev_text' => fd_icon( 'chevron-left' ) . '<span class="screen-reader-text">' . __( 'Previous', 'fibrodreamz' ) . '</span>',
						'next_text' => '<span class="screen-reader-text">' . __( 'Next', 'fibrodreamz' ) . '</span>' . fd_icon( 'chevron-right' ),
					)
				);
				?>
			<?php else : ?>
				<div class="empty-state">
					<span class="empty-state__icon"><?php echo fd_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
					<h2><?php esc_html_e( 'No products match your selection', 'fibrodreamz' ); ?></h2>
					<p><?php esc_html_e( 'Try removing a filter, or tell us what you need – we also make custom sizes.', 'fibrodreamz' ); ?></p>
					<a class="btn btn--primary" href="<?php echo esc_url( $fd_action ); ?>"><?php esc_html_e( 'See all products', 'fibrodreamz' ); ?></a>
				</div>
			<?php endif; ?>
		</div>
	</div>
	<div class="filters__backdrop" data-filters-close hidden></div>
</section>

<?php
get_footer();

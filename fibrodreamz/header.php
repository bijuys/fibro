<?php
/**
 * Site header.
 *
 * @package Fibrodreamz
 */

$fd_phone = fd_opt( 'phone' );
$fd_email = fd_opt( 'email' );
$fd_wa    = fd_whatsapp_url();
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#e8457c">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'fibrodreamz' ); ?></a>

<div class="topbar">
	<div class="container topbar__inner">
		<ul class="topbar__info">
			<?php if ( $fd_phone ) : ?>
				<li><a href="<?php echo esc_url( fd_tel( $fd_phone ) ); ?>"><?php echo fd_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php echo esc_html( $fd_phone ); ?></a></li>
			<?php endif; ?>
			<?php if ( $fd_email ) : ?>
				<li class="hide-sm"><a href="<?php echo esc_url( 'mailto:' . $fd_email ); ?>"><?php echo fd_icon( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php echo esc_html( $fd_email ); ?></a></li>
			<?php endif; ?>
			<?php if ( fd_opt( 'hours' ) ) : ?>
				<li class="hide-md"><?php echo fd_icon( 'clock' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php echo esc_html( fd_opt( 'hours' ) ); ?></li>
			<?php endif; ?>
		</ul>
		<div class="topbar__right">
			<a class="topbar__link hide-sm" href="<?php echo esc_url( fd_template_url( 'template-wholesale.php', 'wholesale' ) ); ?>"><?php esc_html_e( 'Dealer & Bulk Enquiry', 'fibrodreamz' ); ?></a>
			<?php fd_social_links( 'social social--top' ); ?>
		</div>
	</div>
</div>

<header class="site-header" id="site-header">
	<div class="container header__inner">
		<?php fd_brand(); ?>

		<form role="search" method="get" class="header-search" action="<?php echo esc_url( home_url( '/' ) ); ?>" data-live-search>
			<label class="screen-reader-text" for="fd-header-search"><?php esc_html_e( 'Search products', 'fibrodreamz' ); ?></label>
			<input type="search" id="fd-header-search" name="s" placeholder="<?php esc_attr_e( 'Search mattresses, pillows, sofas…', 'fibrodreamz' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>" autocomplete="off">
			<input type="hidden" name="post_type" value="fd_product">
			<button type="submit" aria-label="<?php esc_attr_e( 'Search', 'fibrodreamz' ); ?>"><?php echo fd_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
			<div class="live-results" data-live-results hidden></div>
		</form>

		<div class="header__actions">
			<?php if ( $fd_phone ) : ?>
				<a class="header__call" href="<?php echo esc_url( fd_tel( $fd_phone ) ); ?>">
					<span class="header__call-icon"><?php echo fd_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
					<span class="header__call-text"><small><?php esc_html_e( 'Call us', 'fibrodreamz' ); ?></small><strong><?php echo esc_html( $fd_phone ); ?></strong></span>
				</a>
			<?php endif; ?>
			<?php if ( $fd_wa ) : ?>
				<a class="header__wa" href="<?php echo esc_url( $fd_wa ); ?>" target="_blank" rel="noopener" aria-label="<?php esc_attr_e( 'WhatsApp', 'fibrodreamz' ); ?>" data-track="whatsapp_click"><?php echo fd_icon( 'whatsapp' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
			<?php endif; ?>
			<button class="search-toggle" type="button" aria-label="<?php esc_attr_e( 'Search', 'fibrodreamz' ); ?>" data-search-toggle><?php echo fd_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
			<button class="nav-toggle" type="button" aria-controls="primary-nav" aria-expanded="false" aria-label="<?php esc_attr_e( 'Menu', 'fibrodreamz' ); ?>" data-nav-toggle>
				<span class="nav-toggle__open"><?php echo fd_icon( 'menu' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
				<span class="nav-toggle__close"><?php echo fd_icon( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
			</button>
		</div>
	</div>

	<nav class="main-nav" id="primary-nav" aria-label="<?php esc_attr_e( 'Primary', 'fibrodreamz' ); ?>">
		<div class="container main-nav__inner">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'menu',
					'fallback_cb'    => 'fd_primary_menu_fallback',
					'depth'          => 3,
				)
			);
			?>
			<a class="btn btn--primary btn--sm main-nav__cta" href="<?php echo esc_url( fd_template_url( 'template-contact.php', 'contact' ) ); ?>"><?php esc_html_e( 'Get a Quote', 'fibrodreamz' ); ?></a>
		</div>
	</nav>
</header>

<main id="main" class="site-main">

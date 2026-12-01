<?php
/**
 * Header template for Growify theme.
 *
 * @package Growify
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link" href="#main-content"><?php esc_html_e( 'Skip to content', 'growify' ); ?></a>

<header class="site-header" data-site-header>
	<div class="container header-inner">
		<a class="brand-wordmark" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
			<?php if ( has_custom_logo() ) : ?>
				<?php
				$custom_logo_id = get_theme_mod( 'custom_logo' );
				$logo_url       = wp_get_attachment_image_url( $custom_logo_id, 'full' );
				if ( $logo_url ) :
					?>
					<img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" class="brand-logo-img" />
				<?php endif; ?>
			<?php else : ?>
				<span class="brand-mark" aria-hidden="true"></span>
				<span class="brand-text">GROWIFY</span>
			<?php endif; ?>
		</a>

		<nav class="primary-nav" aria-label="<?php esc_attr_e( 'Primary Navigation', 'growify' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'nav-list',
					'fallback_cb'    => 'growify_primary_menu_fallback',
					'depth'          => 1,
				)
			);
			?>
		</nav>

		<div class="header-actions">
			<a class="btn btn--primary btn--sm" href="<?php echo esc_url( growify_get_page_url( 'contact' ) ); ?>">
				<span><?php esc_html_e( "Let's Talk", 'growify' ); ?></span>
				<svg width="15" height="15" viewBox="0 0 24 24" fill="none" aria-hidden="true">
					<path d="M7 17L17 7M17 7H8M17 7V16" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
				</svg>
			</a>

			<button
				type="button"
				class="menu-toggle"
				aria-expanded="false"
				aria-controls="mobile-nav-drawer"
				aria-label="<?php esc_attr_e( 'Open navigation menu', 'growify' ); ?>"
				data-menu-toggle
			>
				<span class="menu-toggle__line"></span>
				<span class="menu-toggle__line"></span>
			</button>
		</div>
	</div>

	<div class="mobile-drawer" id="mobile-nav-drawer" hidden data-mobile-drawer>
		<div class="mobile-drawer__inner container">
			<nav class="mobile-nav" aria-label="<?php esc_attr_e( 'Mobile Navigation', 'growify' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'mobile-nav-list',
						'fallback_cb'    => 'growify_primary_menu_fallback',
						'depth'          => 1,
					)
				);
				?>
			</nav>

			<div class="mobile-drawer__footer">
				<a class="btn btn--primary btn--block" href="<?php echo esc_url( growify_get_page_url( 'contact' ) ); ?>">
					<?php esc_html_e( "Let's Talk", 'growify' ); ?>
				</a>
				<p class="mobile-drawer__meta">
					<?php esc_html_e( 'Sample Studio Line: hello@growify-agency.example', 'growify' ); ?>
				</p>
			</div>
		</div>
	</div>
</header>

<main id="main-content" class="site-main">

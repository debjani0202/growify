<?php
/**
 * Footer template for Growify theme.
 *
 * @package Growify
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$footer_services = growify_get_services( 5 );
?>
</main><!-- #main-content -->

<footer class="site-footer">
	<div class="container">
		<div class="footer-grid">
			<div class="footer-brand">
				<a class="brand-wordmark brand-wordmark--light" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<span class="brand-mark" aria-hidden="true"></span>
					<span class="brand-text">GROWIFY</span>
				</a>
				<p class="footer-intro">
					<?php esc_html_e( 'We build digital experiences that move businesses forward — pairing editorial clarity with thoughtful engineering.', 'growify' ); ?>
				</p>
			</div>

			<div class="footer-col">
				<h2 class="footer-heading"><?php esc_html_e( 'Navigation', 'growify' ); ?></h2>
				<?php
				if ( has_nav_menu( 'footer' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'footer',
							'container'      => false,
							'menu_class'     => 'footer-links',
							'depth'          => 1,
						)
					);
				} else {
					?>
					<ul class="footer-links">
						<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'growify' ); ?></a></li>
						<li><a href="<?php echo esc_url( growify_get_page_url( 'about' ) ); ?>"><?php esc_html_e( 'About', 'growify' ); ?></a></li>
						<li><a href="<?php echo esc_url( growify_get_page_url( 'services' ) ); ?>"><?php esc_html_e( 'Services', 'growify' ); ?></a></li>
						<li><a href="<?php echo esc_url( growify_get_page_url( 'work' ) ); ?>"><?php esc_html_e( 'Work', 'growify' ); ?></a></li>
						<li><a href="<?php echo esc_url( growify_get_page_url( 'contact' ) ); ?>"><?php esc_html_e( 'Contact', 'growify' ); ?></a></li>
					</ul>
					<?php
				}
				?>
			</div>

			<div class="footer-col">
				<h2 class="footer-heading"><?php esc_html_e( 'Services', 'growify' ); ?></h2>
				<ul class="footer-links">
					<?php foreach ( $footer_services as $service ) : ?>
						<li>
							<a href="<?php echo esc_url( $service['url'] ); ?>">
								<?php echo esc_html( $service['title'] ); ?>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>

			<div class="footer-col">
				<h2 class="footer-heading"><?php esc_html_e( 'Sample Contact Info', 'growify' ); ?></h2>
				<ul class="footer-contact">
					<li>
						<span class="footer-contact__label"><?php esc_html_e( 'Sample Email', 'growify' ); ?></span>
						<a href="mailto:hello@growify-agency.example">hello@growify-agency.example</a>
					</li>
					<li>
						<span class="footer-contact__label"><?php esc_html_e( 'Sample Phone', 'growify' ); ?></span>
						<a href="tel:+15550148920">+1 (555) 014-8920</a>
					</li>
					<li>
						<span class="footer-contact__label"><?php esc_html_e( 'Sample Studio Address', 'growify' ); ?></span>
						<span><?php esc_html_e( '240 Mercer Street, Suite 4B, New York (Sample)', 'growify' ); ?></span>
					</li>
				</ul>
			</div>
		</div>

		<div class="footer-bottom">
			<p class="footer-copy">
				&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php esc_html_e( 'Growify Digital Agency. Fictional sample brand created for demonstration.', 'growify' ); ?>
			</p>
			<a class="footer-top-link" href="#main-content">
				<?php esc_html_e( 'Back to top', 'growify' ); ?>
				<svg width="14" height="14" viewBox="0 0 24 24" fill="none" aria-hidden="true">
					<path d="M12 19V5M12 5L6 11M12 5L18 11" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
				</svg>
			</a>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>

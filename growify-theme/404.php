<?php
/**
 * 404 Not Found template.
 *
 * @package Growify
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<section class="page-hero">
	<div class="container">
		<span class="eyebrow"><?php esc_html_e( '404 — Page Not Found', 'growify' ); ?></span>
		<h1 class="page-hero__title">
			<?php echo wp_kses_post( __( 'This page seems to have <span class="text-accent">moved.</span>', 'growify' ) ); ?>
		</h1>
		<p class="page-hero__lead">
			<?php esc_html_e( 'Explore our agency work, browse our capabilities, or return to the homepage.', 'growify' ); ?>
		</p>
		<div class="hero__actions" style="margin-top: 2rem;">
			<a class="btn btn--primary btn--lg" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php esc_html_e( 'Return Home', 'growify' ); ?>
			</a>
			<a class="btn btn--outline btn--lg" href="<?php echo esc_url( growify_get_page_url( 'work' ) ); ?>">
				<?php esc_html_e( 'View Work', 'growify' ); ?>
			</a>
		</div>
	</div>
</section>

<?php
get_footer();

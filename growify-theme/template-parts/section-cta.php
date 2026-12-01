<?php
/**
 * Reusable Call-To-Action section.
 *
 * @package Growify
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="section section--cta" aria-labelledby="cta-heading">
	<div class="container">
		<div class="cta-banner" data-reveal>
			<div class="cta-banner__content">
				<span class="eyebrow eyebrow--light"><?php esc_html_e( 'Start Something Bold', 'growify' ); ?></span>
				<h2 id="cta-heading" class="cta-banner__title">
					<?php echo wp_kses_post( __( 'READY TO BUILD<br />SOMETHING GREAT?', 'growify' ) ); ?>
				</h2>
				<p class="cta-banner__copy">
					<?php esc_html_e( 'Tell us what you are building next. We collaborate with ambitious teams to craft clear, enduring digital work.', 'growify' ); ?>
				</p>
			</div>
			<div class="cta-banner__action">
				<a class="btn btn--primary btn--lg" href="<?php echo esc_url( growify_get_page_url( 'contact' ) ); ?>">
					<span><?php esc_html_e( 'Start a Project', 'growify' ); ?></span>
					<svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
						<path d="M5 12H19M19 12L13 6M19 12L13 18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
				</a>
			</div>
		</div>
	</div>
</section>

<?php
/**
 * Contact page template (auto-matched for slug 'contact').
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
		<span class="eyebrow"><?php esc_html_e( 'Start a Conversation', 'growify' ); ?></span>
		<h1 class="page-hero__title">
			<?php echo wp_kses_post( __( 'Let’s talk about your <span class="text-accent">next project.</span>', 'growify' ) ); ?>
		</h1>
		<p class="page-hero__lead">
			<?php esc_html_e( 'Share a few details about your goals, timeline, and required services. Every submission is validated server-side and stored securely inside WordPress.', 'growify' ); ?>
		</p>
	</div>
</section>

<section class="section">
	<div class="container">
		<div class="contact-layout">
			<aside class="contact-sidebar" data-reveal>
				<div class="contact-info-card">
					<span class="sample-label"><?php esc_html_e( 'Sample Studio Details', 'growify' ); ?></span>
					<h2><?php esc_html_e( 'Direct Channels', 'growify' ); ?></h2>
					<p class="muted-copy">
						<?php esc_html_e( 'The details below are sample placeholder agency contact records for demonstration.', 'growify' ); ?>
					</p>

					<dl class="contact-details-list">
						<div>
							<dt><?php esc_html_e( 'Sample Email', 'growify' ); ?></dt>
							<dd><a href="mailto:hello@growify-agency.example">hello@growify-agency.example</a></dd>
						</div>
						<div>
							<dt><?php esc_html_e( 'Sample Phone', 'growify' ); ?></dt>
							<dd><a href="tel:+15550148920">+1 (555) 014-8920</a></dd>
						</div>
						<div>
							<dt><?php esc_html_e( 'Sample Office', 'growify' ); ?></dt>
							<dd><?php esc_html_e( '240 Mercer Street, Suite 4B, New York (Sample Address)', 'growify' ); ?></dd>
						</div>
						<div>
							<dt><?php esc_html_e( 'Studio Hours', 'growify' ); ?></dt>
							<dd><?php esc_html_e( 'Mon – Fri, 9:00 AM – 6:00 PM', 'growify' ); ?></dd>
						</div>
					</dl>
				</div>
			</aside>

			<div class="contact-main" data-reveal>
				<?php get_template_part( 'template-parts/contact-form' ); ?>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();

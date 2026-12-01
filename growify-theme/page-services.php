<?php
/**
 * Services page template (auto-matched for slug 'services').
 *
 * @package Growify
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$services = growify_get_services( 10 );
?>

<section class="page-hero">
	<div class="container">
		<span class="eyebrow"><?php esc_html_e( 'Our Capabilities', 'growify' ); ?></span>
		<h1 class="page-hero__title">
			<?php echo wp_kses_post( __( 'Five disciplines built to move your <span class="text-accent">business</span> forward.', 'growify' ) ); ?>
		</h1>
		<p class="page-hero__lead">
			<?php esc_html_e( 'Every service is managed dynamically through our WordPress Services post type and tailored around clear outcomes.', 'growify' ); ?>
		</p>
	</div>
</section>

<section class="section">
	<div class="container">
		<div class="services-list">
			<?php foreach ( $services as $service ) : ?>
				<?php
				$slug_anchor  = sanitize_title( $service['title'] );
				$deliverables = array_filter( array_map( 'trim', explode( ',', $service['deliverables'] ) ) );
				?>
				<article id="<?php echo esc_attr( $slug_anchor ); ?>" class="service-row" data-reveal>
					<div class="service-row__left">
						<span class="service-row__num"><?php echo esc_html( $service['number'] ); ?></span>
						<span class="service-row__icon">
							<?php echo growify_get_service_icon_svg( $service['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</span>
					</div>

					<div class="service-row__main">
						<h2 class="service-row__title">
							<a href="<?php echo esc_url( $service['url'] ); ?>"><?php echo esc_html( $service['title'] ); ?></a>
						</h2>
						<p class="service-row__desc"><?php echo esc_html( $service['description'] ); ?></p>

						<?php if ( ! empty( $deliverables ) ) : ?>
							<ul class="deliverables-tags">
								<?php foreach ( $deliverables as $tag ) : ?>
									<li><?php echo esc_html( $tag ); ?></li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>
					</div>

					<div class="service-row__action">
						<?php if ( ! empty( $service['thumb_url'] ) ) : ?>
							<img class="service-row__thumb" src="<?php echo esc_url( $service['thumb_url'] ); ?>" alt="<?php echo esc_attr( $service['title'] ); ?>" loading="lazy" />
						<?php endif; ?>
						<a class="btn btn--outline btn--sm" href="<?php echo esc_url( $service['url'] ); ?>">
							<span><?php esc_html_e( 'View Details', 'growify' ); ?></span>
							<svg width="15" height="15" viewBox="0 0 24 24" fill="none" aria-hidden="true">
								<path d="M5 12H19M19 12L13 6M19 12L13 18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
							</svg>
						</a>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php get_template_part( 'template-parts/section', 'cta' ); ?>

<?php
get_footer();

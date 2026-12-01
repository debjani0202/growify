<?php
/**
 * Reusable Service Card template part.
 *
 * @package Growify
 * @var array $args Template part arguments containing 'service'.
 */

if ( ! defined( 'ABSPATH' ) || empty( $args['service'] ) ) {
	return;
}

$service = $args['service'];
?>
<article class="service-card" data-reveal>
	<div class="service-card__top">
		<span class="service-card__index"><?php echo esc_html( $service['number'] ); ?></span>
		<span class="service-card__icon">
			<?php echo growify_get_service_icon_svg( $service['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</span>
	</div>
	<h3 class="service-card__title">
		<a href="<?php echo esc_url( $service['url'] ); ?>"><?php echo esc_html( $service['title'] ); ?></a>
	</h3>
	<p class="service-card__desc"><?php echo esc_html( $service['description'] ); ?></p>
	<a class="service-card__link" href="<?php echo esc_url( $service['url'] ); ?>">
		<span><?php esc_html_e( 'Explore capability', 'growify' ); ?></span>
		<svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
			<path d="M5 12H19M19 12L13 6M19 12L13 18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
		</svg>
	</a>
</article>

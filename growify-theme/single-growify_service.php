<?php
/**
 * Single Service detail template.
 *
 * @package Growify
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	$post_id      = get_the_ID();
	$number       = get_post_meta( $post_id, '_growify_service_number', true ) ?: '01';
	$icon         = get_post_meta( $post_id, '_growify_service_icon', true ) ?: 'code';
	$deliverables = get_post_meta( $post_id, '_growify_service_deliverables', true );
	$items        = $deliverables ? array_filter( array_map( 'trim', explode( ',', $deliverables ) ) ) : array();
	?>
	<article <?php post_class( 'service-detail' ); ?>>
		<section class="page-hero">
			<div class="container">
				<a class="back-link" href="<?php echo esc_url( growify_get_page_url( 'services' ) ); ?>">
					<svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
						<path d="M19 12H5M5 12L11 6M5 12L11 18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
					<span><?php esc_html_e( 'All Services', 'growify' ); ?></span>
				</a>

				<div class="service-detail__badge">
					<span><?php echo esc_html( $number ); ?></span>
					<?php echo growify_get_service_icon_svg( $icon ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>

				<h1 class="page-hero__title"><?php the_title(); ?></h1>

				<?php if ( has_excerpt() ) : ?>
					<p class="page-hero__lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
			</div>
		</section>

		<section class="section section--tight-top">
			<div class="container">
				<div class="service-detail-grid">
					<div class="editorial-content" data-reveal>
						<?php if ( has_post_thumbnail() ) : ?>
							<figure class="case-hero-media">
								<?php the_post_thumbnail( 'large' ); ?>
							</figure>
						<?php endif; ?>
						<?php the_content(); ?>
					</div>

					<aside class="service-detail-aside" data-reveal>
						<?php if ( ! empty( $items ) ) : ?>
							<div class="aside-box">
								<h3><?php esc_html_e( 'Included Deliverables', 'growify' ); ?></h3>
								<ul class="aside-checklist">
									<?php foreach ( $items as $item ) : ?>
										<li><?php echo esc_html( $item ); ?></li>
									<?php endforeach; ?>
								</ul>
							</div>
						<?php endif; ?>

						<div class="aside-box aside-box--dark">
							<h3><?php esc_html_e( 'Need this capability?', 'growify' ); ?></h3>
							<p><?php esc_html_e( 'Tell us about your project timeline and objectives.', 'growify' ); ?></p>
							<a class="btn btn--primary btn--block" href="<?php echo esc_url( growify_get_page_url( 'contact' ) ); ?>">
								<?php esc_html_e( 'Discuss This Service', 'growify' ); ?>
							</a>
						</div>
					</aside>
				</div>
			</div>
		</section>
	</article>
	<?php
endwhile;

get_template_part( 'template-parts/section', 'cta' );

get_footer();

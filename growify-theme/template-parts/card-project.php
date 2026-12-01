<?php
/**
 * Reusable Project Card template part.
 *
 * @package Growify
 * @var array $args Template part arguments containing 'project' and optional 'featured'.
 */

if ( ! defined( 'ABSPATH' ) || empty( $args['project'] ) ) {
	return;
}

$project      = $args['project'];
$is_featured  = ! empty( $args['featured'] );
$slugs_string = implode( ' ', array_map( 'sanitize_html_class', (array) $project['category_slugs'] ) );
?>
<article class="project-card <?php echo $is_featured ? 'project-card--featured' : ''; ?>" data-project-categories="<?php echo esc_attr( $slugs_string ); ?>" data-reveal>
	<a class="project-card__media" href="<?php echo esc_url( $project['url'] ); ?>">
		<img
			src="<?php echo esc_url( $project['image_url'] ); ?>"
			alt="<?php echo esc_attr( $project['title'] ); ?>"
			loading="lazy"
		/>
		<span class="project-card__badge"><?php echo esc_html( $project['category_label'] ); ?></span>
	</a>
	<div class="project-card__body">
		<div class="project-card__meta">
			<span><?php echo esc_html( $project['client'] ); ?></span>
			<span><?php echo esc_html( $project['year'] ); ?></span>
		</div>
		<h3 class="project-card__title">
			<a href="<?php echo esc_url( $project['url'] ); ?>"><?php echo esc_html( $project['title'] ); ?></a>
		</h3>
		<p class="project-card__desc"><?php echo esc_html( $project['description'] ); ?></p>
		<a class="text-link" href="<?php echo esc_url( $project['url'] ); ?>">
			<span><?php esc_html_e( 'View Case Study', 'growify' ); ?></span>
			<svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
				<path d="M7 17L17 7M17 7H8M17 7V16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
			</svg>
		</a>
	</div>
</article>

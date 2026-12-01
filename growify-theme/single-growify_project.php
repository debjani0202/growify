<?php
/**
 * Single Project case study template.
 *
 * @package Growify
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$img_base = get_template_directory_uri() . '/assets/images/';

while ( have_posts() ) :
	the_post();
	$post_id        = get_the_ID();
	$terms          = get_the_terms( $post_id, 'project_category' );
	$category_label = ( ! is_wp_error( $terms ) && ! empty( $terms ) ) ? implode( ' / ', wp_list_pluck( $terms, 'name' ) ) : __( 'Case Study', 'growify' );
	$client         = get_post_meta( $post_id, '_growify_project_client', true ) ?: __( 'Sample Client', 'growify' );
	$year           = get_post_meta( $post_id, '_growify_project_year', true ) ?: '2026';
	$scope          = get_post_meta( $post_id, '_growify_project_scope', true ) ?: __( 'Strategy, Design & Engineering', 'growify' );
	$fallback_file  = get_post_meta( $post_id, '_growify_project_fallback_image', true );
	$image_url      = get_the_post_thumbnail_url( $post_id, 'full' ) ?: ( $fallback_file ? $img_base . $fallback_file : $img_base . 'project-nordic.jpg' );
	?>
	<article <?php post_class( 'case-study' ); ?>>
		<section class="page-hero">
			<div class="container">
				<a class="back-link" href="<?php echo esc_url( growify_get_page_url( 'work' ) ); ?>">
					<svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
						<path d="M19 12H5M5 12L11 6M5 12L11 18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
					<span><?php esc_html_e( 'Back to Work', 'growify' ); ?></span>
				</a>

				<span class="eyebrow"><?php echo esc_html( $category_label ); ?></span>
				<h1 class="page-hero__title"><?php the_title(); ?></h1>

				<?php if ( has_excerpt() ) : ?>
					<p class="page-hero__lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>

				<dl class="case-meta-bar">
					<div>
						<dt><?php esc_html_e( 'Client', 'growify' ); ?></dt>
						<dd><?php echo esc_html( $client ); ?></dd>
					</div>
					<div>
						<dt><?php esc_html_e( 'Year', 'growify' ); ?></dt>
						<dd><?php echo esc_html( $year ); ?></dd>
					</div>
					<div>
						<dt><?php esc_html_e( 'Scope', 'growify' ); ?></dt>
						<dd><?php echo esc_html( $scope ); ?></dd>
					</div>
				</dl>
			</div>
		</section>

		<section class="section section--tight-top">
			<div class="container">
				<figure class="case-hero-media" data-reveal>
					<img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" />
				</figure>

				<div class="editorial-content" data-reveal>
					<?php the_content(); ?>
				</div>
			</div>
		</section>
	</article>
	<?php
endwhile;

get_template_part( 'template-parts/section', 'cta' );

get_footer();

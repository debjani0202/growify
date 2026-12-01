<?php
/**
 * Archive template for Growify Projects CPT & Project Categories.
 *
 * @package Growify
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$img_base = get_template_directory_uri() . '/assets/images/';
?>

<section class="page-hero">
	<div class="container">
		<span class="eyebrow"><?php esc_html_e( 'Portfolio Archive', 'growify' ); ?></span>
		<h1 class="page-hero__title">
			<?php
			if ( is_tax( 'project_category' ) ) {
				single_term_title();
			} else {
				esc_html_e( 'Selected Projects', 'growify' );
			}
			?>
		</h1>
		<?php if ( is_tax( 'project_category' ) && term_description() ) : ?>
			<div class="page-hero__lead"><?php echo wp_kses_post( term_description() ); ?></div>
		<?php endif; ?>
	</div>
</section>

<section class="section">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<div class="projects-grid projects-grid--two">
				<?php
				while ( have_posts() ) :
					the_post();
					$post_id       = get_the_ID();
					$terms         = get_the_terms( $post_id, 'project_category' );
					$cat_names     = ( ! is_wp_error( $terms ) && ! empty( $terms ) ) ? wp_list_pluck( $terms, 'name' ) : array( __( 'Digital Product', 'growify' ) );
					$cat_slugs     = ( ! is_wp_error( $terms ) && ! empty( $terms ) ) ? wp_list_pluck( $terms, 'slug' ) : array( 'all' );
					$fallback_file = get_post_meta( $post_id, '_growify_project_fallback_image', true );
					$image_url     = get_the_post_thumbnail_url( $post_id, 'growify-project-card' ) ?: ( $fallback_file ? $img_base . $fallback_file : $img_base . 'project-nordic.jpg' );

					get_template_part(
						'template-parts/card',
						'project',
						array(
							'project' => array(
								'id'             => $post_id,
								'title'          => get_the_title(),
								'description'    => has_excerpt() ? get_the_excerpt() : wp_trim_words( wp_strip_all_tags( get_the_content() ), 22 ),
								'category_label' => implode( ' / ', $cat_names ),
								'category_slugs' => $cat_slugs,
								'image_url'      => $image_url,
								'client'         => get_post_meta( $post_id, '_growify_project_client', true ) ?: __( 'Sample Client', 'growify' ),
								'year'           => get_post_meta( $post_id, '_growify_project_year', true ) ?: '2026',
								'url'            => get_permalink(),
							),
						)
					);
				endwhile;
				?>
			</div>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<p class="muted-copy"><?php esc_html_e( 'No projects found in this category yet.', 'growify' ); ?></p>
		<?php endif; ?>
	</div>
</section>

<?php get_template_part( 'template-parts/section', 'cta' ); ?>

<?php
get_footer();

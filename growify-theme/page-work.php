<?php
/**
 * Portfolio / Work page template (auto-matched for slug 'work').
 *
 * Includes dynamic WordPress taxonomy category filters and lightweight JavaScript
 * category filtering.
 *
 * @package Growify
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$projects = growify_get_projects( 12 );
$terms    = taxonomy_exists( 'project_category' ) ? get_terms(
	array(
		'taxonomy'   => 'project_category',
		'hide_empty' => false,
	)
) : array();

$filter_items = array();
if ( ! is_wp_error( $terms ) && ! empty( $terms ) ) {
	foreach ( $terms as $term ) {
		$filter_items[] = array(
			'slug' => $term->slug,
			'name' => $term->name,
		);
	}
} else {
	$filter_items = array(
		array( 'slug' => 'web-development', 'name' => __( 'Web Development', 'growify' ) ),
		array( 'slug' => 'ui-ux-design', 'name' => __( 'UI/UX Design', 'growify' ) ),
		array( 'slug' => 'branding', 'name' => __( 'Branding', 'growify' ) ),
		array( 'slug' => 'digital-growth', 'name' => __( 'SEO & Growth', 'growify' ) ),
	);
}
?>

<section class="page-hero">
	<div class="container">
		<span class="eyebrow"><?php esc_html_e( 'Portfolio', 'growify' ); ?></span>
		<h1 class="page-hero__title">
			<?php echo wp_kses_post( __( 'Selected work.<br /><span class="text-accent">Real impact.</span>', 'growify' ) ); ?>
		</h1>
		<p class="page-hero__lead">
			<?php esc_html_e( 'Explore our sample case studies across custom WordPress builds, product interfaces, brand identity systems, and growth platforms.', 'growify' ); ?>
		</p>
	</div>
</section>

<section class="section">
	<div class="container">
		<div class="portfolio-filters" role="toolbar" aria-label="<?php esc_attr_e( 'Filter projects by category', 'growify' ); ?>" data-portfolio-filters>
			<button type="button" class="filter-btn is-active" data-filter="all" aria-pressed="true">
				<?php esc_html_e( 'All Work', 'growify' ); ?>
			</button>
			<?php foreach ( $filter_items as $filter ) : ?>
				<button type="button" class="filter-btn" data-filter="<?php echo esc_attr( $filter['slug'] ); ?>" aria-pressed="false">
					<?php echo esc_html( $filter['name'] ); ?>
				</button>
			<?php endforeach; ?>
		</div>

		<div class="projects-grid projects-grid--two" data-portfolio-grid>
			<?php foreach ( $projects as $project ) : ?>
				<?php get_template_part( 'template-parts/card', 'project', array( 'project' => $project ) ); ?>
			<?php endforeach; ?>
		</div>

		<p class="portfolio-empty" hidden data-portfolio-empty>
			<?php esc_html_e( 'No projects matched the selected category.', 'growify' ); ?>
		</p>
	</div>
</section>

<?php get_template_part( 'template-parts/section', 'cta' ); ?>

<?php
get_footer();

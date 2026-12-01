<?php
/**
 * Default Single Post template.
 *
 * @package Growify
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<article <?php post_class(); ?>>
		<section class="page-hero">
			<div class="container">
				<span class="eyebrow"><?php echo esc_html( get_the_date() ); ?></span>
				<h1 class="page-hero__title"><?php the_title(); ?></h1>
			</div>
		</section>

		<section class="section section--tight-top">
			<div class="container">
				<div class="editorial-content" data-reveal>
					<?php if ( has_post_thumbnail() ) : ?>
						<figure class="case-hero-media">
							<?php the_post_thumbnail( 'large' ); ?>
						</figure>
					<?php endif; ?>
					<?php the_content(); ?>
				</div>
			</div>
		</section>
	</article>
	<?php
endwhile;

get_template_part( 'template-parts/section', 'cta' );

get_footer();

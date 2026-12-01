<?php
/**
 * Default Archive template.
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
		<span class="eyebrow"><?php esc_html_e( 'Journal & Archives', 'growify' ); ?></span>
		<h1 class="page-hero__title"><?php the_archive_title(); ?></h1>
		<?php if ( get_the_archive_description() ) : ?>
			<div class="page-hero__lead"><?php the_archive_description(); ?></div>
		<?php endif; ?>
	</div>
</section>

<section class="section">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<div class="archive-list">
				<?php while ( have_posts() ) : ?>
					<?php the_post(); ?>
					<article <?php post_class( 'archive-entry' ); ?> data-reveal>
						<span class="archive-entry__date"><?php echo esc_html( get_the_date() ); ?></span>
						<h2 class="archive-entry__title">
							<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
						</h2>
						<p class="muted-copy"><?php echo esc_html( get_the_excerpt() ); ?></p>
					</article>
				<?php endwhile; ?>
			</div>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<p class="muted-copy"><?php esc_html_e( 'Nothing published in this archive yet.', 'growify' ); ?></p>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();

<?php
/**
 * About page template (auto-matched for slug 'about').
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
		<span class="eyebrow"><?php esc_html_e( 'About Growify', 'growify' ); ?></span>
		<h1 class="page-hero__title">
			<?php echo wp_kses_post( __( 'A digital studio built on <span class="text-accent">clarity</span> and craft.', 'growify' ) ); ?>
		</h1>
		<p class="page-hero__lead">
			<?php esc_html_e( 'Growify is a fictional independent creative and engineering agency demonstrating bespoke WordPress architecture, thoughtful typography, and measurable digital strategy.', 'growify' ); ?>
		</p>
	</div>
</section>

<section class="section section--story">
	<div class="container">
		<div class="story-grid" data-reveal>
			<div class="story-grid__media">
				<img
					src="<?php echo esc_url( $img_base . 'about-studio.jpg' ); ?>"
					alt="<?php esc_attr_e( 'Growify studio team collaborating around an oak desk with wireframes', 'growify' ); ?>"
				/>
			</div>
			<div class="story-grid__content">
				<span class="eyebrow"><?php esc_html_e( 'Agency Story', 'growify' ); ?></span>
				<h2 class="section-title"><?php esc_html_e( 'Where editorial restraint meets dependable engineering.', 'growify' ); ?></h2>
				<p class="muted-copy">
					<?php esc_html_e( 'Too many agency websites force a trade-off between expressive design and clean technical foundations. Growify was conceived to bridge both worlds—pairing warm editorial layouts with disciplined WordPress theme and plugin engineering.', 'growify' ); ?>
				</p>
				<p class="muted-copy">
					<?php esc_html_e( 'From initial discovery through custom post types, secure database handling, and responsive verification, every piece of the stack is intentionally built for real-world editors and visitors.', 'growify' ); ?>
				</p>
			</div>
		</div>
	</div>
</section>

<section class="section section--stone">
	<div class="container">
		<div class="mission-grid">
			<article class="mission-card" data-reveal>
				<span class="eyebrow"><?php esc_html_e( 'Our Mission', 'growify' ); ?></span>
				<h2 class="mission-card__title"><?php esc_html_e( 'Help ambitious businesses earn trust in the first five seconds.', 'growify' ); ?></h2>
				<p class="muted-copy">
					<?php esc_html_e( 'We strip away visual noise, focus every page around user comprehension, and deliver websites that internal teams feel proud to share and effortless to manage.', 'growify' ); ?>
				</p>
			</article>

			<article class="mission-card" data-reveal>
				<span class="eyebrow"><?php esc_html_e( 'Our Vision', 'growify' ); ?></span>
				<h2 class="mission-card__title"><?php esc_html_e( 'Digital products that age with grace instead of chasing trends.', 'growify' ); ?></h2>
				<p class="muted-copy">
					<?php esc_html_e( 'Strong typographic hierarchy, semantic HTML, and modular PHP architecture outlast fleeting visual gimmicks and adapt smoothly as organizations grow.', 'growify' ); ?>
				</p>
			</article>
		</div>
	</div>
</section>

<section class="section">
	<div class="container">
		<div class="section-head" data-reveal>
			<span class="eyebrow"><?php esc_html_e( 'Core Values & Approach', 'growify' ); ?></span>
			<h2 class="section-title"><?php esc_html_e( 'Principles that guide every deliverable.', 'growify' ); ?></h2>
		</div>

		<div class="values-grid">
			<article class="value-item" data-reveal>
				<span class="value-item__num">01</span>
				<h3><?php esc_html_e( 'Editorial Precision', 'growify' ); ?></h3>
				<p><?php esc_html_e( 'Every headline, margin, and separator earns its place on the canvas.', 'growify' ); ?></p>
			</article>
			<article class="value-item" data-reveal>
				<span class="value-item__num">02</span>
				<h3><?php esc_html_e( 'Honest Engineering', 'growify' ); ?></h3>
				<p><?php esc_html_e( 'Clean WordPress hooks, strict escaping, and zero bloated plugin dependencies.', 'growify' ); ?></p>
			</article>
			<article class="value-item" data-reveal>
				<span class="value-item__num">03</span>
				<h3><?php esc_html_e( 'Accessible by Default', 'growify' ); ?></h3>
				<p><?php esc_html_e( 'Keyboard navigation, legible contrast, and responsive structure on every screen.', 'growify' ); ?></p>
			</article>
			<article class="value-item" data-reveal>
				<span class="value-item__num">04</span>
				<h3><?php esc_html_e( 'Collaborative Rhythm', 'growify' ); ?></h3>
				<p><?php esc_html_e( 'Transparent milestones from Discover and Design through Develop and Deliver.', 'growify' ); ?></p>
			</article>
		</div>
	</div>
</section>

<section class="section section--dark">
	<div class="container">
		<div class="section-head section-head--split" data-reveal>
			<div>
				<span class="eyebrow eyebrow--light"><?php esc_html_e( 'Fictional Sample Team', 'growify' ); ?></span>
				<h2 class="section-title section-title--light"><?php esc_html_e( 'The minds behind the studio.', 'growify' ); ?></h2>
			</div>
			<p class="muted-on-dark section-head__aside">
				<?php esc_html_e( 'Sample fictional leadership profiles illustrating Growify’s multidisciplinary agency structure.', 'growify' ); ?>
			</p>
		</div>

		<div class="team-grid">
			<article class="team-card" data-reveal>
				<div class="team-card__monogram" aria-hidden="true">AR</div>
				<span class="sample-label sample-label--dark"><?php esc_html_e( 'Sample Profile', 'growify' ); ?></span>
				<h3 class="team-card__name"><?php esc_html_e( 'Ananya Rao', 'growify' ); ?></h3>
				<p class="team-card__role"><?php esc_html_e( 'Creative Director & Design Lead', 'growify' ); ?></p>
				<p class="team-card__bio"><?php esc_html_e( 'Directs visual identity systems, editorial grid architecture, and multi-platform UI/UX direction.', 'growify' ); ?></p>
			</article>

			<article class="team-card" data-reveal>
				<div class="team-card__monogram" aria-hidden="true">DK</div>
				<span class="sample-label sample-label--dark"><?php esc_html_e( 'Sample Profile', 'growify' ); ?></span>
				<h3 class="team-card__name"><?php esc_html_e( 'Daniel Mercer', 'growify' ); ?></h3>
				<p class="team-card__role"><?php esc_html_e( 'Principal WordPress Engineer', 'growify' ); ?></p>
				<p class="team-card__bio"><?php esc_html_e( 'Leads custom theme development, plugin security, database integration, and Core Web Vitals tuning.', 'growify' ); ?></p>
			</article>

			<article class="team-card" data-reveal>
				<div class="team-card__monogram" aria-hidden="true">SL</div>
				<span class="sample-label sample-label--dark"><?php esc_html_e( 'Sample Profile', 'growify' ); ?></span>
				<h3 class="team-card__name"><?php esc_html_e( 'Sofia Lind', 'growify' ); ?></h3>
				<p class="team-card__role"><?php esc_html_e( 'Head of Growth & SEO Strategy', 'growify' ); ?></p>
				<p class="team-card__bio"><?php esc_html_e( 'Connects technical search structure with content frameworks and conversion-focused digital campaigns.', 'growify' ); ?></p>
			</article>
		</div>
	</div>
</section>

<?php get_template_part( 'template-parts/section', 'cta' ); ?>

<?php
get_footer();

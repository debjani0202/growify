<?php
/**
 * Front Page template for Growify digital agency.
 *
 * Implements the 10-section editorial homepage with dynamic WordPress CPT integration
 * for Services and Portfolio Projects.
 *
 * @package Growify
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$img_base = get_template_directory_uri() . '/assets/images/';
$services = growify_get_services( 5 );
$projects = growify_get_projects( 4 );
?>

<!-- SECTION 2: HERO -->
<section class="hero" aria-labelledby="hero-title">
	<div class="container">
		<div class="hero__grid">
			<div class="hero__content">
				<span class="eyebrow">
					<span class="eyebrow__dot" aria-hidden="true"></span>
					<?php esc_html_e( 'Digital Growth & Creative Agency', 'growify' ); ?>
				</span>

				<h1 id="hero-title" class="hero__title">
					<?php echo wp_kses_post( __( 'WE TURN<br />BOLD IDEAS<br />INTO DIGITAL<br /><span class="text-accent">EXPERIENCES.</span>', 'growify' ) ); ?>
				</h1>

				<p class="hero__subtitle">
					<?php esc_html_e( 'We help ambitious brands grow through thoughtful design, powerful websites and digital experiences that make a difference.', 'growify' ); ?>
				</p>

				<div class="hero__actions">
					<a class="btn btn--primary btn--lg" href="<?php echo esc_url( growify_get_page_url( 'work' ) ); ?>">
						<span><?php esc_html_e( 'Explore Our Work', 'growify' ); ?></span>
						<svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
							<path d="M5 12H19M19 12L13 6M19 12L13 18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
						</svg>
					</a>
					<a class="btn btn--outline btn--lg" href="<?php echo esc_url( growify_get_page_url( 'contact' ) ); ?>">
						<span><?php esc_html_e( "Let's Talk", 'growify' ); ?></span>
					</a>
				</div>
			</div>

			<div class="hero__visual">
				<figure class="hero__frame">
					<img
						src="<?php echo esc_url( $img_base . 'hero-studio.jpg' ); ?>"
						alt="<?php esc_attr_e( 'Minimalist Growify creative studio workstation in natural light', 'growify' ); ?>"
					/>
				</figure>
				<div class="hero__caption-bar">
					<span><?php esc_html_e( 'Strategy', 'growify' ); ?></span>
					<span class="sep" aria-hidden="true">/</span>
					<span><?php esc_html_e( 'UI/UX Design', 'growify' ); ?></span>
					<span class="sep" aria-hidden="true">/</span>
					<span><?php esc_html_e( 'WordPress Engineering', 'growify' ); ?></span>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- SECTION 3: TRUST / INTRODUCTION -->
<section class="section section--intro" aria-labelledby="intro-heading">
	<div class="container">
		<div class="intro-grid" data-reveal>
			<div class="intro-grid__left">
				<span class="eyebrow"><?php esc_html_e( 'Our Philosophy', 'growify' ); ?></span>
				<h2 id="intro-heading" class="section-title section-title--lg">
					<?php esc_html_e( 'Good design gets attention. Great digital experiences create growth.', 'growify' ); ?>
				</h2>
			</div>
			<div class="intro-grid__right">
				<p class="lead-copy">
					<?php esc_html_e( 'Growify is an independent creative and engineering practice. We combine sharp editorial aesthetics with clean, maintainable WordPress code so growing companies look unmistakable and move faster online.', 'growify' ); ?>
				</p>
				<div class="capability-pills" aria-label="<?php esc_attr_e( 'Core agency disciplines', 'growify' ); ?>">
					<div class="capability-item">
						<span class="capability-item__code">01</span>
						<span class="capability-item__text"><?php esc_html_e( 'Custom WordPress Architecture', 'growify' ); ?></span>
					</div>
					<div class="capability-item">
						<span class="capability-item__code">02</span>
						<span class="capability-item__text"><?php esc_html_e( 'Editorial Interface Systems', 'growify' ); ?></span>
					</div>
					<div class="capability-item">
						<span class="capability-item__code">03</span>
						<span class="capability-item__text"><?php esc_html_e( 'Technical Search Foundations', 'growify' ); ?></span>
					</div>
					<div class="capability-item">
						<span class="capability-item__code">04</span>
						<span class="capability-item__text"><?php esc_html_e( 'Brand & Campaign Craft', 'growify' ); ?></span>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- SECTION 4: SERVICES -->
<section class="section section--dark" aria-labelledby="services-heading">
	<div class="container">
		<div class="section-head section-head--split" data-reveal>
			<div>
				<span class="eyebrow eyebrow--light"><?php esc_html_e( 'Capabilities', 'growify' ); ?></span>
				<h2 id="services-heading" class="section-title section-title--light">
					<?php esc_html_e( 'What we do best.', 'growify' ); ?>
				</h2>
			</div>
			<div class="section-head__aside">
				<p class="muted-on-dark">
					<?php esc_html_e( 'Five focused disciplines managed cleanly through custom WordPress services, working together under one studio roof.', 'growify' ); ?>
				</p>
				<a class="text-link text-link--light" href="<?php echo esc_url( growify_get_page_url( 'services' ) ); ?>">
					<span><?php esc_html_e( 'View All Services', 'growify' ); ?></span>
					<svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
						<path d="M5 12H19M19 12L13 6M19 12L13 18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
				</a>
			</div>
		</div>

		<div class="services-grid">
			<?php foreach ( $services as $service ) : ?>
				<?php get_template_part( 'template-parts/card', 'service', array( 'service' => $service ) ); ?>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- SECTION 5: FEATURED PROJECTS -->
<section class="section section--work" aria-labelledby="work-heading">
	<div class="container">
		<div class="section-head section-head--split" data-reveal>
			<div>
				<span class="eyebrow"><?php esc_html_e( 'Featured Portfolio', 'growify' ); ?></span>
				<h2 id="work-heading" class="section-title">
					<?php esc_html_e( 'Selected work. Real impact.', 'growify' ); ?>
				</h2>
			</div>
			<div class="section-head__aside">
				<p class="muted-copy">
					<?php esc_html_e( 'Illustrative case studies crafted for web engineering, product design, brand systems, and organic growth.', 'growify' ); ?>
				</p>
				<a class="text-link" href="<?php echo esc_url( growify_get_page_url( 'work' ) ); ?>">
					<span><?php esc_html_e( 'Explore All Projects', 'growify' ); ?></span>
					<svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
						<path d="M5 12H19M19 12L13 6M19 12L13 18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
				</a>
			</div>
		</div>

		<div class="projects-grid projects-grid--editorial">
			<?php foreach ( $projects as $index => $project ) : ?>
				<?php
				get_template_part(
					'template-parts/card',
					'project',
					array(
						'project'  => $project,
						'featured' => ( 0 === $index ),
					)
				);
				?>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- SECTION 6: WHY CHOOSE US -->
<section class="section section--stone" aria-labelledby="why-heading">
	<div class="container">
		<div class="why-layout">
			<div class="why-layout__header" data-reveal>
				<span class="eyebrow"><?php esc_html_e( 'Why Choose Growify', 'growify' ); ?></span>
				<h2 id="why-heading" class="section-title">
					<?php esc_html_e( 'Built with intent from brief to launch.', 'growify' ); ?>
				</h2>
				<p class="muted-copy">
					<?php esc_html_e( 'We skip bloated templates and guesswork. Every engagement is structured around clear thinking, deliberate aesthetics, and dependable engineering.', 'growify' ); ?>
				</p>
			</div>

			<div class="pillars-grid">
				<article class="pillar-card" data-reveal>
					<span class="pillar-card__num">01</span>
					<h3 class="pillar-card__title"><?php esc_html_e( 'Strategy first.', 'growify' ); ?></h3>
					<p class="pillar-card__copy"><?php esc_html_e( 'Before designing a single screen, we align on audience intent, positioning, and the business action each page should serve.', 'growify' ); ?></p>
				</article>

				<article class="pillar-card" data-reveal>
					<span class="pillar-card__num">02</span>
					<h3 class="pillar-card__title"><?php esc_html_e( 'Design with purpose.', 'growify' ); ?></h3>
					<p class="pillar-card__copy"><?php esc_html_e( 'Hierarchy, typography, and whitespace work together so visitors immediately understand what you offer and why it matters.', 'growify' ); ?></p>
				</article>

				<article class="pillar-card" data-reveal>
					<span class="pillar-card__num">03</span>
					<h3 class="pillar-card__title"><?php esc_html_e( 'Development with quality.', 'growify' ); ?></h3>
					<p class="pillar-card__copy"><?php esc_html_e( 'Semantic HTML, modular PHP templates, and secure WordPress custom post types keep your site fast, accessible, and easy to maintain.', 'growify' ); ?></p>
				</article>

				<article class="pillar-card" data-reveal>
					<span class="pillar-card__num">04</span>
					<h3 class="pillar-card__title"><?php esc_html_e( 'Continuous improvement.', 'growify' ); ?></h3>
					<p class="pillar-card__copy"><?php esc_html_e( 'Launch is the starting line. We refine content flows, search structure, and conversion pathways as your business evolves.', 'growify' ); ?></p>
				</article>
			</div>
		</div>
	</div>
</section>

<!-- SECTION 7: PROCESS -->
<section class="section section--dark" aria-labelledby="process-heading">
	<div class="container">
		<div class="section-head" data-reveal>
			<span class="eyebrow eyebrow--light"><?php esc_html_e( 'How We Work', 'growify' ); ?></span>
			<h2 id="process-heading" class="section-title section-title--light">
				<?php esc_html_e( 'A clear four-stage delivery rhythm.', 'growify' ); ?>
			</h2>
		</div>

		<ol class="process-timeline">
			<li class="process-step" data-reveal>
				<div class="process-step__top">
					<span class="process-step__num">01</span>
					<span class="process-step__line" aria-hidden="true"></span>
				</div>
				<h3 class="process-step__title"><?php esc_html_e( 'Discover', 'growify' ); ?></h3>
				<p class="process-step__copy"><?php esc_html_e( 'Stakeholder interviews, competitive mapping, and technical scoping to define a sharp project roadmap.', 'growify' ); ?></p>
			</li>

			<li class="process-step" data-reveal>
				<div class="process-step__top">
					<span class="process-step__num">02</span>
					<span class="process-step__line" aria-hidden="true"></span>
				</div>
				<h3 class="process-step__title"><?php esc_html_e( 'Design', 'growify' ); ?></h3>
				<p class="process-step__copy"><?php esc_html_e( 'Editorial layouts, responsive component systems, and visual art direction crafted around clarity.', 'growify' ); ?></p>
			</li>

			<li class="process-step" data-reveal>
				<div class="process-step__top">
					<span class="process-step__num">03</span>
					<span class="process-step__line" aria-hidden="true"></span>
				</div>
				<h3 class="process-step__title"><?php esc_html_e( 'Develop', 'growify' ); ?></h3>
				<p class="process-step__copy"><?php esc_html_e( 'Custom WordPress theme templates, secure plugin logic, responsive CSS, and progressive enhancement.', 'growify' ); ?></p>
			</li>

			<li class="process-step" data-reveal>
				<div class="process-step__top">
					<span class="process-step__num">04</span>
					<span class="process-step__line" aria-hidden="true"></span>
				</div>
				<h3 class="process-step__title"><?php esc_html_e( 'Deliver', 'growify' ); ?></h3>
				<p class="process-step__copy"><?php esc_html_e( 'Cross-device QA, accessibility verification, editor training, and smooth deployment into production.', 'growify' ); ?></p>
			</li>
		</ol>
	</div>
</section>

<!-- SECTION 8: TESTIMONIALS -->
<section class="section section--testimonials" aria-labelledby="testimonials-heading">
	<div class="container">
		<div class="section-head section-head--split" data-reveal>
			<div>
				<span class="eyebrow"><?php esc_html_e( 'Fictional Sample Testimonials', 'growify' ); ?></span>
				<h2 id="testimonials-heading" class="section-title">
					<?php esc_html_e( 'Words from sample partners.', 'growify' ); ?>
				</h2>
			</div>
			<p class="muted-copy section-head__aside">
				<?php esc_html_e( 'Note: The endorsements below are fictional sample testimonials created for portfolio demonstration.', 'growify' ); ?>
			</p>
		</div>

		<div class="testimonials-grid">
			<blockquote class="testimonial-card" data-reveal>
				<span class="sample-label"><?php esc_html_e( 'Fictional Sample Review', 'growify' ); ?></span>
				<p class="testimonial-card__quote">
					<?php esc_html_e( '“Growify turned our sprawling product story into a calm, authoritative WordPress platform our marketing team can actually update without breaking layouts.”', 'growify' ); ?>
				</p>
				<footer class="testimonial-card__author">
					<strong><?php esc_html_e( 'Elena Vance (Sample)', 'growify' ); ?></strong>
					<span><?php esc_html_e( 'Brand Director, Nordic Living Studio', 'growify' ); ?></span>
				</footer>
			</blockquote>

			<blockquote class="testimonial-card" data-reveal>
				<span class="sample-label"><?php esc_html_e( 'Fictional Sample Review', 'growify' ); ?></span>
				<p class="testimonial-card__quote">
					<?php esc_html_e( '“Their UI architecture gave our treasury dashboard real breathing room. Every engineering handoff was clean, documented, and genuinely collaborative.”', 'growify' ); ?>
				</p>
				<footer class="testimonial-card__author">
					<strong><?php esc_html_e( 'Marcus Chen (Sample)', 'growify' ); ?></strong>
					<span><?php esc_html_e( 'VP of Product, Kinetix Financial', 'growify' ); ?></span>
				</footer>
			</blockquote>

			<blockquote class="testimonial-card" data-reveal>
				<span class="sample-label"><?php esc_html_e( 'Fictional Sample Review', 'growify' ); ?></span>
				<p class="testimonial-card__quote">
					<?php esc_html_e( '“From brand stationery to technical search structure, Growify kept our voice consistent and focused on turning visitors into qualified conversations.”', 'growify' ); ?>
				</p>
				<footer class="testimonial-card__author">
					<strong><?php esc_html_e( 'Sora Lindqvist (Sample)', 'growify' ); ?></strong>
					<span><?php esc_html_e( 'Founder, Atelier Verve', 'growify' ); ?></span>
				</footer>
			</blockquote>
		</div>
	</div>
</section>

<!-- SECTION 9: CTA -->
<?php get_template_part( 'template-parts/section', 'cta' ); ?>

<?php
get_footer();

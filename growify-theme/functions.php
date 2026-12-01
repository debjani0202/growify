<?php
/**
 * Growify theme functions, asset enqueueing, navigation registration, and presentation helpers.
 *
 * Note: Business logic (custom post types, taxonomies, and contact enquiry storage)
 * intentionally resides in the Growify Core plugin to preserve WordPress separation of concerns.
 *
 * @package Growify
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'GROWIFY_THEME_VERSION', '1.0.0' );

/**
 * Configure theme supports and navigation locations.
 *
 * @return void
 */
function growify_theme_setup() {
	load_theme_textdomain( 'growify', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 60,
			'width'       => 200,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	add_image_size( 'growify-project-card', 1000, 750, true );
	add_image_size( 'growify-hero', 1440, 900, true );

	register_nav_menus(
		array(
			'primary' => __( 'Primary Navigation', 'growify' ),
			'footer'  => __( 'Footer Navigation', 'growify' ),
		)
	);
}
add_action( 'after_setup_theme', 'growify_theme_setup' );

/**
 * Enqueue Google Fonts (Manrope), main editorial stylesheet, and lightweight JavaScript.
 *
 * @return void
 */
function growify_enqueue_assets() {
	wp_enqueue_style(
		'growify-fonts',
		'https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'growify-style',
		get_stylesheet_uri(),
		array(),
		GROWIFY_THEME_VERSION
	);

	wp_enqueue_style(
		'growify-main',
		get_template_directory_uri() . '/assets/css/main.css',
		array( 'growify-fonts', 'growify-style' ),
		GROWIFY_THEME_VERSION
	);

	wp_enqueue_script(
		'growify-main',
		get_template_directory_uri() . '/assets/js/main.js',
		array(),
		GROWIFY_THEME_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'growify_enqueue_assets' );

/**
 * Resolve page URL safely by slug with fallback to home_url.
 *
 * @param string $slug Page slug.
 * @return string
 */
function growify_get_page_url( $slug ) {
	$slug = sanitize_title( $slug );
	if ( 'home' === $slug || '' === $slug ) {
		return home_url( '/' );
	}

	$page = get_page_by_path( $slug );
	if ( $page instanceof WP_Post ) {
		return get_permalink( $page );
	}

	return home_url( '/' . $slug . '/' );
}

/**
 * Render fallback primary menu when no menu is assigned in Appearance -> Menus.
 *
 * @return void
 */
function growify_primary_menu_fallback() {
	$items = array(
		array(
			'label' => __( 'Home', 'growify' ),
			'url'   => home_url( '/' ),
			'match' => is_front_page(),
		),
		array(
			'label' => __( 'About', 'growify' ),
			'url'   => growify_get_page_url( 'about' ),
			'match' => is_page( 'about' ),
		),
		array(
			'label' => __( 'Services', 'growify' ),
			'url'   => growify_get_page_url( 'services' ),
			'match' => is_page( 'services' ) || is_singular( 'growify_service' ),
		),
		array(
			'label' => __( 'Work', 'growify' ),
			'url'   => growify_get_page_url( 'work' ),
			'match' => is_page( 'work' ) || is_post_type_archive( 'growify_project' ) || is_singular( 'growify_project' ) || is_tax( 'project_category' ),
		),
		array(
			'label' => __( 'Contact', 'growify' ),
			'url'   => growify_get_page_url( 'contact' ),
			'match' => is_page( 'contact' ),
		),
	);

	echo '<ul class="nav-list">';
	foreach ( $items as $item ) {
		$current_class = $item['match'] ? ' class="current-menu-item"' : '';
		printf(
			'<li%1$s><a href="%2$s">%3$s</a></li>',
			$current_class, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			esc_url( $item['url'] ),
			esc_html( $item['label'] )
		);
	}
	echo '</ul>';
}

/**
 * Return crisp editorial SVG markup for a service icon key.
 *
 * @param string $icon_key Icon identifier (code, layout, search, brand, megaphone).
 * @return string
 */
function growify_get_service_icon_svg( $icon_key ) {
	$icons = array(
		'code'      => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M8 9L4 12L8 15M16 9L20 12L16 15M13 6L11 18" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>',
		'layout'    => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2" stroke="currentColor" stroke-width="1.6"/><path d="M3 9H21M9 9V20" stroke="currentColor" stroke-width="1.6"/></svg>',
		'search'    => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="11" cy="11" r="6.5" stroke="currentColor" stroke-width="1.6"/><path d="M16 16L20.5 20.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/><path d="M8.5 11.5L10.5 9.5L12 11L14 9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>',
		'brand'     => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 3L14.8 8.7L21 9.6L16.5 14L17.6 20.2L12 17.3L6.4 20.2L7.5 14L3 9.6L9.2 8.7L12 3Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/></svg>',
		'megaphone' => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 13V10C4 9.44772 4.44772 9 5 9H9L17 5V18L9 14H5C4.44772 14 4 13.5523 4 13Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="M8 14L9.5 19" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/><path d="M20 9.5C20.8 10.5 20.8 12.5 20 13.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>',
	);

	return isset( $icons[ $icon_key ] ) ? $icons[ $icon_key ] : $icons['code'];
}

/**
 * Retrieve structured services from WordPress CPT with graceful editorial defaults.
 *
 * @param int $limit Maximum number of services to return.
 * @return array<int, array<string, string>>
 */
function growify_get_services( $limit = 5 ) {
	$query = new WP_Query(
		array(
			'post_type'      => 'growify_service',
			'posts_per_page' => absint( $limit ),
			'orderby'        => 'menu_order',
			'order'          => 'ASC',
			'post_status'    => 'publish',
		)
	);

	$items = array();
	if ( $query->have_posts() ) {
		$index = 1;
		while ( $query->have_posts() ) {
			$query->the_post();
			$post_id      = get_the_ID();
			$number       = get_post_meta( $post_id, '_growify_service_number', true );
			$icon         = get_post_meta( $post_id, '_growify_service_icon', true );
			$deliverables = get_post_meta( $post_id, '_growify_service_deliverables', true );

			$items[] = array(
				'id'           => (string) $post_id,
				'number'       => $number ? $number : str_pad( (string) $index, 2, '0', STR_PAD_LEFT ),
				'title'        => get_the_title(),
				'description'  => has_excerpt() ? get_the_excerpt() : wp_trim_words( wp_strip_all_tags( get_the_content() ), 22 ),
				'icon'         => $icon ? $icon : 'code',
				'deliverables' => $deliverables ? $deliverables : '',
				'url'          => get_permalink(),
				'thumb_url'    => get_the_post_thumbnail_url( $post_id, 'large' ) ?: '',
			);
			$index++;
		}
		wp_reset_postdata();
		return $items;
	}

	// Built-in editorial fallback if plugin CPT entries have not been seeded yet.
	$services_url = growify_get_page_url( 'services' );
	return array(
		array(
			'id'           => '0',
			'number'       => '01',
			'title'        => __( 'Web Development', 'growify' ),
			'description'  => __( 'Bespoke WordPress themes, clean PHP architecture, and fast semantic frontends built for long-term maintainability.', 'growify' ),
			'icon'         => 'code',
			'deliverables' => __( 'Custom WordPress Themes, Plugin Architecture, Performance Engineering', 'growify' ),
			'url'          => $services_url . '#web-development',
			'thumb_url'    => '',
		),
		array(
			'id'           => '0',
			'number'       => '02',
			'title'        => __( 'UI/UX Design', 'growify' ),
			'description'  => __( 'Editorial visual systems, wireframes, and interactive prototypes grounded in user clarity and purposeful hierarchy.', 'growify' ),
			'icon'         => 'layout',
			'deliverables' => __( 'Information Architecture, Design Systems, Responsive Interfaces', 'growify' ),
			'url'          => $services_url . '#ui-ux-design',
			'thumb_url'    => '',
		),
		array(
			'id'           => '0',
			'number'       => '03',
			'title'        => __( 'SEO & Growth', 'growify' ),
			'description'  => __( 'Technical search foundations, structured schema, and content velocity engineered to capture high-intent organic demand.', 'growify' ),
			'icon'         => 'search',
			'deliverables' => __( 'Technical SEO Audits, Content Architecture, Conversion Funnels', 'growify' ),
			'url'          => $services_url . '#seo-growth',
			'thumb_url'    => '',
		),
		array(
			'id'           => '0',
			'number'       => '04',
			'title'        => __( 'Brand Identity', 'growify' ),
			'description'  => __( 'Cohesive visual identities, verbal tone, and design languages that distinguish ambitious companies in crowded markets.', 'growify' ),
			'icon'         => 'brand',
			'deliverables' => __( 'Brand Positioning, Visual Identity Systems, Brand Guidelines', 'growify' ),
			'url'          => $services_url . '#brand-identity',
			'thumb_url'    => '',
		),
		array(
			'id'           => '0',
			'number'       => '05',
			'title'        => __( 'Digital Marketing', 'growify' ),
			'description'  => __( 'Targeted campaign architecture, landing experiences, and creative storytelling designed to turn attention into action.', 'growify' ),
			'icon'         => 'megaphone',
			'deliverables' => __( 'Campaign Strategy, High-Converting Landing Pages, Creative Direction', 'growify' ),
			'url'          => $services_url . '#digital-marketing',
			'thumb_url'    => '',
		),
	);
}

/**
 * Retrieve structured projects from WordPress CPT with bundled visual fallbacks.
 *
 * @param int $limit Maximum number of projects to return.
 * @return array<int, array<string, mixed>>
 */
function growify_get_projects( $limit = 6 ) {
	$query = new WP_Query(
		array(
			'post_type'      => 'growify_project',
			'posts_per_page' => absint( $limit ),
			'orderby'        => 'menu_order',
			'order'          => 'ASC',
			'post_status'    => 'publish',
		)
	);

	$img_base = get_template_directory_uri() . '/assets/images/';
	$items    = array();

	if ( $query->have_posts() ) {
		while ( $query->have_posts() ) {
			$query->the_post();
			$post_id        = get_the_ID();
			$terms          = get_the_terms( $post_id, 'project_category' );
			$cat_names      = array();
			$cat_slugs      = array();
			if ( ! is_wp_error( $terms ) && ! empty( $terms ) ) {
				foreach ( $terms as $term ) {
					$cat_names[] = $term->name;
					$cat_slugs[] = $term->slug;
				}
			}

			$thumb_url      = get_the_post_thumbnail_url( $post_id, 'growify-project-card' );
			$fallback_file  = get_post_meta( $post_id, '_growify_project_fallback_image', true );
			$image_url      = $thumb_url ? $thumb_url : ( $fallback_file ? $img_base . $fallback_file : $img_base . 'project-nordic.jpg' );

			$items[] = array(
				'id'             => $post_id,
				'title'          => get_the_title(),
				'description'    => has_excerpt() ? get_the_excerpt() : wp_trim_words( wp_strip_all_tags( get_the_content() ), 22 ),
				'category_label' => ! empty( $cat_names ) ? implode( ' / ', $cat_names ) : __( 'Digital Product', 'growify' ),
				'category_slugs' => ! empty( $cat_slugs ) ? $cat_slugs : array( 'all' ),
				'image_url'      => $image_url,
				'client'         => get_post_meta( $post_id, '_growify_project_client', true ) ?: __( 'Sample Client Project', 'growify' ),
				'year'           => get_post_meta( $post_id, '_growify_project_year', true ) ?: '2026',
				'scope'          => get_post_meta( $post_id, '_growify_project_scope', true ) ?: __( 'Strategy, Design & Build', 'growify' ),
				'url'            => get_permalink(),
			);
		}
		wp_reset_postdata();
		return $items;
	}

	// Fallback sample projects if CPT posts are not yet created.
	$work_url = growify_get_page_url( 'work' );
	return array(
		array(
			'id'             => 0,
			'title'          => __( 'Nordic Living Architectural Storefront', 'growify' ),
			'description'    => __( 'An editorial e-commerce flagship and custom WordPress platform for a contemporary furniture studio.', 'growify' ),
			'category_label' => __( 'Web Development', 'growify' ),
			'category_slugs' => array( 'web-development' ),
			'image_url'      => $img_base . 'project-nordic.jpg',
			'client'         => __( 'Nordic Living Studio (Sample)', 'growify' ),
			'year'           => '2026',
			'scope'          => __( 'Custom WordPress Build, Editorial UI Design', 'growify' ),
			'url'            => $work_url,
		),
		array(
			'id'             => 0,
			'title'          => __( 'Kinetix Treasury & Analytics Workspace', 'growify' ),
			'description'    => __( 'A unified dark-mode product interface and design system simplifying multi-currency cashflow visibility.', 'growify' ),
			'category_label' => __( 'UI/UX Design', 'growify' ),
			'category_slugs' => array( 'ui-ux-design' ),
			'image_url'      => $img_base . 'project-fintech.jpg',
			'client'         => __( 'Kinetix Financial (Sample)', 'growify' ),
			'year'           => '2026',
			'scope'          => __( 'Product UX Research, Component Design System', 'growify' ),
			'url'            => $work_url,
		),
		array(
			'id'             => 0,
			'title'          => __( 'Atelier Verve Identity & Lookbook', 'growify' ),
			'description'    => __( 'Complete brand architecture, tactile print system, and digital launch for an independent design house.', 'growify' ),
			'category_label' => __( 'Branding', 'growify' ),
			'category_slugs' => array( 'branding' ),
			'image_url'      => $img_base . 'project-atelier.jpg',
			'client'         => __( 'Atelier Verve (Sample)', 'growify' ),
			'year'           => '2025',
			'scope'          => __( 'Brand Strategy, Visual Identity, Digital Guidelines', 'growify' ),
			'url'            => $work_url,
		),
		array(
			'id'             => 0,
			'title'          => __( 'Solaris Clean Energy Growth Platform', 'growify' ),
			'description'    => __( 'Search-led digital platform and interactive savings estimator driving qualified commercial enquiries.', 'growify' ),
			'category_label' => __( 'SEO & Growth', 'growify' ),
			'category_slugs' => array( 'digital-growth' ),
			'image_url'      => $img_base . 'project-solaris.jpg',
			'client'         => __( 'Solaris Energy Group (Sample)', 'growify' ),
			'year'           => '2026',
			'scope'          => __( 'Technical SEO, Landing Experience, Lead Workflow', 'growify' ),
			'url'            => $work_url,
		),
	);
}

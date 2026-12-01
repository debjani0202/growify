<?php
/**
 * Idempotent Sample Content and Page Seeder for Growify Core.
 *
 * Seeds initial Services, Projects, Project Categories, and core Pages
 * (Home, About, Services, Work, Contact) on plugin activation or manual trigger
 * in WordPress Admin, making local interview setup instantaneous.
 *
 * @package Growify_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Handles idempotent seeding of sample pages, services, and projects.
 */
class Growify_Seeder {

	/**
	 * Hook WordPress admin actions.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'register_setup_submenu' ) );
		add_action( 'admin_post_growify_seed_content', array( __CLASS__, 'handle_manual_seed' ) );
	}

	/**
	 * Register Setup / Sample Content submenu under Enquiries.
	 *
	 * @return void
	 */
	public static function register_setup_submenu() {
		add_submenu_page(
			'growify-enquiries',
			__( 'Agency Setup & Sample Content', 'growify-core' ),
			__( 'Setup & Demo Data', 'growify-core' ),
			'manage_options',
			'growify-setup',
			array( __CLASS__, 'render_setup_page' )
		);
	}

	/**
	 * Handle manual sample content seeding request.
	 *
	 * @return void
	 */
	public static function handle_manual_seed() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Permission denied.', 'growify-core' ), 403 );
		}

		check_admin_referer( 'growify_manual_seed_action', 'growify_seed_nonce' );

		self::seed_initial_content();
		flush_rewrite_rules();

		wp_safe_redirect( admin_url( 'admin.php?page=growify-setup&seeded=1' ) );
		exit;
	}

	/**
	 * Render the Setup & Demo Data admin page.
	 *
	 * @return void
	 */
	public static function render_setup_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Permission denied.', 'growify-core' ), 403 );
		}

		$seeded = isset( $_GET['seeded'] ) ? sanitize_key( wp_unslash( $_GET['seeded'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Growify Setup & Demo Content', 'growify-core' ); ?></h1>
			<?php if ( '1' === $seeded ) : ?>
				<div class="notice notice-success is-dismissible">
					<p><?php esc_html_e( 'Sample pages, services, project categories, and portfolio projects have been verified/created without duplicating existing entries.', 'growify-core' ); ?></p>
				</div>
			<?php endif; ?>

			<div class="card" style="max-width: 720px; padding: 20px; margin-top: 16px;">
				<h2><?php esc_html_e( 'One-Click Sample Content Setup', 'growify-core' ); ?></h2>
				<p><?php esc_html_e( 'This safely creates any missing core pages (Home, About, Services, Work, Contact), sets Home as the static front page, seeds the 5 agency Services, and populates 4 sample Portfolio Projects with categories.', 'growify-core' ); ?></p>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="growify_seed_content" />
					<?php wp_nonce_field( 'growify_manual_seed_action', 'growify_seed_nonce' ); ?>
					<?php submit_button( __( 'Seed / Verify Demo Content', 'growify-core' ), 'primary' ); ?>
				</form>
			</div>
		</div>
		<?php
	}

	/**
	 * Seed core pages, Services, Project Categories, and Projects idempotently.
	 *
	 * @return void
	 */
	public static function seed_initial_content() {
		self::seed_pages();
		self::seed_services();
		self::seed_projects();
	}

	/**
	 * Create core agency pages and set static Front Page if not configured.
	 *
	 * @return void
	 */
	private static function seed_pages() {
		$pages = array(
			'home'     => array(
				'title'   => __( 'Home', 'growify-core' ),
				'content' => __( 'Welcome to Growify — a digital growth and creative agency building experiences that move businesses forward.', 'growify-core' ),
			),
			'about'    => array(
				'title'   => __( 'About', 'growify-core' ),
				'content' => __( 'Learn about our studio philosophy, design process, and the interdisciplinary team behind Growify.', 'growify-core' ),
			),
			'services' => array(
				'title'   => __( 'Services', 'growify-core' ),
				'content' => __( 'Explore our core capabilities across web engineering, UI/UX design, SEO growth, branding, and digital campaigns.', 'growify-core' ),
			),
			'work'     => array(
				'title'   => __( 'Work', 'growify-core' ),
				'content' => __( 'Selected client case studies and sample digital products crafted by Growify.', 'growify-core' ),
			),
			'contact'  => array(
				'title'   => __( 'Contact', 'growify-core' ),
				'content' => __( 'Start a conversation with Growify about your upcoming digital product, website, or brand transformation.', 'growify-core' ),
			),
		);

		$page_ids = array();

		foreach ( $pages as $slug => $data ) {
			$existing = get_page_by_path( $slug );
			if ( $existing instanceof WP_Post ) {
				$page_ids[ $slug ] = $existing->ID;
				continue;
			}

			$inserted_id = wp_insert_post(
				array(
					'post_title'   => $data['title'],
					'post_name'    => $slug,
					'post_content' => $data['content'],
					'post_status'  => 'publish',
					'post_type'    => 'page',
				)
			);

			if ( ! is_wp_error( $inserted_id ) && $inserted_id ) {
				$page_ids[ $slug ] = $inserted_id;
			}
		}

		if ( ! empty( $page_ids['home'] ) && 'page' !== get_option( 'show_on_front' ) ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', (int) $page_ids['home'] );
		}
	}

	/**
	 * Seed the 5 agency Services if no published services exist.
	 *
	 * @return void
	 */
	private static function seed_services() {
		$existing = get_posts(
			array(
				'post_type'      => 'growify_service',
				'post_status'    => 'any',
				'posts_per_page' => 1,
				'fields'         => 'ids',
			)
		);

		if ( ! empty( $existing ) ) {
			return;
		}

		$services = array(
			array(
				'title'        => 'Web Development',
				'excerpt'      => 'Bespoke WordPress themes, clean PHP architecture, and fast semantic frontends built for long-term maintainability.',
				'content'      => "We architect and build custom WordPress platforms, marketing sites, and web applications from the ground up without bloated page builders.\n\nEvery codebase is structured with modular templates, strict sanitization, accessible markup, and clean asset pipelines so your team can publish effortlessly.",
				'number'       => '01',
				'icon'         => 'code',
				'deliverables' => 'Custom WordPress Themes, Plugin Architecture, Core Web Vitals Optimization, REST & Database Integration',
				'order'        => 1,
			),
			array(
				'title'        => 'UI/UX Design',
				'excerpt'      => 'Editorial visual systems, wireframes, and interactive prototypes grounded in user clarity and purposeful hierarchy.',
				'content'      => "Great digital products feel intuitive on the very first visit. We map user journeys, establish expressive typographic grids, and design component libraries that scale cleanly across desktop, tablet, and mobile.\n\nFrom discovery workshops to high-fidelity Figma systems, every interaction is deliberate.",
				'number'       => '02',
				'icon'         => 'layout',
				'deliverables' => 'Information Architecture, Design Systems, Interactive Prototypes, Responsive Interface Design',
				'order'        => 2,
			),
			array(
				'title'        => 'SEO & Growth',
				'excerpt'      => 'Technical search foundations, structured schema, and content velocity engineered to capture high-intent organic demand.',
				'content'      => "Visibility begins with sound engineering. We pair clean semantic HTML, crawlable site structures, and fast page loads with strategic keyword architecture.\n\nOur technical and editorial approach turns search traffic into measurable pipeline momentum.",
				'number'       => '03',
				'icon'         => 'search',
				'deliverables' => 'Technical SEO Audits, Schema & Metadata Strategy, Search-Led Content Architecture, Conversion Funnels',
				'order'        => 3,
			),
			array(
				'title'        => 'Brand Identity',
				'excerpt'      => 'Cohesive visual identities, verbal tone, and design languages that distinguish ambitious companies in crowded markets.',
				'content'      => "Your brand is more than a mark—it is the confidence people feel when they encounter your business. We craft memorable wordmarks, colour systems, typography pairings, and brand guidelines.\n\nEverything is built to translate seamlessly between digital products and real-world touchpoints.",
				'number'       => '04',
				'icon'         => 'brand',
				'deliverables' => 'Brand Positioning, Visual Identity Systems, Typography & Color Direction, Brand Guidelines',
				'order'        => 4,
			),
			array(
				'title'        => 'Digital Marketing',
				'excerpt'      => 'Targeted campaign architecture, landing experiences, and creative storytelling designed to turn attention into action.',
				'content'      => "We connect sharp creative direction with disciplined campaign execution. From product launch landing pages to multi-channel acquisition assets, we build cohesive experiences that keep messaging clear and conversion friction low.",
				'number'       => '05',
				'icon'         => 'megaphone',
				'deliverables' => 'Campaign Strategy, High-Converting Landing Pages, Creative Direction, Analytics & Attribution',
				'order'        => 5,
			),
		);

		foreach ( $services as $item ) {
			$post_id = wp_insert_post(
				array(
					'post_title'   => $item['title'],
					'post_excerpt' => $item['excerpt'],
					'post_content' => $item['content'],
					'post_status'  => 'publish',
					'post_type'    => 'growify_service',
					'menu_order'   => $item['order'],
				)
			);

			if ( ! is_wp_error( $post_id ) && $post_id ) {
				update_post_meta( $post_id, '_growify_service_number', $item['number'] );
				update_post_meta( $post_id, '_growify_service_icon', $item['icon'] );
				update_post_meta( $post_id, '_growify_service_deliverables', $item['deliverables'] );
			}
		}
	}

	/**
	 * Seed Project Categories and 4 realistic fictional sample Projects.
	 *
	 * @return void
	 */
	private static function seed_projects() {
		$existing = get_posts(
			array(
				'post_type'      => 'growify_project',
				'post_status'    => 'any',
				'posts_per_page' => 1,
				'fields'         => 'ids',
			)
		);

		if ( ! empty( $existing ) ) {
			return;
		}

		$categories = array(
			'web-development' => 'Web Development',
			'ui-ux-design'    => 'UI/UX Design',
			'branding'        => 'Branding',
			'digital-growth'  => 'SEO & Growth',
		);

		$term_ids = array();
		foreach ( $categories as $slug => $name ) {
			$term = term_exists( $slug, 'project_category' );
			if ( ! $term ) {
				$term = wp_insert_term( $name, 'project_category', array( 'slug' => $slug ) );
			}
			if ( ! is_wp_error( $term ) && isset( $term['term_id'] ) ) {
				$term_ids[ $slug ] = (int) $term['term_id'];
			}
		}

		$projects = array(
			array(
				'title'          => 'Nordic Living Architectural Storefront',
				'excerpt'        => 'An editorial e-commerce flagship and custom WordPress platform for a contemporary furniture studio.',
				'content'        => "Nordic Living needed a digital flagship that felt as tactile and considered as their physical showrooms.\n\nWe redesigned the shopping journey around calm editorial storytelling, fast product filtering, and custom WordPress templates built without heavy third-party plugins. The result pairs museum-grade photography with effortless mobile checkout.",
				'category_slug'  => 'web-development',
				'client'         => 'Nordic Living Studio (Sample)',
				'year'           => '2026',
				'scope'          => 'Custom WordPress Build, Editorial UI Design, Performance Engineering',
				'fallback_image' => 'project-nordic.jpg',
				'order'          => 1,
			),
			array(
				'title'          => 'Kinetix Treasury & Analytics Workspace',
				'excerpt'        => 'A unified dark-mode product interface and design system simplifying multi-currency cashflow visibility.',
				'content'        => "Finance teams were losing hours switching between fragmented spreadsheets and legacy dashboards.\n\nGrowify partnered with the product leadership team to establish a modular UI system featuring high-contrast typography, progressive data disclosure, and streamlined approval workflows across desktop and tablet.",
				'category_slug'  => 'ui-ux-design',
				'client'         => 'Kinetix Financial (Sample)',
				'year'           => '2026',
				'scope'          => 'Product UX Research, Component Design System, Interactive Prototyping',
				'fallback_image' => 'project-fintech.jpg',
				'order'          => 2,
			),
			array(
				'title'          => 'Atelier Verve Identity & Lookbook',
				'excerpt'        => 'Complete brand architecture, tactile print system, and digital launch for an independent design house.',
				'content'        => "Atelier Verve approached Growify to unify their visual voice ahead of an international studio expansion.\n\nWe crafted a distinctive wordmark, warm editorial colour palette, custom stationery system, and a minimalist digital showcase highlighting their architectural collaborations.",
				'category_slug'  => 'branding',
				'client'         => 'Atelier Verve (Sample)',
				'year'           => '2025',
				'scope'          => 'Brand Strategy, Visual Identity, Print & Digital Guidelines',
				'fallback_image' => 'project-atelier.jpg',
				'order'          => 3,
			),
			array(
				'title'          => 'Solaris Clean Energy Growth Platform',
				'excerpt'        => 'Search-led digital platform and interactive savings estimator driving qualified commercial solar enquiries.',
				'content'        => "Solaris wanted to replace an outdated brochure website with an authoritative resource hub and conversion-ready estimator.\n\nWe restructured their information architecture around regional search intent, built modular landing templates, and streamlined their lead capture flow.",
				'category_slug'  => 'digital-growth',
				'client'         => 'Solaris Energy Group (Sample)',
				'year'           => '2026',
				'scope'          => 'Technical SEO, Landing Experience, Custom Lead Workflow',
				'fallback_image' => 'project-solaris.jpg',
				'order'          => 4,
			),
		);

		foreach ( $projects as $item ) {
			$post_id = wp_insert_post(
				array(
					'post_title'   => $item['title'],
					'post_excerpt' => $item['excerpt'],
					'post_content' => $item['content'],
					'post_status'  => 'publish',
					'post_type'    => 'growify_project',
					'menu_order'   => $item['order'],
				)
			);

			if ( ! is_wp_error( $post_id ) && $post_id ) {
				update_post_meta( $post_id, '_growify_project_client', $item['client'] );
				update_post_meta( $post_id, '_growify_project_year', $item['year'] );
				update_post_meta( $post_id, '_growify_project_scope', $item['scope'] );
				update_post_meta( $post_id, '_growify_project_fallback_image', $item['fallback_image'] );

				if ( isset( $term_ids[ $item['category_slug'] ] ) ) {
					wp_set_object_terms( $post_id, array( $term_ids[ $item['category_slug'] ] ), 'project_category' );
				}
			}
		}
	}
}

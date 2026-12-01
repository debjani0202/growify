<?php
/**
 * Custom Post Types, Taxonomies, and Metaboxes for Growify Core.
 *
 * @package Growify_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers Services and Projects custom post types and Project Categories taxonomy.
 */
class Growify_Post_Types {

	/**
	 * Hook WordPress actions.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'init', array( __CLASS__, 'register_post_types' ) );
		add_action( 'init', array( __CLASS__, 'register_taxonomies' ) );
		add_action( 'add_meta_boxes', array( __CLASS__, 'register_meta_boxes' ) );
		add_action( 'save_post', array( __CLASS__, 'save_meta_boxes' ) );
	}

	/**
	 * Register Services and Projects custom post types.
	 *
	 * @return void
	 */
	public static function register_post_types() {
		$service_labels = array(
			'name'                  => __( 'Services', 'growify-core' ),
			'singular_name'         => __( 'Service', 'growify-core' ),
			'menu_name'             => __( 'Services', 'growify-core' ),
			'add_new'               => __( 'Add New Service', 'growify-core' ),
			'add_new_item'          => __( 'Add New Service', 'growify-core' ),
			'edit_item'             => __( 'Edit Service', 'growify-core' ),
			'new_item'              => __( 'New Service', 'growify-core' ),
			'view_item'             => __( 'View Service', 'growify-core' ),
			'search_items'          => __( 'Search Services', 'growify-core' ),
			'not_found'             => __( 'No services found.', 'growify-core' ),
			'not_found_in_trash'    => __( 'No services found in Trash.', 'growify-core' ),
			'all_items'             => __( 'All Services', 'growify-core' ),
			'featured_image'        => __( 'Service Image', 'growify-core' ),
			'set_featured_image'    => __( 'Set service image', 'growify-core' ),
			'remove_featured_image' => __( 'Remove service image', 'growify-core' ),
		);

		register_post_type(
			'growify_service',
			array(
				'labels'             => $service_labels,
				'public'             => true,
				'publicly_queryable' => true,
				'show_ui'            => true,
				'show_in_menu'       => true,
				'show_in_rest'       => true,
				'menu_position'      => 20,
				'menu_icon'          => 'dashicons-hammer',
				'supports'           => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
				'has_archive'        => false,
				'rewrite'            => array(
					'slug'       => 'service',
					'with_front' => false,
				),
			)
		);

		$project_labels = array(
			'name'                  => __( 'Projects', 'growify-core' ),
			'singular_name'         => __( 'Project', 'growify-core' ),
			'menu_name'             => __( 'Projects', 'growify-core' ),
			'add_new'               => __( 'Add New Project', 'growify-core' ),
			'add_new_item'          => __( 'Add New Project', 'growify-core' ),
			'edit_item'             => __( 'Edit Project', 'growify-core' ),
			'new_item'              => __( 'New Project', 'growify-core' ),
			'view_item'             => __( 'View Project', 'growify-core' ),
			'search_items'          => __( 'Search Projects', 'growify-core' ),
			'not_found'             => __( 'No projects found.', 'growify-core' ),
			'not_found_in_trash'    => __( 'No projects found in Trash.', 'growify-core' ),
			'all_items'             => __( 'All Projects', 'growify-core' ),
			'featured_image'        => __( 'Project Cover Image', 'growify-core' ),
			'set_featured_image'    => __( 'Set project cover image', 'growify-core' ),
			'remove_featured_image' => __( 'Remove project cover image', 'growify-core' ),
		);

		register_post_type(
			'growify_project',
			array(
				'labels'             => $project_labels,
				'public'             => true,
				'publicly_queryable' => true,
				'show_ui'            => true,
				'show_in_menu'       => true,
				'show_in_rest'       => true,
				'menu_position'      => 21,
				'menu_icon'          => 'dashicons-portfolio',
				'supports'           => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
				'has_archive'        => 'projects',
				'rewrite'            => array(
					'slug'       => 'project',
					'with_front' => false,
				),
			)
		);
	}

	/**
	 * Register Project Categories taxonomy.
	 *
	 * @return void
	 */
	public static function register_taxonomies() {
		$labels = array(
			'name'              => __( 'Project Categories', 'growify-core' ),
			'singular_name'     => __( 'Project Category', 'growify-core' ),
			'search_items'      => __( 'Search Project Categories', 'growify-core' ),
			'all_items'         => __( 'All Project Categories', 'growify-core' ),
			'parent_item'       => __( 'Parent Category', 'growify-core' ),
			'parent_item_colon' => __( 'Parent Category:', 'growify-core' ),
			'edit_item'         => __( 'Edit Project Category', 'growify-core' ),
			'update_item'       => __( 'Update Project Category', 'growify-core' ),
			'add_new_item'      => __( 'Add New Project Category', 'growify-core' ),
			'new_item_name'     => __( 'New Project Category Name', 'growify-core' ),
			'menu_name'         => __( 'Project Categories', 'growify-core' ),
		);

		register_taxonomy(
			'project_category',
			array( 'growify_project' ),
			array(
				'hierarchical'      => true,
				'labels'            => $labels,
				'show_ui'           => true,
				'show_admin_column' => true,
				'show_in_rest'      => true,
				'query_var'         => true,
				'rewrite'           => array(
					'slug'       => 'project-category',
					'with_front' => false,
				),
			)
		);
	}

	/**
	 * Register custom meta boxes for Services and Projects.
	 *
	 * @return void
	 */
	public static function register_meta_boxes() {
		add_meta_box(
			'growify_service_details',
			__( 'Service Details', 'growify-core' ),
			array( __CLASS__, 'render_service_meta_box' ),
			'growify_service',
			'normal',
			'high'
		);

		add_meta_box(
			'growify_project_details',
			__( 'Project Case Study Details', 'growify-core' ),
			array( __CLASS__, 'render_project_meta_box' ),
			'growify_project',
			'normal',
			'high'
		);
	}

	/**
	 * Render Service metadata fields.
	 *
	 * @param WP_Post $post Current post object.
	 * @return void
	 */
	public static function render_service_meta_box( $post ) {
		wp_nonce_field( 'growify_save_meta_box', 'growify_meta_box_nonce' );

		$icon         = get_post_meta( $post->ID, '_growify_service_icon', true );
		$deliverables = get_post_meta( $post->ID, '_growify_service_deliverables', true );
		$number       = get_post_meta( $post->ID, '_growify_service_number', true );

		$icon_options = array(
			'code'      => __( 'Web Development (Code)', 'growify-core' ),
			'layout'    => __( 'UI/UX Design (Layout)', 'growify-core' ),
			'search'    => __( 'SEO & Growth (Search)', 'growify-core' ),
			'brand'     => __( 'Brand Identity (Spark)', 'growify-core' ),
			'megaphone' => __( 'Digital Marketing (Campaign)', 'growify-core' ),
		);
		?>
		<table class="form-table" role="presentation">
			<tr>
				<th scope="row"><label for="growify_service_number"><?php esc_html_e( 'Display Index', 'growify-core' ); ?></label></th>
				<td>
					<input type="text" id="growify_service_number" name="growify_service_number" value="<?php echo esc_attr( $number ); ?>" class="regular-text" placeholder="01" />
				</td>
			</tr>
			<tr>
				<th scope="row"><label for="growify_service_icon"><?php esc_html_e( 'Icon Style', 'growify-core' ); ?></label></th>
				<td>
					<select id="growify_service_icon" name="growify_service_icon">
						<?php foreach ( $icon_options as $key => $label ) : ?>
							<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $icon, $key ); ?>>
								<?php echo esc_html( $label ); ?>
							</option>
						<?php endforeach; ?>
					</select>
				</td>
			</tr>
			<tr>
				<th scope="row"><label for="growify_service_deliverables"><?php esc_html_e( 'Key Deliverables (comma-separated)', 'growify-core' ); ?></label></th>
				<td>
					<input type="text" id="growify_service_deliverables" name="growify_service_deliverables" value="<?php echo esc_attr( $deliverables ); ?>" class="large-text" placeholder="Custom WordPress Themes, Technical Architecture, Performance Tuning" />
				</td>
			</tr>
		</table>
		<?php
	}

	/**
	 * Render Project metadata fields.
	 *
	 * @param WP_Post $post Current post object.
	 * @return void
	 */
	public static function render_project_meta_box( $post ) {
		wp_nonce_field( 'growify_save_meta_box', 'growify_meta_box_nonce' );

		$client       = get_post_meta( $post->ID, '_growify_project_client', true );
		$year         = get_post_meta( $post->ID, '_growify_project_year', true );
		$scope        = get_post_meta( $post->ID, '_growify_project_scope', true );
		$image_key    = get_post_meta( $post->ID, '_growify_project_fallback_image', true );
		?>
		<table class="form-table" role="presentation">
			<tr>
				<th scope="row"><label for="growify_project_client"><?php esc_html_e( 'Client / Sample Brand', 'growify-core' ); ?></label></th>
				<td>
					<input type="text" id="growify_project_client" name="growify_project_client" value="<?php echo esc_attr( $client ); ?>" class="regular-text" placeholder="Nordic Living Studio (Sample)" />
				</td>
			</tr>
			<tr>
				<th scope="row"><label for="growify_project_year"><?php esc_html_e( 'Year', 'growify-core' ); ?></label></th>
				<td>
					<input type="text" id="growify_project_year" name="growify_project_year" value="<?php echo esc_attr( $year ); ?>" class="small-text" placeholder="2026" />
				</td>
			</tr>
			<tr>
				<th scope="row"><label for="growify_project_scope"><?php esc_html_e( 'Deliverables / Scope', 'growify-core' ); ?></label></th>
				<td>
					<input type="text" id="growify_project_scope" name="growify_project_scope" value="<?php echo esc_attr( $scope ); ?>" class="large-text" placeholder="UI/UX Design, Custom WordPress Build, Editorial Direction" />
				</td>
			</tr>
			<tr>
				<th scope="row"><label for="growify_project_fallback_image"><?php esc_html_e( 'Bundled Image Filename (Optional Fallback)', 'growify-core' ); ?></label></th>
				<td>
					<input type="text" id="growify_project_fallback_image" name="growify_project_fallback_image" value="<?php echo esc_attr( $image_key ); ?>" class="regular-text" placeholder="project-nordic.png" />
					<p class="description"><?php esc_html_e( 'Used automatically if no Featured Image is uploaded yet.', 'growify-core' ); ?></p>
				</td>
			</tr>
		</table>
		<?php
	}

	/**
	 * Save Service and Project metadata securely.
	 *
	 * @param int $post_id Post ID being saved.
	 * @return void
	 */
	public static function save_meta_boxes( $post_id ) {
		if ( ! isset( $_POST['growify_meta_box_nonce'] ) ) {
			return;
		}

		$nonce = sanitize_text_field( wp_unslash( $_POST['growify_meta_box_nonce'] ) );
		if ( ! wp_verify_nonce( $nonce, 'growify_save_meta_box' ) ) {
			return;
		}

		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}

		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		$post_type = get_post_type( $post_id );

		if ( 'growify_service' === $post_type ) {
			if ( isset( $_POST['growify_service_number'] ) ) {
				update_post_meta( $post_id, '_growify_service_number', sanitize_text_field( wp_unslash( $_POST['growify_service_number'] ) ) );
			}
			if ( isset( $_POST['growify_service_icon'] ) ) {
				$allowed_icons = array( 'code', 'layout', 'search', 'brand', 'megaphone' );
				$icon          = sanitize_key( wp_unslash( $_POST['growify_service_icon'] ) );
				if ( in_array( $icon, $allowed_icons, true ) ) {
					update_post_meta( $post_id, '_growify_service_icon', $icon );
				}
			}
			if ( isset( $_POST['growify_service_deliverables'] ) ) {
				update_post_meta( $post_id, '_growify_service_deliverables', sanitize_text_field( wp_unslash( $_POST['growify_service_deliverables'] ) ) );
			}
		}

		if ( 'growify_project' === $post_type ) {
			if ( isset( $_POST['growify_project_client'] ) ) {
				update_post_meta( $post_id, '_growify_project_client', sanitize_text_field( wp_unslash( $_POST['growify_project_client'] ) ) );
			}
			if ( isset( $_POST['growify_project_year'] ) ) {
				update_post_meta( $post_id, '_growify_project_year', sanitize_text_field( wp_unslash( $_POST['growify_project_year'] ) ) );
			}
			if ( isset( $_POST['growify_project_scope'] ) ) {
				update_post_meta( $post_id, '_growify_project_scope', sanitize_text_field( wp_unslash( $_POST['growify_project_scope'] ) ) );
			}
			if ( isset( $_POST['growify_project_fallback_image'] ) ) {
				update_post_meta( $post_id, '_growify_project_fallback_image', sanitize_file_name( wp_unslash( $_POST['growify_project_fallback_image'] ) ) );
			}
		}
	}
}

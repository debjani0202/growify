<?php
/**
 * Secure Contact Enquiry storage and WordPress Admin management.
 *
 * @package Growify_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Handles enquiry table creation, secure form processing, and admin UI.
 */
class Growify_Enquiries {

	/**
	 * Database table suffix (without wpdb prefix).
	 */
	const TABLE_NAME = 'growify_enquiries';

	/**
	 * Hook WordPress actions and shortcodes.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'admin_post_nopriv_growify_submit_enquiry', array( __CLASS__, 'handle_form_submission' ) );
		add_action( 'admin_post_growify_submit_enquiry', array( __CLASS__, 'handle_form_submission' ) );
		add_action( 'admin_menu', array( __CLASS__, 'register_admin_menu' ) );
		add_action( 'admin_init', array( __CLASS__, 'handle_admin_actions' ) );
		add_shortcode( 'growify_contact_form', array( __CLASS__, 'render_form_shortcode' ) );
	}

	/**
	 * Return full prefixed enquiries table name.
	 *
	 * @return string
	 */
	public static function get_table_name() {
		global $wpdb;
		return $wpdb->prefix . self::TABLE_NAME;
	}

	/**
	 * Create or update the enquiries database table via dbDelta().
	 *
	 * @return void
	 */
	public static function create_table() {
		global $wpdb;

		$table_name      = self::get_table_name();
		$charset_collate = $wpdb->get_charset_collate();

		$sql = "CREATE TABLE {$table_name} (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			name varchar(150) NOT NULL,
			email varchar(190) NOT NULL,
			phone varchar(50) NOT NULL DEFAULT '',
			service varchar(150) NOT NULL DEFAULT '',
			message text NOT NULL,
			status varchar(20) NOT NULL DEFAULT 'unread',
			created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
			PRIMARY KEY  (id),
			KEY status (status),
			KEY created_at (created_at)
		) {$charset_collate};";

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		dbDelta( $sql );
	}

	/**
	 * Process incoming contact form POST requests securely.
	 *
	 * @return void
	 */
	public static function handle_form_submission() {
		$redirect_url = wp_get_referer();
		if ( ! $redirect_url ) {
			$redirect_url = home_url( '/contact/' );
		}
		$redirect_url = remove_query_arg( array( 'enquiry', 'reason' ), $redirect_url );

		if ( 'POST' !== strtoupper( isset( $_SERVER['REQUEST_METHOD'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) : '' ) ) {
			wp_safe_redirect( add_query_arg( array( 'enquiry' => 'error', 'reason' => 'invalid_request' ), $redirect_url ) . '#contact-form' );
			exit;
		}

		// Verify WordPress nonce.
		$nonce = isset( $_POST['growify_contact_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['growify_contact_nonce'] ) ) : '';
		if ( ! wp_verify_nonce( $nonce, 'growify_contact_enquiry' ) ) {
			wp_safe_redirect( add_query_arg( array( 'enquiry' => 'error', 'reason' => 'nonce_failed' ), $redirect_url ) . '#contact-form' );
			exit;
		}

		// Honeypot check against automated spam submissions.
		$honeypot = isset( $_POST['growify_company_website'] ) ? trim( sanitize_text_field( wp_unslash( $_POST['growify_company_website'] ) ) ) : '';
		if ( '' !== $honeypot ) {
			wp_safe_redirect( add_query_arg( 'enquiry', 'success', $redirect_url ) . '#contact-form' );
			exit;
		}

		$name    = isset( $_POST['enquiry_name'] ) ? sanitize_text_field( wp_unslash( $_POST['enquiry_name'] ) ) : '';
		$email   = isset( $_POST['enquiry_email'] ) ? sanitize_email( wp_unslash( $_POST['enquiry_email'] ) ) : '';
		$phone   = isset( $_POST['enquiry_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['enquiry_phone'] ) ) : '';
		$service = isset( $_POST['enquiry_service'] ) ? sanitize_text_field( wp_unslash( $_POST['enquiry_service'] ) ) : '';
		$message = isset( $_POST['enquiry_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['enquiry_message'] ) ) : '';

		$str_length = function ( $value ) {
			return function_exists( 'mb_strlen' ) ? mb_strlen( $value ) : strlen( $value );
		};
		$str_slice  = function ( $value, $limit ) {
			return function_exists( 'mb_substr' ) ? mb_substr( $value, 0, $limit ) : substr( $value, 0, $limit );
		};

		// Server-side validation.
		if ( $str_length( trim( $name ) ) < 2 || $str_length( trim( $message ) ) < 10 ) {
			wp_safe_redirect( add_query_arg( array( 'enquiry' => 'error', 'reason' => 'missing_fields' ), $redirect_url ) . '#contact-form' );
			exit;
		}

		if ( ! is_email( $email ) ) {
			wp_safe_redirect( add_query_arg( array( 'enquiry' => 'error', 'reason' => 'invalid_email' ), $redirect_url ) . '#contact-form' );
			exit;
		}

		if ( '' === trim( $service ) ) {
			$service = __( 'General Enquiry', 'growify-core' );
		}

		global $wpdb;
		$table_name = self::get_table_name();

		$inserted = $wpdb->insert(
			$table_name,
			array(
				'name'       => $str_slice( $name, 150 ),
				'email'      => $str_slice( $email, 190 ),
				'phone'      => $str_slice( $phone, 50 ),
				'service'    => $str_slice( $service, 150 ),
				'message'    => $message,
				'status'     => 'unread',
				'created_at' => current_time( 'mysql' ),
			),
			array( '%s', '%s', '%s', '%s', '%s', '%s', '%s' )
		);

		if ( false === $inserted ) {
			wp_safe_redirect( add_query_arg( array( 'enquiry' => 'error', 'reason' => 'db_error' ), $redirect_url ) . '#contact-form' );
			exit;
		}

		wp_safe_redirect( add_query_arg( 'enquiry', 'success', $redirect_url ) . '#contact-form' );
		exit;
	}

	/**
	 * Shortcode callback for [growify_contact_form].
	 *
	 * @return string
	 */
	public static function render_form_shortcode() {
		ob_start();
		self::render_form();
		return ob_get_clean();
	}

	/**
	 * Render the front-end contact enquiry form.
	 *
	 * @return void
	 */
	public static function render_form() {
		$status = isset( $_GET['enquiry'] ) ? sanitize_key( wp_unslash( $_GET['enquiry'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$reason = isset( $_GET['reason'] ) ? sanitize_key( wp_unslash( $_GET['reason'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

		$services = get_posts(
			array(
				'post_type'      => 'growify_service',
				'posts_per_page' => 20,
				'orderby'        => 'menu_order',
				'order'          => 'ASC',
				'post_status'    => 'publish',
			)
		);

		$service_titles = array();
		if ( ! empty( $services ) ) {
			foreach ( $services as $service_post ) {
				$service_titles[] = $service_post->post_title;
			}
		} else {
			$service_titles = array(
				__( 'Web Development', 'growify-core' ),
				__( 'UI/UX Design', 'growify-core' ),
				__( 'SEO & Growth', 'growify-core' ),
				__( 'Brand Identity', 'growify-core' ),
				__( 'Digital Marketing', 'growify-core' ),
			);
		}
		?>
		<div id="contact-form" class="growify-form-wrap">
			<?php if ( 'success' === $status ) : ?>
				<div class="growify-alert growify-alert--success" role="status" aria-live="polite">
					<strong><?php esc_html_e( 'Enquiry received.', 'growify-core' ); ?></strong>
					<?php esc_html_e( 'Thank you for reaching out. Our team will review your project brief and respond within one business day.', 'growify-core' ); ?>
				</div>
			<?php elseif ( 'error' === $status ) : ?>
				<div class="growify-alert growify-alert--error" role="alert" aria-live="assertive">
					<strong><?php esc_html_e( 'Unable to submit enquiry.', 'growify-core' ); ?></strong>
					<?php
					switch ( $reason ) {
						case 'invalid_email':
							esc_html_e( 'Please enter a valid email address.', 'growify-core' );
							break;
						case 'nonce_failed':
							esc_html_e( 'Your session expired. Please reload the page and try again.', 'growify-core' );
							break;
						case 'db_error':
							esc_html_e( 'A server error occurred while saving your enquiry. Please try again.', 'growify-core' );
							break;
						default:
							esc_html_e( 'Please provide your name, a valid email, and a short project message (at least 10 characters).', 'growify-core' );
							break;
					}
					?>
				</div>
			<?php endif; ?>

			<form class="growify-contact-form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" novalidate data-growify-form>
				<input type="hidden" name="action" value="growify_submit_enquiry" />
				<?php wp_nonce_field( 'growify_contact_enquiry', 'growify_contact_nonce' ); ?>

				<div class="growify-hp" aria-hidden="true">
					<label for="growify_company_website"><?php esc_html_e( 'Website', 'growify-core' ); ?></label>
					<input type="text" id="growify_company_website" name="growify_company_website" tabindex="-1" autocomplete="off" />
				</div>

				<div class="form-grid">
					<div class="form-field">
						<label for="enquiry_name"><?php esc_html_e( 'Your Name', 'growify-core' ); ?> <span aria-hidden="true">*</span></label>
						<input type="text" id="enquiry_name" name="enquiry_name" required minlength="2" maxlength="150" placeholder="<?php esc_attr_e( 'e.g. Aarav Mehta', 'growify-core' ); ?>" />
						<span class="field-error" data-error-for="enquiry_name"></span>
					</div>

					<div class="form-field">
						<label for="enquiry_email"><?php esc_html_e( 'Email Address', 'growify-core' ); ?> <span aria-hidden="true">*</span></label>
						<input type="email" id="enquiry_email" name="enquiry_email" required maxlength="190" placeholder="<?php esc_attr_e( 'aarav@company.example', 'growify-core' ); ?>" />
						<span class="field-error" data-error-for="enquiry_email"></span>
					</div>

					<div class="form-field">
						<label for="enquiry_phone"><?php esc_html_e( 'Phone Number', 'growify-core' ); ?></label>
						<input type="tel" id="enquiry_phone" name="enquiry_phone" maxlength="50" placeholder="<?php esc_attr_e( '+1 (555) 014-8920', 'growify-core' ); ?>" />
						<span class="field-error" data-error-for="enquiry_phone"></span>
					</div>

					<div class="form-field">
						<label for="enquiry_service"><?php esc_html_e( 'Service Needed', 'growify-core' ); ?></label>
						<select id="enquiry_service" name="enquiry_service">
							<option value=""><?php esc_html_e( 'Select a capability...', 'growify-core' ); ?></option>
							<?php foreach ( $service_titles as $title ) : ?>
								<option value="<?php echo esc_attr( $title ); ?>"><?php echo esc_html( $title ); ?></option>
							<?php endforeach; ?>
							<option value="<?php esc_attr_e( 'Full Digital Transformation', 'growify-core' ); ?>"><?php esc_html_e( 'Full Digital Transformation', 'growify-core' ); ?></option>
						</select>
					</div>
				</div>

				<div class="form-field form-field--full">
					<label for="enquiry_message"><?php esc_html_e( 'Project Details', 'growify-core' ); ?> <span aria-hidden="true">*</span></label>
					<textarea id="enquiry_message" name="enquiry_message" rows="5" required minlength="10" placeholder="<?php esc_attr_e( 'Tell us about your business goals, timeline, and what you want to build...', 'growify-core' ); ?>"></textarea>
					<span class="field-error" data-error-for="enquiry_message"></span>
				</div>

				<div class="form-actions">
					<button type="submit" class="btn btn--primary btn--lg">
						<span><?php esc_html_e( 'Send Enquiry', 'growify-core' ); ?></span>
						<svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
							<path d="M5 12H19M19 12L13 6M19 12L13 18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
						</svg>
					</button>
					<p class="form-note"><?php esc_html_e( 'Your details are stored securely in WordPress and never shared publicly.', 'growify-core' ); ?></p>
				</div>
			</form>
		</div>
		<?php
	}

	/**
	 * Count unread enquiries for admin badge.
	 *
	 * @return int
	 */
	public static function get_unread_count() {
		global $wpdb;
		$table_name = self::get_table_name();

		// Ensure table exists before querying.
		$exists = $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_name ) );
		if ( $exists !== $table_name ) {
			return 0;
		}

		return (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$table_name} WHERE status = %s", 'unread' ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	}

	/**
	 * Register the Enquiries admin menu page.
	 *
	 * @return void
	 */
	public static function register_admin_menu() {
		$unread_count = self::get_unread_count();
		$menu_title   = __( 'Enquiries', 'growify-core' );

		if ( $unread_count > 0 ) {
			$menu_title .= sprintf( ' <span class="awaiting-mod count-%1$d"><span class="pending-count">%1$d</span></span>', $unread_count );
		}

		add_menu_page(
			__( 'Growify Enquiries', 'growify-core' ),
			$menu_title,
			'manage_options',
			'growify-enquiries',
			array( __CLASS__, 'render_admin_page' ),
			'dashicons-email-alt',
			25
		);
	}

	/**
	 * Handle admin actions (mark read, mark unread, delete) securely.
	 *
	 * @return void
	 */
	public static function handle_admin_actions() {
		if ( ! is_admin() ) {
			return;
		}

		$page = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : '';
		if ( 'growify-enquiries' !== $page ) {
			return;
		}

		if ( ! isset( $_GET['growify_action'], $_GET['enquiry_id'] ) ) {
			return;
		}

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to manage enquiries.', 'growify-core' ), 403 );
		}

		$action     = sanitize_key( wp_unslash( $_GET['growify_action'] ) );
		$enquiry_id = absint( $_GET['enquiry_id'] );

		if ( ! $enquiry_id ) {
			return;
		}

		check_admin_referer( 'growify_enquiry_' . $action . '_' . $enquiry_id );

		global $wpdb;
		$table_name = self::get_table_name();
		$redirect   = admin_url( 'admin.php?page=growify-enquiries' );

		if ( 'mark_read' === $action ) {
			$wpdb->update(
				$table_name,
				array( 'status' => 'read' ),
				array( 'id' => $enquiry_id ),
				array( '%s' ),
				array( '%d' )
			);
			$redirect = add_query_arg( 'updated', 'read', $redirect );
		} elseif ( 'mark_unread' === $action ) {
			$wpdb->update(
				$table_name,
				array( 'status' => 'unread' ),
				array( 'id' => $enquiry_id ),
				array( '%s' ),
				array( '%d' )
			);
			$redirect = add_query_arg( 'updated', 'unread', $redirect );
		} elseif ( 'delete' === $action ) {
			$wpdb->delete(
				$table_name,
				array( 'id' => $enquiry_id ),
				array( '%d' )
			);
			$redirect = add_query_arg( 'updated', 'deleted', $redirect );
		}

		wp_safe_redirect( $redirect );
		exit;
	}

	/**
	 * Render the Enquiries management screen in WordPress Admin.
	 *
	 * @return void
	 */
	public static function render_admin_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have sufficient permissions to access this page.', 'growify-core' ), 403 );
		}

		global $wpdb;
		$table_name = self::get_table_name();

		$filter = isset( $_GET['status'] ) ? sanitize_key( wp_unslash( $_GET['status'] ) ) : 'all'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( ! in_array( $filter, array( 'all', 'unread', 'read' ), true ) ) {
			$filter = 'all';
		}

		$total_count  = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table_name}" ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$unread_count = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$table_name} WHERE status = %s", 'unread' ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$read_count   = max( 0, $total_count - $unread_count );

		if ( 'all' === $filter ) {
			$enquiries = $wpdb->get_results( "SELECT * FROM {$table_name} ORDER BY created_at DESC, id DESC LIMIT 100" ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		} else {
			$enquiries = $wpdb->get_results(
				$wpdb->prepare(
					"SELECT * FROM {$table_name} WHERE status = %s ORDER BY created_at DESC, id DESC LIMIT 100", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
					$filter
				)
			);
		}

		$updated = isset( $_GET['updated'] ) ? sanitize_key( wp_unslash( $_GET['updated'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		?>
		<div class="wrap">
			<h1 class="wp-heading-inline"><?php esc_html_e( 'Growify Contact Enquiries', 'growify-core' ); ?></h1>
			<hr class="wp-header-end" />

			<?php if ( 'read' === $updated ) : ?>
				<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Enquiry marked as read.', 'growify-core' ); ?></p></div>
			<?php elseif ( 'unread' === $updated ) : ?>
				<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Enquiry marked as unread.', 'growify-core' ); ?></p></div>
			<?php elseif ( 'deleted' === $updated ) : ?>
				<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Enquiry deleted.', 'growify-core' ); ?></p></div>
			<?php endif; ?>

			<ul class="subsubsub">
				<li>
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=growify-enquiries&status=all' ) ); ?>" class="<?php echo 'all' === $filter ? 'current' : ''; ?>">
						<?php esc_html_e( 'All', 'growify-core' ); ?> <span class="count">(<?php echo esc_html( (string) $total_count ); ?>)</span>
					</a> |
				</li>
				<li>
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=growify-enquiries&status=unread' ) ); ?>" class="<?php echo 'unread' === $filter ? 'current' : ''; ?>">
						<?php esc_html_e( 'Unread', 'growify-core' ); ?> <span class="count">(<?php echo esc_html( (string) $unread_count ); ?>)</span>
					</a> |
				</li>
				<li>
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=growify-enquiries&status=read' ) ); ?>" class="<?php echo 'read' === $filter ? 'current' : ''; ?>">
						<?php esc_html_e( 'Read', 'growify-core' ); ?> <span class="count">(<?php echo esc_html( (string) $read_count ); ?>)</span>
					</a>
				</li>
			</ul>

			<table class="wp-list-table widefat fixed striped table-view-list" style="margin-top: 12px;">
				<thead>
					<tr>
						<th scope="col" style="width: 16%;"><?php esc_html_e( 'Name', 'growify-core' ); ?></th>
						<th scope="col" style="width: 18%;"><?php esc_html_e( 'Contact', 'growify-core' ); ?></th>
						<th scope="col" style="width: 14%;"><?php esc_html_e( 'Service', 'growify-core' ); ?></th>
						<th scope="col" style="width: 30%;"><?php esc_html_e( 'Message', 'growify-core' ); ?></th>
						<th scope="col" style="width: 10%;"><?php esc_html_e( 'Status', 'growify-core' ); ?></th>
						<th scope="col" style="width: 12%;"><?php esc_html_e( 'Submitted', 'growify-core' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php if ( empty( $enquiries ) ) : ?>
						<tr>
							<td colspan="6"><?php esc_html_e( 'No enquiries found yet. Submissions from the Contact page will appear here.', 'growify-core' ); ?></td>
						</tr>
					<?php else : ?>
						<?php foreach ( $enquiries as $row ) : ?>
							<?php
							$is_unread = ( 'unread' === $row->status );
							$row_style = $is_unread ? 'background-color: #fff9f6;' : '';

							$mark_action = $is_unread ? 'mark_read' : 'mark_unread';
							$mark_label  = $is_unread ? __( 'Mark as Read', 'growify-core' ) : __( 'Mark as Unread', 'growify-core' );
							$mark_url    = wp_nonce_url(
								admin_url( 'admin.php?page=growify-enquiries&growify_action=' . $mark_action . '&enquiry_id=' . absint( $row->id ) ),
								'growify_enquiry_' . $mark_action . '_' . absint( $row->id )
							);
							$delete_url  = wp_nonce_url(
								admin_url( 'admin.php?page=growify-enquiries&growify_action=delete&enquiry_id=' . absint( $row->id ) ),
								'growify_enquiry_delete_' . absint( $row->id )
							);
							?>
							<tr style="<?php echo esc_attr( $row_style ); ?>">
								<td>
									<strong><?php echo esc_html( $row->name ); ?></strong>
									<div class="row-actions">
										<span><a href="<?php echo esc_url( $mark_url ); ?>"><?php echo esc_html( $mark_label ); ?></a> | </span>
										<span class="trash"><a href="<?php echo esc_url( $delete_url ); ?>" onclick="return confirm('<?php echo esc_js( __( 'Delete this enquiry permanently?', 'growify-core' ) ); ?>');"><?php esc_html_e( 'Delete', 'growify-core' ); ?></a></span>
									</div>
								</td>
								<td>
									<a href="mailto:<?php echo esc_attr( $row->email ); ?>"><?php echo esc_html( $row->email ); ?></a>
									<?php if ( ! empty( $row->phone ) ) : ?>
										<br /><span style="color:#646970;"><?php echo esc_html( $row->phone ); ?></span>
									<?php endif; ?>
								</td>
								<td><?php echo esc_html( $row->service ); ?></td>
								<td><?php echo wp_kses_post( nl2br( esc_html( $row->message ) ) ); ?></td>
								<td>
									<?php if ( $is_unread ) : ?>
										<span style="display:inline-block;padding:3px 8px;border-radius:3px;background:#ff6633;color:#fff;font-weight:600;font-size:11px;text-transform:uppercase;">
											<?php esc_html_e( 'Unread', 'growify-core' ); ?>
										</span>
									<?php else : ?>
										<span style="display:inline-block;padding:3px 8px;border-radius:3px;background:#e5e7eb;color:#374151;font-weight:600;font-size:11px;text-transform:uppercase;">
											<?php esc_html_e( 'Read', 'growify-core' ); ?>
										</span>
									<?php endif; ?>
								</td>
								<td><?php echo esc_html( mysql2date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), $row->created_at ) ); ?></td>
							</tr>
						<?php endforeach; ?>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
		<?php
	}
}

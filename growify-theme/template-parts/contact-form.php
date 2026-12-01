<?php
/**
 * Reusable Contact Form wrapper template part.
 *
 * Delegates rendering and submission processing to Growify Core plugin when active,
 * and shows a clear WordPress admin notice fallback if the plugin is deactivated.
 *
 * @package Growify
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( class_exists( 'Growify_Enquiries' ) ) {
	Growify_Enquiries::render_form();
} else {
	?>
	<div class="growify-alert growify-alert--error" role="status">
		<strong><?php esc_html_e( 'Contact module inactive.', 'growify' ); ?></strong>
		<?php esc_html_e( 'Please activate the Growify Core plugin in WordPress Admin to enable secure contact enquiry submissions.', 'growify' ); ?>
	</div>
	<?php
}

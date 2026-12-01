<?php
/**
 * Plugin Name:       Growify Core
 * Plugin URI:        https://example.com/growify
 * Description:       Core functionality plugin for the Growify digital agency theme. Registers Services and Projects custom post types, Project Categories taxonomy, secure Contact Enquiry database storage, and an admin Enquiry management screen.
 * Version:           1.0.0
 * Requires at least: 6.0
 * Requires PHP:      8.0
 * Author:            Growify Studio
 * Author URI:        https://example.com/growify
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       growify-core
 *
 * @package Growify_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'GROWIFY_CORE_VERSION', '1.0.0' );
define( 'GROWIFY_CORE_PATH', plugin_dir_path( __FILE__ ) );
define( 'GROWIFY_CORE_URL', plugin_dir_url( __FILE__ ) );

require_once GROWIFY_CORE_PATH . 'includes/class-post-types.php';
require_once GROWIFY_CORE_PATH . 'includes/class-enquiries.php';
require_once GROWIFY_CORE_PATH . 'includes/class-seeder.php';

/**
 * Bootstrap Growify Core modules.
 *
 * @return void
 */
function growify_core_init() {
	Growify_Post_Types::init();
	Growify_Enquiries::init();
	Growify_Seeder::init();
}
add_action( 'plugins_loaded', 'growify_core_init' );

/**
 * Plugin activation callback.
 *
 * Registers post types, flushes rewrite rules, creates the enquiries database
 * table with dbDelta(), and seeds initial sample pages/content if absent.
 *
 * @return void
 */
function growify_core_activate() {
	Growify_Post_Types::register_post_types();
	Growify_Post_Types::register_taxonomies();
	Growify_Enquiries::create_table();
	Growify_Seeder::seed_initial_content();
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'growify_core_activate' );

/**
 * Plugin deactivation callback.
 *
 * Flushes rewrite rules cleanly without destroying stored enquiry data.
 *
 * @return void
 */
function growify_core_deactivate() {
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'growify_core_deactivate' );

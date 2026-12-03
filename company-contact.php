<?php
/**
 * Plugin Name: Company contact
 * Description: Contact form: Gutenberg block, REST API, HubSpot.
 * Version: 0.1.0
 * Author: Ivan Presnyakov
 * Text Domain: company-contact
 * Domain Path: /languages
 * 
 * @package CompanyContact
 */

defined( 'ABSPATH' ) || exit;

define( 'COMPANY_CONTACT_FILE', __FILE__ );
define( 'COMPANY_CONTACT_DIR', plugin_dir_path( __FILE__ ) );

require_once COMPANY_CONTACT_DIR . 'includes/class-cc-logger.php';
require_once COMPANY_CONTACT_DIR . 'includes/class-cc-rest.php';
require_once COMPANY_CONTACT_DIR . 'includes/class-cc-mailer.php';
require_once COMPANY_CONTACT_DIR . 'includes/class-cc-settings.php';
require_once COMPANY_CONTACT_DIR . 'includes/class-cc-hubspot.php';

register_activation_hook( COMPANY_CONTACT_FILE, array( 'CC_Logger', 'create_table' ) );
register_activation_hook( COMPANY_CONTACT_FILE, array( 'CC_Logger', 'schedule' ) );

add_action( 'cc_rotate_logs', array( 'CC_Logger', 'rotate' ) );
add_action( 'rest_api_init', array( 'CC_Rest', 'register_routes' ) );

add_action( 'admin_menu', array( 'CC_Settings', 'add_page' ) );
add_action( 'admin_init', array( 'CC_Settings', 'register' ) );

register_deactivation_hook( COMPANY_CONTACT_FILE, array( 'CC_Logger', 'unschedule' ) );

if ( defined( 'WP_CLI' ) && WP_CLI ) {
    require_once COMPANY_CONTACT_DIR . 'includes/class-cc-cli.php';
    WP_CLI::add_command( 'company-contact hubspot-test', array( 'CC_CLI', 'hubspot_test' ) );
}

add_action(
    'init',
    function () {
        register_block_type( COMPANY_CONTACT_DIR . 'blocks/contact-form' );
    }
);
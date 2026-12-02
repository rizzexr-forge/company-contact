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
register_activation_hook( COMPANY_CONTACT_FILE, array( 'CC_Logger', 'create_table' ) );
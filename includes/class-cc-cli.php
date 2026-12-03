<?php
/**
 * WP-CLI command.
 *
 * @package CompanyContact
 */

defined( 'ABSPATH' ) || exit;

/**
 * WP-CLI commands of the plugin.
 */
class CC_CLI {

	/**
	 * Check the HubSpot connection.
	 *
	 * @param array $args Command arguments.
	 */
	public static function hubspot_test( $args ) {
		$email = isset( $args[0] ) ? $args[0] : 'test@example.com';

		$result = CC_HubSpot::create_contact(
			array(
				'email'      => $email,
				'first_name' => 'Test',
				'last_name'  => 'User',
			)
		);

		if ( is_wp_error( $result ) ) {
			WP_CLI::error( $result->get_error_message() );
		}

		WP_CLI::success( 'Contact ID: ' . $result );
	}
}

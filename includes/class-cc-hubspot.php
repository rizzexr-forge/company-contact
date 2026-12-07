<?php
/**
 * HubSpot client without SDK.
 *
 * @package CompanyContact
 */

defined( 'ABSPATH' ) || exit;

/**
 * Talks to the HubSpot CRM API.
 */
class CC_HubSpot {

	/**
	 * Create a contact.
	 *
	 * @param array $data Sanitized form data.
	 * @return string|WP_Error Contact ID or error.
	 */
	public static function create_contact( $data ) {
		if ( ! defined( 'CC_HUBSPOT_TOKEN' ) ) {
			return new WP_Error( 'cc_no_token', __( 'HubSpot token is missing', 'company-contact' ) );
		}

		$response = wp_remote_post(
			'https://api.hubapi.com/crm/v3/objects/contacts',
			array(
				'timeout' => 10,
				'headers' => array(
					'Authorization' => 'Bearer ' . CC_HUBSPOT_TOKEN,
					'Content-Type'  => 'application/json',
				),
				'body'    => wp_json_encode(
					array(
						'properties' => array(
							'email'     => $data['email'],
							'firstname' => $data['first_name'],
							'lastname'  => $data['last_name'],
						),
					)
				),
			)
		);

		if ( is_wp_error( $response ) ) {
			return $response;
		}

		$code = wp_remote_retrieve_response_code( $response );

		if ( 409 === $code ) {
			return new WP_Error( 'cc_hubspot_duplicate', __( 'Contact already exists in HubSpot', 'company-contact' ) );
		}

		if ( 201 !== $code ) {
			return new WP_Error( 'cc_hubspot', __( 'HubSpot request failed', 'company-contact' ) );
		}

		$body = json_decode( wp_remote_retrieve_body( $response ), true );

		if ( ! is_array( $body ) || empty( $body['id'] ) ) {
			return new WP_Error( 'cc_hubspot', __( 'HubSpot request failed', 'company-contact' ) );
		}

		return (string) $body['id'];
	}
}

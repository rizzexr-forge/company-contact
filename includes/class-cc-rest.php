<?php
/**
 * REST endpoint.
 *
 * @package CompanyContact
 */

defined( 'ABSPATH' ) || exit;

/**
 * Handles the contact form REST route.
 */
class CC_Rest {

	/**
	 * Register the route.
	 */
	public static function register_routes() {
		register_rest_route(
			'company/v1',
			'/contact',
			array(
				'methods'             => 'POST',
				'callback'            => array( 'CC_Rest', 'handle' ),
				'permission_callback' => array( 'CC_Rest', 'check_nonce' ),
			)
		);
	}

	/**
	 * Process a form submission.
	 *
	 * @param WP_REST_Request $request Request object.
	 * @return array|WP_Error
	 */
	public static function handle( $request ) {
		$raw_email = $request->get_param( 'email' );

		$data = array(
			'first_name' => sanitize_text_field( $request->get_param( 'first_name' ) ),
			'last_name'  => sanitize_text_field( $request->get_param( 'last_name' ) ),
			'subject'    => sanitize_text_field( $request->get_param( 'subject' ) ),
			'message'    => wp_kses_post( (string) $request->get_param( 'message' ) ),
			'email'      => sanitize_email( is_string( $raw_email ) ? trim( $raw_email ) : '' ),
		);

		if ( ! empty( $request->get_param( 'website' ) ) ) {
			return new WP_Error( 'cc_spam', __( 'Spam detected', 'company-contact' ), array( 'status' => 400 ) );
		}

		$ts = (int) $request->get_param( 'ts' );
		if ( ! $ts || time() - $ts < 3 ) {
			return new WP_Error( 'cc_too_fast', __( 'Form submitted too fast', 'company-contact' ), array( 'status' => 400 ) );
		}

		foreach ( array( 'first_name', 'last_name', 'subject', 'message' ) as $field ) {
			if ( '' === trim( wp_strip_all_tags( $data[ $field ] ) ) ) {
				return new WP_Error( 'cc_missing_field', __( 'Please fill in all fields', 'company-contact' ), array( 'status' => 400 ) );
			}
		}

		if ( ! filter_var( $data['email'], FILTER_VALIDATE_EMAIL ) ) {
			return new WP_Error( 'cc_bad_email', __( 'Invalid email', 'company-contact' ), array( 'status' => 400 ) );
		}

		$ip    = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
		$key   = 'cc_rate_' . md5( $ip );
		$count = (int) get_transient( $key );
		if ( $count >= 5 ) {
			return new WP_Error( 'cc_rate_limit', __( 'Too many requests', 'company-contact' ), array( 'status' => 429 ) );
		}
		set_transient( $key, $count + 1, 10 * MINUTE_IN_SECONDS );

		$sent   = CC_Mailer::send( $data );
		$result = $sent ? 'ok' : 'mail_failed';

		$hubspot    = CC_HubSpot::create_contact( $data );
		$hubspot_id = is_wp_error( $hubspot ) ? '' : $hubspot;
		CC_Logger::insert( $data['email'], $result, $hubspot_id, $ip );

		return array( 'success' => $sent );
	}

	/**
	 * Permission callback: verify the nonce.
	 *
	 * @param WP_REST_Request $request Request object.
	 * @return true|WP_Error
	 */
	public static function check_nonce( $request ) {
		$nonce = $request->get_header( 'X-WP-Nonce' );

		if ( ! wp_verify_nonce( $nonce, 'wp_rest' ) ) {
			return new WP_Error( 'cc_bad_nonce', __( 'Invalid nonce', 'company-contact' ), array( 'status' => 403 ) );
		}

		return true;
	}
}

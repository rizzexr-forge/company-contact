<?php
/**
 * Contact endpoint tests.
 *
 * @package CompanyContact
 */

/**
 * Tests for the contact REST endpoint.
 */
class Test_Contact extends WP_UnitTestCase {

	/**
	 * Set up each test.
	 */
	public function set_up() {
		parent::set_up();
		$_SERVER['REMOTE_ADDR'] = '127.0.0.1';

		// Stub for HubSpot requests.
		add_filter(
			'pre_http_request',
			function () {
				return array(
					'response' => array( 'code' => 201 ),
					'body'     => '{"id":"1"}',
				);
			}
		);
	}

	/**
	 * Send a request to the endpoint.
	 *
	 * @param array $params     Parameters overriding the defaults.
	 * @param bool  $with_nonce Whether to send a valid nonce.
	 * @return WP_REST_Response
	 */
	private function send( $params = array(), $with_nonce = true ) {
		$request = new WP_REST_Request( 'POST', '/company/v1/contact' );
		if ( $with_nonce ) {
			$request->set_header( 'X-WP-Nonce', wp_create_nonce( 'wp_rest' ) );
		}
		$defaults = array(
			'first_name' => 'Ivan',
			'last_name'  => 'Petrov',
			'subject'    => 'Hello',
			'message'    => '<p>Test message</p>',
			'email'      => 'ivan@gmail.com',
			'ts'         => time() - 10,
		);
		$request->set_body_params( array_merge( $defaults, $params ) );
		return rest_get_server()->dispatch( $request );
	}

	/**
	 * Count rows in the log table.
	 *
	 * @return int
	 */
	private function log_count() {
		global $wpdb;
		return (int) $wpdb->get_var( 'SELECT COUNT(*) FROM ' . CC_Logger::table_name() );
	}

	public function test_request_without_nonce_is_rejected() {
		$this->assertSame( 403, $this->send( array(), false )->get_status() );
	}

	public function test_bad_email_is_rejected() {
		$response = $this->send( array( 'email' => 'abc' ) );

		$this->assertSame( 400, $response->get_status() );
		$this->assertSame( 'cc_bad_email', $response->get_data()['code'] );
	}

	public function test_missing_field_is_rejected() {
		$response = $this->send( array( 'first_name' => '' ) );

		$this->assertSame( 400, $response->get_status() );
		$this->assertSame( 'cc_missing_field', $response->get_data()['code'] );
	}

	public function test_empty_rich_message_is_rejected() {
		$response = $this->send( array( 'message' => '<p><br></p>' ) );

		$this->assertSame( 'cc_missing_field', $response->get_data()['code'] );
	}

	public function test_too_fast_submit_is_rejected() {
		$response = $this->send( array( 'ts' => time() ) );

		$this->assertSame( 400, $response->get_status() );
		$this->assertSame( 'cc_too_fast', $response->get_data()['code'] );
	}

	public function test_honeypot_is_rejected() {
		$response = $this->send( array( 'website' => 'https://spam-bot.com' ) );

		$this->assertSame( 400, $response->get_status() );
		$this->assertSame( 'cc_spam', $response->get_data()['code'] );
	}

	public function test_sixth_request_is_rate_limited() {
		for ( $i = 0; $i < 5; $i++ ) {
			$this->assertSame( 200, $this->send()->get_status() );
		}
		$this->assertSame( 429, $this->send()->get_status() );
	}

	public function test_successful_submit_is_logged() {
		$before = $this->log_count();

		$response = $this->send();

		$this->assertSame( 200, $response->get_status() );
		$this->assertSame( $before + 1, $this->log_count() );
	}

	public function test_rejected_submit_is_not_logged() {
		$before = $this->log_count();

		$this->send( array( 'email' => 'abc' ) );

		$this->assertSame( $before, $this->log_count() );
	}

	public function test_hubspot_duplicate_returns_specific_error() {
		if ( ! defined( 'CC_HUBSPOT_TOKEN' ) ) {
			define( 'CC_HUBSPOT_TOKEN', 'test-token' );
		}

		remove_all_filters( 'pre_http_request' );
		add_filter(
			'pre_http_request',
			function () {
				return array(
					'response' => array( 'code' => 409 ),
					'body'     => '{}',
				);
			}
		);

		$result = CC_HubSpot::create_contact(
			array(
				'email'      => 'ivan@gmail.com',
				'first_name' => 'Ivan',
				'last_name'  => 'Petrov',
			)
		);

		$this->assertWPError( $result );
		$this->assertSame( 'cc_hubspot_duplicate', $result->get_error_code() );
	}
}
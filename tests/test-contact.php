<?php 
class Test_Contact extends WP_UnitTestCase {

    public function set_up() {
        parent::set_up();
        $_SERVER['REMOTE_ADDR'] = '127.0.0.1';
        // Заглушка из-за HubSpot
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

    private function send( $params = array(), $with_nonce  = true) {
        $request = new WP_REST_Request( 'POST', '/company/v1/contact' );
        if ( $with_nonce ) {
            $request->set_header( 'X-WP-Nonce', wp_create_nonce('wp_rest') );
        }
        $defaults = array(
            'email' => 'ivan@gmail.com',
            'ts'    => time() - 10,
        );
        $request->set_body_params( array_merge( $defaults, $params ) );
        return rest_get_server()->dispatch( $request );
    }

    public function test_request_without_nonce_is_rejected() {
        $this->assertSame( 403, $this->send( array(), false )->get_status() );
    }

    public function test_bad_email_is_rejected() {
        $response = $this->send( array( 'email' => 'abc' ) );
        $this->assertSame( 'cc_bad_email', $response->get_data()['code'] );
    }

    public function test_sixth_request_is_rate_limited() {
        for ( $i = 0; $i < 5; $i++ ) {
            $this->assertSame( 200, $this->send()->get_status() );
        }
        $this->assertSame( 429, $this->send()->get_status() );
    }

    public function test_honeypot_is_rejected() {
        $response = $this->send( array( 'website' => 'https://spam-bot.com' ) );
        
        $this->assertSame( 400, $response->get_status() );
        $this->assertSame( 'cc_spam', $response->get_data()['code'] );
    }

}
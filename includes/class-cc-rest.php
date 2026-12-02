<?php
defined( 'ABSPATH' ) || exit;

class CC_Rest {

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

    public static function handle ( $request ) {
        return array( 
            'success' => true,
            'message' => 'Hello'
            );

    }

    public static function check_nonce( $request ) {
        $nonce = $request->get_header( 'X-WP-Nonce' );

        if ( ! wp_verify_nonce( $nonce, 'wp_rest' ) ) {
            return new WP_error( 'cc_bad_nonce', 'Invalid nonce', array( 'status' =>  403 ) );
        }

        return true;
    }

}
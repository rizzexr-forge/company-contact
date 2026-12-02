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
                'permission_callback' => '__return_true',
            )
        );
    }

    public static function handle ( $request ) {
        return array( 
            'success' => true,
            'message' => 'Hello'
            );

    }

}
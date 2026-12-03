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
        $data = array(
            'first_name' => sanitize_text_field( $request->get_param( 'first_name' ) ),
            'last_name'  => sanitize_text_field( $request->get_param( 'last_name' ) ),
            'subject'    => sanitize_text_field( $request->get_param( 'subject' ) ),
            'message'    => wp_kses_post( (string) $request->get_param( 'message' ) ),
            'email'      => sanitize_email( $request->get_param( 'email' ) ),
        );

        if ( ! empty( $request->get_param( 'website' ) ) ) {
            return new WP_Error( 'cc_spam', 'Spam detected', array( 'status' => 400 ) );
        }

        $ts = (int) $request->get_param( 'ts' );
        if ( ! $ts || time() - $ts < 3 ) {
            return new WP_error( 'cc_too_fast', 'Form sumbited to fast', array( 'status' => 400 ) );
        }

        $email = trim( (string) $request->get_param( 'email' ) );
        if ( ! filter_var( $email, FILTER_VALIDATE_EMAIL ) ) {
            return new WP_Error( 'cc_bad_email', 'Invalid email', array( 'status' => 400 ) );
        }

        $ip    = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
        $key   = 'cc_rate_' . md5( $ip );
        $count = (int) get_transient( $key );
        if ( $count >= 5 ) {
            return new WP_Error( 'cc_rate_limit', 'Too many requests', array( 'status' => 429 ) );
        }
        set_transient( $key, $count + 1, 10 * MINUTE_IN_SECONDS);

        $sent = CC_Mailer::send( $data );
        $result = $sent ? 'ok' : 'mail_failed';

        // CC_Logger::insert( $data['email'], $result, '', $ip );

        $hubspot = CC_HubSpot::create_contact( $data );
        $hubspot_id = is_wp_error( $hubspot ) ? '' : $hubspot;
        CC_Logger::insert ( $data['email'], $result, $hubspot_id, $ip );

        return array( 'success' => $sent );
    }

    public static function check_nonce( $request ) {
        $nonce = $request->get_header( 'X-WP-Nonce' );

        if ( ! wp_verify_nonce( $nonce, 'wp_rest' ) ) {
            return new WP_error( 'cc_bad_nonce', 'Invalid nonce', array( 'status' =>  403 ) );
        }

        return true;
    }

}